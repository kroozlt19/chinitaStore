<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->with(['images', 'category']);

        if ($request->filled('categoria')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->input('categoria')));
        }

        if ($request->filled('buscar')) {
            $query->search($request->input('buscar'));
        }

        if ($request->filled('tipo_piel')) {
            $query->where('skin_type', $request->input('tipo_piel'));
        }

        match ($request->input('orden')) {
            'precio_asc' => $query->orderByRaw('COALESCE(sale_price, price) asc'),
            'precio_desc' => $query->orderByRaw('COALESCE(sale_price, price) desc'),
            'nombre' => $query->orderBy('name'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::active()->orderBy('sort_order')->get();

        $skinTypes = Product::active()
            ->whereNotNull('skin_type')
            ->distinct()
            ->orderBy('skin_type')
            ->pluck('skin_type');

        $currentCategory = $request->filled('categoria')
            ? $categories->firstWhere('slug', $request->input('categoria'))
            : null;

        return view('products.index', compact('products', 'categories', 'skinTypes', 'currentCategory'));
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        $product->load(['images', 'category']);

        $related = Product::active()
            ->with(['images', 'category'])
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'related'));
    }
}
