<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function index(CartService $cartService)
    {
        $cart = $cartService->current();

        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, Product $product, CartService $cartService)
    {
        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        try {
            $cartService->add($product, (int) ($data['quantity'] ?? 1));
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return back()->with('success', 'Producto agregado al carrito.');
    }

    public function update(Request $request, CartService $cartService)
    {
        $data = $request->validate([
            'item_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        try {
            $cartService->update($cartService->current(), (int) $data['item_id'], (int) $data['quantity']);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return back()->with('success', 'Carrito actualizado.');
    }

    public function remove(Request $request, CartService $cartService)
    {
        $data = $request->validate([
            'item_id' => ['required', 'integer'],
        ]);

        $cartService->remove($cartService->current(), (int) $data['item_id']);

        return back()->with('success', 'Producto eliminado del carrito.');
    }

    public function clear(CartService $cartService)
    {
        $cartService->clear($cartService->current());

        return back()->with('success', 'Carrito vaciado.');
    }
}
