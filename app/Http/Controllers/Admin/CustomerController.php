<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = User::query()
            ->whereDoesntHave('roles', fn ($query) => $query->where('name', 'admin'))
            ->withCount('orders')
            ->withSum('orders', 'total')
            ->when($request->filled('buscar'), function ($query) use ($request) {
                $term = $request->input('buscar');
                $query->where(function ($q) use ($term) {
                    $q->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer)
    {
        abort_if($customer->isAdmin(), 404);

        $customer->load(['orders' => fn ($query) => $query->latest(), 'addresses']);

        $totalSpent = $customer->orders
            ->whereIn('status', ['paid', 'preparing', 'shipped', 'delivered'])
            ->sum('total');

        return view('admin.customers.show', compact('customer', 'totalSpent'));
    }

    public function toggle(Request $request, User $customer)
    {
        abort_if($customer->isAdmin(), 403);

        $customer->update(['is_active' => ! $customer->is_active]);

        return back()->with('success', $customer->is_active
            ? 'Cliente activado.'
            : 'Cliente desactivado.');
    }
}
