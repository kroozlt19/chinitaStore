<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index(Request $request, CartService $cartService)
    {
        $cart = $cartService->current();

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        $user = $request->user()->load('addresses');
        $defaultAddress = $user->addresses->firstWhere('is_default', true) ?? $user->addresses->first();
        $shippingCost = $this->shippingCost($cart->subtotal);

        return view('checkout.index', compact('cart', 'user', 'defaultAddress', 'shippingCost'));
    }

    public function store(Request $request, CartService $cartService)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:150'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:120'],
            'shipping_reference' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
            'save_address' => ['nullable', 'boolean'],
        ]);

        $cart = $cartService->current();

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        $order = DB::transaction(function () use ($cart, $data, $request) {
            $products = Product::query()
                ->whereIn('id', $cart->items->pluck('product_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0.0;

            foreach ($cart->items as $item) {
                $product = $products->get($item->product_id);

                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'Uno de los productos ya no está disponible.',
                    ]);
                }

                if ($product->stock < $item->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "Stock insuficiente para {$product->name}.",
                    ]);
                }

                $subtotal += $product->effective_price * $item->quantity;
            }

            $shippingCost = $this->shippingCost($subtotal);

            $order = Order::create([
                'order_number' => Order::generateNumber(),
                'user_id' => $request->user()->id,
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'shipping_address' => $data['shipping_address'],
                'shipping_city' => $data['shipping_city'],
                'shipping_reference' => $data['shipping_reference'] ?? null,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'discount' => 0,
                'total' => $subtotal + $shippingCost,
                'payment_method' => 'demo',
                'status' => 'pending',
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                $product = $products->get($item->product_id);

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->effective_price,
                    'quantity' => $item->quantity,
                    'line_total' => $product->effective_price * $item->quantity,
                ]);

                $product->decrement('stock', $item->quantity);
            }

            $order->histories()->create([
                'status' => 'pending',
                'note' => 'Pedido creado. Pago pendiente de confirmación.',
                'changed_by' => $request->user()->id,
            ]);

            $cart->items()->delete();

            if ($request->boolean('save_address')) {
                $this->saveAddress($request, $data);
            }

            return $order;
        });

        return redirect()
            ->route('checkout.success', $order)
            ->with('success', '¡Pedido creado con éxito!');
    }

    public function success(Request $request, Order $order)
    {
        $this->authorizeOrder($request, $order);

        $order->load(['items', 'histories.changedBy']);

        return view('checkout.success', compact('order'));
    }

    public function payDemo(Request $request, Order $order)
    {
        $this->authorizeOrder($request, $order);

        if ($order->status !== 'pending') {
            return back()->with('error', 'Este pedido ya no está pendiente de pago.');
        }

        DB::transaction(function () use ($order, $request) {
            $order->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            $order->histories()->create([
                'status' => 'paid',
                'note' => 'Pago simulado confirmado por el cliente.',
                'changed_by' => $request->user()->id,
            ]);
        });

        return redirect()
            ->route('checkout.success', $order)
            ->with('success', 'Pago simulado confirmado. ¡Gracias por tu compra!');
    }

    protected function shippingCost(float $subtotal): float
    {
        $shipping = (float) \App\Models\Setting::get('shipping_cost', 0);
        $freeFrom = (float) \App\Models\Setting::get('free_shipping_from', 0);

        if ($freeFrom > 0 && $subtotal >= $freeFrom) {
            return 0.0;
        }

        return $shipping;
    }

    protected function authorizeOrder(Request $request, Order $order): void
    {
        $user = $request->user();

        abort_unless($user && ($order->user_id === $user->id || $user->isAdmin()), 403);
    }

    protected function saveAddress(Request $request, array $data): void
    {
        $user = $request->user();
        $isFirst = $user->addresses()->count() === 0;

        $user->addresses()->create([
            'label' => 'Envío',
            'recipient' => $data['customer_name'],
            'phone' => $data['customer_phone'],
            'address' => $data['shipping_address'],
            'city' => $data['shipping_city'],
            'reference' => $data['shipping_reference'] ?? null,
            'is_default' => $isFirst,
        ]);
    }
}
