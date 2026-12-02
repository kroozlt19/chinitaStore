<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::withCount('items')
            ->status($request->input('estado'))
            ->when($request->filled('buscar'), function ($query) use ($request) {
                $term = $request->input('buscar');
                $query->where(function ($q) use ($term) {
                    $q->where('order_number', 'like', "%{$term}%")
                        ->orWhere('customer_name', 'like', "%{$term}%")
                        ->orWhere('customer_email', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['items.product', 'histories.changedBy', 'user']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['status'] === $order->status) {
            return back()->with('error', 'El pedido ya se encuentra en ese estado.');
        }

        DB::transaction(function () use ($order, $data, $request) {
            $oldStatus = $order->status;

            if ($data['status'] === 'cancelled' && $oldStatus !== 'cancelled') {
                foreach ($order->items as $item) {
                    $item->product?->increment('stock', $item->quantity);
                }
            }

            if ($oldStatus === 'cancelled' && $data['status'] !== 'cancelled') {
                foreach ($order->items as $item) {
                    $item->product?->decrement('stock', $item->quantity);
                }
            }

            $order->status = $data['status'];

            if ($data['status'] === 'paid' && ! $order->paid_at) {
                $order->paid_at = now();
            }

            if ($data['status'] === 'shipped' && ! $order->shipped_at) {
                $order->shipped_at = now();
            }

            if ($data['status'] === 'delivered' && ! $order->delivered_at) {
                $order->delivered_at = now();
            }

            if ($data['status'] === 'cancelled') {
                $order->cancelled_at = now();
            }

            $order->save();

            $order->histories()->create([
                'status' => $data['status'],
                'note' => $data['note'] ?? null,
                'changed_by' => $request->user()->id,
            ]);
        });

        return back()->with('success', 'Estado del pedido actualizado.');
    }
}
