@extends('layouts.admin')

@section('title', $product->exists ? 'Editar producto' : 'Nuevo producto')
@section('heading', $product->exists ? 'Editar producto' : 'Nuevo producto')
@section('subheading', 'Completa la información del producto')

@section('content')
    @if ($errors->any())
        <div class="mb-5 rounded-2xl border border-[color-mix(in_srgb,var(--brand)_25%,white)] bg-brand-soft px-4 py-3 text-sm text-brand-dark">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
          enctype="multipart/form-data" class="grid gap-6 xl:grid-cols-[1fr_340px]">
        @csrf
        @if ($product->exists)
            @method('PUT')
        @endif

        <div class="space-y-6">
            <div class="card p-6">
                <h2 class="text-lg font-semibold text-slate-900">Información básica</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="label">Nombre del producto *</label>
                        <input name="name" value="{{ old('name', $product->name) }}" required class="input-base">
                    </div>
                    <div>
                        <label class="label">Slug (opcional)</label>
                        <input name="slug" value="{{ old('slug', $product->slug) }}" class="input-base" placeholder="se-genera-automatico">
                    </div>
                    <div>
                        <label class="label">Categoría</label>
                        <select name="category_id" class="input-base">
                            <option value="">Sin categoría</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label">Marca</label>
                        <input name="brand" value="{{ old('brand', $product->brand) }}" class="input-base">
                    </div>
                    <div>
                        <label class="label">SKU</label>
                        <input name="sku" value="{{ old('sku', $product->sku) }}" class="input-base">
                    </div>
                    <div>
                        <label class="label">Tipo de piel</label>
                        <input name="skin_type" value="{{ old('skin_type', $product->skin_type) }}" class="input-base" placeholder="Ej. Seca, grasa, todo tipo">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label">Descripción corta</label>
                        <input name="short_description" value="{{ old('short_description', $product->short_description) }}" class="input-base" maxlength="255">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label">Descripción completa</label>
                        <textarea name="description" rows="5" class="input-base">{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h2 class="text-lg font-semibold text-slate-900">Precios y stock</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="label">Precio normal *</label>
                        <input name="price" type="number" step="0.01" min="0" value="{{ old('price', $product->price) }}" required class="input-base">
                    </div>
                    <div>
                        <label class="label">Precio oferta</label>
                        <input name="sale_price" type="number" step="0.01" min="0" value="{{ old('sale_price', $product->sale_price) }}" class="input-base">
                    </div>
                    <div>
                        <label class="label">Stock *</label>
                        <input name="stock" type="number" min="0" value="{{ old('stock', $product->stock ?? 0) }}" required class="input-base">
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h2 class="text-lg font-semibold text-slate-900">Imágenes</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label">Imagen principal</label>
                        <input name="image" type="file" accept="image/*" class="input-base !py-2 text-xs">
                        <p class="mt-1 text-[11px] text-slate-400">JPG, PNG o WEBP · máx. 4 MB. Reemplaza la principal actual.</p>
                    </div>
                    <div>
                        <label class="label">Galería (varias)</label>
                        <input name="gallery[]" type="file" accept="image/*" multiple class="input-base !py-2 text-xs">
                        <p class="mt-1 text-[11px] text-slate-400">Puedes seleccionar varias imágenes.</p>
                    </div>
                </div>

                @if ($product->exists && $product->images->isNotEmpty())
                    <div class="mt-5 grid grid-cols-3 gap-3 sm:grid-cols-4">
                        @foreach ($product->images as $image)
                            <label class="group relative block overflow-hidden rounded-xl border border-slate-200">
                                <img src="{{ $image->url }}" alt="{{ $image->alt }}" class="aspect-square w-full object-cover">
                                @if ($image->is_primary)
                                    <span class="absolute left-2 top-2 rounded-full bg-brand px-2 py-0.5 text-[10px] font-semibold text-white">Principal</span>
                                @endif
                                <span class="absolute inset-x-0 bottom-0 flex items-center justify-center gap-1 bg-slate-900/70 py-1.5 text-[10px] font-medium text-white">
                                    <input type="checkbox" name="delete_images[]" value="{{ $image->id }}" class="h-3 w-3 rounded border-white/40 bg-transparent">
                                    Eliminar
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <aside class="space-y-6">
            <div class="card p-6">
                <h2 class="text-lg font-semibold text-slate-900">Visibilidad</h2>
                <div class="mt-4 space-y-3">
                    <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->exists ? $product->is_active : true)) class="rounded border-slate-300 text-brand focus:ring-[var(--brand)]">
                        Producto activo en la tienda
                    </label>
                    <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="rounded border-slate-300 text-brand focus:ring-[var(--brand)]">
                        Mostrar en destacados
                    </label>
                </div>
            </div>

            <div class="card p-6">
                <button class="btn-primary w-full">{{ $product->exists ? 'Guardar cambios' : 'Crear producto' }}</button>
                <a href="{{ route('admin.products.index') }}" class="btn-outline mt-2 w-full">Cancelar</a>
            </div>
        </aside>
    </form>
@endsection
