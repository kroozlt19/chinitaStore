@extends('layouts.store')

@section('title', $product->name.' Â· '.$siteSettings['site_name'])
@section('meta_description', $product->short_description ?? $product->name)

@section('content')
    @php
        $imageUrls = $product->images->map(fn ($image) => $image->url)->values();
        if ($imageUrls->isEmpty()) {
            $imageUrls = collect();
        }
    @endphp

    <div class="container-store py-8">
        <nav class="text-xs text-slate-400">
            <a href="{{ route('home') }}" class="hover:text-slate-700">Inicio</a>
            <span class="mx-2">/</span>
            <a href="{{ route('products.index') }}" class="hover:text-slate-700">Productos</a>
            @if ($product->category)
                <span class="mx-2">/</span>
                <a href="{{ route('products.index', ['categoria' => $product->category->slug]) }}" class="hover:text-slate-700">{{ $product->category->name }}</a>
            @endif
            <span class="mx-2">/</span>
            <span class="text-slate-600">{{ $product->name }}</span>
        </nav>

        <div class="mt-8 grid gap-10 lg:grid-cols-2" x-data="{ active: 0 }">
            <div class="space-y-4">
                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    @if ($imageUrls->isNotEmpty())
                        <template x-for="(image, index) in {{ $imageUrls->toJson() }}" :key="index">
                            <img :src="image" x-show="active === index" alt="{{ $product->name }}" class="aspect-[4/5] w-full object-cover">
                        </template>
                    @else
                        <div class="grid aspect-[4/5] place-items-center bg-gradient-to-br from-[var(--brand-soft)] to-[color-mix(in_srgb,var(--brand)_45%,white)] text-6xl text-white">
                            {{ mb_substr($product->name, 0, 1) }}
                        </div>
                    @endif
                </div>

                @if ($imageUrls->count() > 1)
                    <div class="flex gap-3 overflow-x-auto pb-1">
                        <template x-for="(image, index) in {{ $imageUrls->toJson() }}" :key="index">
                            <button type="button" @click="active = index"
                                    :class="active === index ? 'ring-2 ring-[var(--brand)]' : 'ring-1 ring-slate-200'"
                                    class="h-20 w-16 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                                <img :src="image" alt="" class="h-full w-full object-cover">
                            </button>
                        </template>
                    </div>
                @endif
            </div>

            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="badge bg-brand-soft text-brand-dark">{{ $product->category?->name ?? 'Belleza' }}</span>
                    @if ($product->brand)
                        <span class="badge bg-slate-100 text-slate-600">{{ $product->brand }}</span>
                    @endif
                    @if ($product->in_stock)
                        <span class="badge bg-emerald-50 text-emerald-700">En stock</span>
                    @else
                        <span class="badge bg-red-100 text-red-700">Agotado</span>
                    @endif
                </div>

                <h1 class="mt-4 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">{{ $product->name }}</h1>

                @if ($product->short_description)
                    <p class="mt-3 text-slate-600">{{ $product->short_description }}</p>
                @endif

                <div class="mt-5 flex items-end gap-3">
                    <span class="text-3xl font-semibold" style="color: var(--brand)">{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($product->effective_price, 2) }}</span>
                    @if ($product->has_discount)
                        <span class="pb-1 text-lg text-slate-400 line-through">{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($product->price, 2) }}</span>
                        <span class="badge mb-1.5 bg-brand text-white">-{{ $product->discount_percentage }}%</span>
                    @endif
                </div>

                @if ($product->in_stock)
                    <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-7 flex flex-wrap items-end gap-3">
                        @csrf
                        <div>
                            <label for="quantity" class="label">Cantidad</label>
                            <input id="quantity" type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                   class="input-base w-24 text-center">
                        </div>
                        <button type="submit" class="btn-primary h-[46px] min-w-52 flex-1">Agregar al carrito</button>
                    </form>
                    <p class="mt-3 text-xs text-slate-400">{{ $product->stock }} unidades disponibles</p>
                @else
                    <div class="mt-7 rounded-2xl border border-red-200 bg-brand-soft p-4 text-sm text-brand-dark">
                        Este producto estÃ¡ agotado. Vuelve pronto o explora otras opciones.
                    </div>
                @endif

                @error('quantity')
                    <p class="mt-3 text-sm text-brand">{{ $message }}</p>
                @enderror

                <div class="mt-8 grid gap-3 rounded-2xl border border-slate-200 bg-white p-5 text-sm text-slate-600 sm:grid-cols-2">
                    <p class="flex items-center gap-2">âœ“ EnvÃ­o rÃ¡pido a todo el paÃ­s</p>
                    <p class="flex items-center gap-2">âœ“ Productos 100% originales</p>
                    <p class="flex items-center gap-2">âœ“ Pago seguro simulado</p>
                    <p class="flex items-center gap-2">âœ“ AsesorÃ­a personalizada</p>
                </div>

                @if ($product->skin_type)
                    <p class="mt-5 text-sm text-slate-500"><span class="font-medium text-slate-700">Tipo de piel:</span> {{ $product->skin_type }}</p>
                @endif

                <div class="mt-8 border-t border-slate-200 pt-6">
                    <h2 class="text-lg font-semibold text-slate-900">DescripciÃ³n</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $product->description ?? $product->short_description }}</p>
                </div>
            </div>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="bg-white py-14">
            <div class="container-store">
                <div class="flex items-end justify-between">
                    <h2 class="section-title">TambiÃ©n te puede gustar</h2>
                    <a href="{{ route('products.index', ['categoria' => $product->category?->slug]) }}" class="text-sm text-slate-500 hover:text-slate-900">Ver mÃ¡s â†’</a>
                </div>
                <div class="mt-8 grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
                    @foreach ($related as $item)
                        @include('partials.product-card', ['product' => $item])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
