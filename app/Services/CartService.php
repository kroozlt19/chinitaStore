<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    protected ?Cart $resolved = null;

    public function current(): Cart
    {
        if ($this->resolved) {
            return $this->resolved->loadMissing('items.product');
        }

        $sessionId = session()->getId();
        $query = Cart::query()->with('items.product');

        if (auth()->check()) {
            $cart = Cart::firstOrCreate(
                ['user_id' => auth()->id()],
                ['session_id' => null]
            );

            $guest = Cart::query()
                ->whereNull('user_id')
                ->where('session_id', $sessionId)
                ->with('items')
                ->first();

            if ($guest && $guest->id !== $cart->id) {
                DB::transaction(function () use ($cart, $guest) {
                    foreach ($guest->items as $item) {
                        $existing = $cart->items()->where('product_id', $item->product_id)->first();

                        if ($existing) {
                            $existing->update([
                                'quantity' => min(
                                    $existing->quantity + $item->quantity,
                                    max(1, (int) $item->product?->stock)
                                ),
                            ]);
                        } else {
                            $cart->items()->create([
                                'product_id' => $item->product_id,
                                'quantity' => $item->quantity,
                            ]);
                        }
                    }

                    $guest->delete();
                });
            }

            $this->resolved = $cart->fresh(['items.product']);

            return $this->resolved;
        }

        $this->resolved = Cart::firstOrCreate([
            'session_id' => $sessionId,
            'user_id' => null,
        ])->load('items.product');

        return $this->resolved;
    }

    public function add(Product $product, int $quantity = 1): void
    {
        if (! $product->is_active) {
            throw ValidationException::withMessages([
                'quantity' => 'Este producto no está disponible por el momento.',
            ]);
        }

        $quantity = max(1, $quantity);

        if ($quantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => 'No hay stock suficiente para la cantidad solicitada.',
            ]);
        }

        $cart = $this->current();
        $item = $cart->items()->where('product_id', $product->id)->first();

        if ($item) {
            $newQuantity = $item->quantity + $quantity;

            if ($newQuantity > $product->stock) {
                throw ValidationException::withMessages([
                    'quantity' => 'No hay stock suficiente para agregar más unidades.',
                ]);
            }

            $item->update(['quantity' => $newQuantity]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        }

        $this->resolved = null;
    }

    public function update(Cart $cart, int $itemId, int $quantity): void
    {
        $item = $cart->items()->with('product')->findOrFail($itemId);

        if ($quantity <= 0) {
            $item->delete();
            $this->resolved = null;

            return;
        }

        if ($quantity > (int) $item->product->stock) {
            throw ValidationException::withMessages([
                'quantity' => 'La cantidad supera el stock disponible.',
            ]);
        }

        $item->update(['quantity' => $quantity]);
        $this->resolved = null;
    }

    public function remove(Cart $cart, int $itemId): void
    {
        $cart->items()->whereKey($itemId)->delete();
        $this->resolved = null;
    }

    public function clear(Cart $cart): void
    {
        $cart->items()->delete();
        $this->resolved = null;
    }

    public function count(): int
    {
        try {
            return $this->current()->total_items;
        } catch (\Throwable $e) {
            return 0;
        }
    }
}
