@extends('layouts.admin')

@section('title', 'Productos')
@section('heading', 'Productos')
@section('subheading', 'Gestiona el catÃ¡logo de la tienda')

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-1 flex-wrap gap-2">
            <input type="search" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar producto..." class="input-base max-w-xs">
            <select name="categoria" class="input-base max-w-[200px]" onchange="this.form.submit()">
                <option value="">Todas las categorÃ­as</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('categoria') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <button class="btn-outline !py-2.5 text-xs">Filtrar</button>
        </form>

        <a href="{{ route('admin.products.create') }}" class="btn-primary !py-2.5 text-xs">+ Nuevo producto</a>
    </div>

    <div class="card overflow-hidden">
        @if ($products->isEmpty())
            <div class="px-6 py-16 text-center">
                <p class="text-4xl">ðŸ“¦</p>
                <p class="mt-3 text-sm font-medium text-slate-700">No hay productos que mostrar</p>
                <a href="{{ route('admin.products.create') }}" class="btn-primary mt-5 !py-2.5 text-xs">Crear primer producto</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead class="bg-slate-50/70">
                        <tr>
                            <th>Producto</th>
                            <th>CategorÃ­a</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Estado</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="h-12 w-10 shrink-0 overflow-hidden rounded-lg bg-slate-100">
                                            @if ($product->image_url)
                                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                            @else
                                                <div class="grid h-full place-items-center bg-gradient-to-br from-rose-100 to-rose-300 text-sm text-white">{{ mb_substr($product->name, 0, 1) }}</div>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="line-clamp-1 font-medium text-slate-800">{{ $product->name }}</p>
                                            <p class="text-xs text-slate-400">{{ $product->brand ?: 'Sin marca' }} Â· {{ $product->sku ?: 'Sin SKU' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-slate-600">{{ $product->category?->name ?? 'â€”' }}</td>
                                <td class="text-slate-800">
                                    {{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($product->effective_price, 2) }}
                                    @if ($product->has_discount)
                                        <span class="block text-xs text-slate-400 line-through">{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($product->price, 2) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $product->stock === 0 ? 'bg-[color-mix(in_srgb,var(--brand)_12%,white)] text-brand-dark' : ($product->stock <= 5 ? 'bg-amber-100 text-amber-700' : 'bg-emerald-50 text-emerald-700') }}">
                                        {{ $product->stock }} uds.
                                    </span>
                                </td>
                                <td>
                                    <div class="flex flex-wrap gap-1">
                                        <span class="badge {{ $product->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $product->is_active ? 'Activo' : 'Inactivo' }}</span>
                                        @if ($product->is_featured)
                                            <span class="badge bg-brand-soft text-brand-dark">Destacado</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.products.edit', $product) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50">Editar</a>
                                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Â¿Eliminar este producto? Esta acciÃ³n no se puede deshacer.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-lg border border-[color-mix(in_srgb,var(--brand)_25%,white)] px-3 py-1.5 text-xs font-medium text-brand hover:bg-brand-soft">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 px-4 py-4">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
