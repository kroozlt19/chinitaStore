@extends('layouts.store')

@section('title', ($currentCategory?->name ?? 'Productos').' · '.$siteSettings['site_name'])

@section('content')
    <div class="border-b border-slate-200 bg-white">
        <div class="container-store py-10">
            <nav class="text-xs text-slate-400">
                <a href="{{ route('home') }}" class="hover:text-slate-700">Inicio</a>
                <span class="mx-2">/</span>
                <a href="{{ route('products.index') }}" class="hover:text-slate-700">Productos</a>
                @if ($currentCategory)
                    <span class="mx-2">/</span>
                    <span class="text-slate-600">{{ $currentCategory->name }}</span>
                @endif
            </nav>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
                {{ $currentCategory?->name ?? 'Todos los productos' }}
            </h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-500">
                {{ $currentCategory?->description ?? 'Cosméticos seleccionados para consentir tu piel y realzar tu belleza.' }}
            </p>
        </div>
    </div>

    <div class="container-store py-10">
        <div class="grid gap-8 lg:grid-cols-[260px_1fr]">
            <aside class="space-y-6">
                <form method="GET" action="{{ route('products.index') }}" class="card space-y-6 p-5">
                    <div>
                        <label class="label">Buscar</label>
                        <input type="search" name="buscar" value="{{ request('buscar') }}" placeholder="Nombre o marca..." class="input-base">
                    </div>

                    <div>
                        <p class="label">Categorías</p>
                        <div class="space-y-2">
                            <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                                <input type="radio" name="categoria" value="" onchange="this.form.submit()" @checked(! request('categoria')) class="border-slate-300 text-brand focus:ring-[var(--brand)]">
                                Todas
                            </label>
                            @foreach ($categories as $category)
                                <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="categoria" value="{{ $category->slug }}" onchange="this.form.submit()"
                                           @checked(request('categoria') === $category->slug)
                                           class="border-slate-300 text-brand focus:ring-[var(--brand)]">
                                    {{ $category->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    @if ($skinTypes->isNotEmpty())
                        <div>
                            <label class="label" for="tipo_piel">Tipo de piel</label>
                            <select id="tipo_piel" name="tipo_piel" onchange="this.form.submit()" class="input-base">
                                <option value="">Todos</option>
                                @foreach ($skinTypes as $skinType)
                                    <option value="{{ $skinType }}" @selected(request('tipo_piel') === $skinType)>{{ $skinType }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div>
                        <label class="label" for="orden">Ordenar por</label>
                        <select id="orden" name="orden" onchange="this.form.submit()" class="input-base">
                            <option value="recientes" @selected(request('orden', 'recientes') === 'recientes')>Más recientes</option>
                            <option value="precio_asc" @selected(request('orden') === 'precio_asc')>Precio: menor a mayor</option>
                            <option value="precio_desc" @selected(request('orden') === 'precio_desc')>Precio: mayor a menor</option>
                            <option value="nombre" @selected(request('orden') === 'nombre')>Nombre A-Z</option>
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="btn-primary flex-1 !py-2.5 text-xs">Aplicar</button>
                        <a href="{{ route('products.index') }}" class="btn-outline !py-2.5 text-xs">Limpiar</a>
                    </div>
                </form>
            </aside>

            <div>
                <div class="mb-4 flex items-center justify-between text-sm text-slate-500">
                    <p>{{ $products->total() }} {{ $products->total() === 1 ? 'producto' : 'productos' }}</p>
                    @if (request()->filled('buscar'))
                        <p>Resultados para “{{ request('buscar') }}”</p>
                    @endif
                </div>

                @if ($products->isEmpty())
                    <div class="card grid place-items-center px-6 py-20 text-center">
                        <p class="text-4xl">🔍</p>
                        <p class="mt-4 text-lg font-semibold text-slate-900">No encontramos productos</p>
                        <p class="mt-1 text-sm text-slate-500">Prueba con otra búsqueda o categoría.</p>
                        <a href="{{ route('products.index') }}" class="btn-primary mt-6">Ver todos los productos</a>
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-4 sm:gap-6 xl:grid-cols-3">
                        @foreach ($products as $product)
                            @include('partials.product-card', ['product' => $product])
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
