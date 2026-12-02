<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Support\ImageUpload;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with(['category', 'primaryImage'])
            ->when($request->filled('buscar'), fn ($query) => $query->search($request->input('buscar')))
            ->when($request->filled('categoria'), fn ($query) => $query->where('category_id', $request->input('categoria')))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        return view('admin.products.form', [
            'product' => new Product(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $product = Product::create($data);
        $this->handleImages($product, $request);

        return redirect()->route('admin.products.index')->with('success', 'Producto creado.');
    }

    public function edit(Product $product)
    {
        $product->load('images');

        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request, $product);

        $product->update($data);
        $this->handleImages($product, $request);

        return redirect()->route('admin.products.index')->with('success', 'Producto actualizado.');
    }

    public function destroy(Product $product)
    {
        foreach ($product->images as $image) {
            ImageUpload::delete($image->path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Producto eliminado.');
    }

    protected function validated(Request $request, ?Product $product = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:170'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'sku' => ['nullable', 'string', 'max:50'],
            'brand' => ['nullable', 'string', 'max:80'],
            'skin_type' => ['nullable', 'string', 'max:60'],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0', 'lt:price'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'max:4096'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'max:4096'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['integer'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');

        return $validated;
    }

    protected function handleImages(Product $product, Request $request): void
    {
        if ($request->hasFile('image')) {
            $currentPrimary = $product->images()->where('is_primary', true)->get();
            foreach ($currentPrimary as $image) {
                ImageUpload::delete($image->path);
                $image->delete();
            }

            $product->images()->create([
                'path' => ImageUpload::store($request->file('image'), 'products'),
                'alt' => $product->name,
                'is_primary' => true,
                'sort_order' => 0,
            ]);
        }

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $index => $file) {
                $product->images()->create([
                    'path' => ImageUpload::store($file, 'products'),
                    'alt' => $product->name,
                    'sort_order' => $index + 1,
                ]);
            }
        }

        $deleteIds = $request->input('delete_images', []);

        if (! empty($deleteIds)) {
            $images = $product->images()->whereIn('id', $deleteIds)->get();

            foreach ($images as $image) {
                ImageUpload::delete($image->path);
                $image->delete();
            }
        }

        if (! $product->images()->where('is_primary', true)->exists()) {
            $product->images()->orderBy('sort_order')->first()?->update(['is_primary' => true]);
        }
    }
}
