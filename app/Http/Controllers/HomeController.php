<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Product::active()
            ->featured()
            ->with(['images', 'category'])
            ->latest()
            ->take(8)
            ->get();

        $newArrivals = Product::active()
            ->with(['images', 'category'])
            ->latest()
            ->take(4)
            ->get();

        $categories = Category::active()
            ->withCount(['products' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        $banners = Banner::active()->get();

        return view('home', compact('featured', 'newArrivals', 'categories', 'banners'));
    }
}
