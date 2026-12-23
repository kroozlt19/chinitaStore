@extends('layouts.store')

@section('title', $siteSettings['site_name'].' · '.$siteSettings['site_tagline'])

@section('content')
    @php
        $heroImage = \App\Support\ImageUpload::url($siteSettings['hero_image'] ?? null);
        $heroProduct = $featured->first();
    @endphp

    <section class="relative overflow-hidden">
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-[color-mix(in_srgb,var(--brand)_8%,white)] via-white to-[color-mix(in_srgb,var(--accent)_14%,white)]"></div>
        <div class="pointer-events-none absolute -left-24 top-10 h-72 w-72 rounded-full bg-[color-mix(in_srgb,var(--brand)_28%,transparent)] blur-3xl"></div>
        <div class="pointer-events-none absolute -right-16 bottom-0 h-80 w-80 rounded-full bg-[color-mix(in_srgb,var(--accent)_28%,transparent)] blur-3xl"></div>

        <div class="container-store grid items-center gap-12 py-16 lg:grid-cols-2 lg:py-24">
            <div class="max-w-xl">
                <span class="badge border border-white/80 bg-white/85 text-brand shadow-sm">{{ $siteSettings['hero_eyebrow'] }}</span>
                <h1 class="mt-5 text-4xl font-semibold leading-[1.05] tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">
                    {{ $siteSettings['hero_title'] }}
                </h1>
                <p class="mt-5 text-lg leading-relaxed text-slate-600">{{ $siteSettings['hero_subtitle'] }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ $siteSettings['hero_cta_link'] ?: route('products.index') }}" class="btn-primary">{{ $siteSettings['hero_cta_text'] }}</a>
                    <a href="{{ route('products.index') }}" class="btn-outline">Explorar catálogo</a>
                </div>
                <div class="mt-10 grid max-w-md grid-cols-3 gap-4 border-t border-slate-200/80 pt-6 text-center">
                    <div>
                        <p class="text-lg font-semibold text-slate-900">100%</p>
                        <p class="text-[11px] uppercase tracking-wide text-slate-400">Originales</p>
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-slate-900">24h</p>
                        <p class="text-[11px] uppercase tracking-wide text-slate-400">Envío rápido</p>
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-slate-900">+500</p>
                        <p class="text-[11px] uppercase tracking-wide text-slate-400">Clientas felices</p>
                    </div>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-md lg:max-w-none">
                <div class="absolute -inset-4 -z-10 rounded-[2.5rem] bg-white/60 blur-xl"></div>
                <div class="grid grid-cols-5 gap-3 sm:gap-4">
                    <div class="col-span-3 overflow-hidden rounded-[2rem] bg-white shadow-xl">
                        @if ($heroImage)
                            <img src="{{ $heroImage }}" alt="Colección {{ $siteSettings['site_name'] }}" class="h-full min-h-[280px] w-full object-cover sm:min-h-[360px]">
                        @elseif ($heroProduct?->image_url)
                            <img src="{{ $heroProduct->image_url }}" alt="{{ $heroProduct->name }}" class="h-full min-h-[280px] w-full object-cover sm:min-h-[360px]">
                        @else
                            <div class="grid h-full min-h-[280px] place-items-center bg-gradient-to-br from-[color-mix(in_srgb,var(--brand)_55%,white)] to-[var(--brand)] text-6xl text-white sm:min-h-[360px]">✿</div>
                        @endif
                    </div>
                    <div class="col-span-2 flex flex-col gap-3 sm:gap-4">
                        <div class="card flex flex-1 flex-col justify-center p-5">
                            <p class="text-[10px] uppercase tracking-[0.2em] text-slate-400">Destacado</p>
                            <p class="mt-2 text-sm font-medium leading-snug text-slate-800">{{ $heroProduct?->name ?? 'Nueva colección de belleza' }}</p>
                            @if ($heroProduct)
                                <p class="mt-2 text-lg font-semibold" style="color: var(--brand)">{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($heroProduct->effective_price, 2) }}</p>
                                <a href="{{ route('products.show', $heroProduct) }}" class="mt-3 text-xs font-semibold text-slate-600 underline-offset-4 hover:underline">Ver producto →</a>
                            @endif
                        </div>
                        <div class="rounded-3xl bg-slate-900 p-5 text-white">
                            <p class="text-[10px] uppercase tracking-[0.2em] text-white/60">Envío gratis</p>
                            <p class="mt-1 text-sm font-medium">En compras desde {{ $siteSettings['currency'] ?? 'S/' }} {{ number_format((float) $siteSettings['free_shipping_from'], 0) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($banners->isNotEmpty())
        <section class="container-store py-6">
            <div class="grid gap-4 md:grid-cols-2">
                @foreach ($banners as $banner)
                    <a href="{{ $banner->link ?: route('products.index') }}" class="group relative overflow-hidden rounded-3xl bg-slate-900">
                        @if ($banner->image_url)
                            <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="h-52 w-full object-cover opacity-80 transition duration-500 group-hover:scale-105">
                        @else
                            <div class="h-52 w-full bg-gradient-to-br from-[color-mix(in_srgb,var(--brand)_70%,#1e293b)] to-[var(--brand-dark)]"></div>
                        @endif
                        <div class="absolute inset-0 flex flex-col justify-end bg-gradient-to-t from-black/60 to-transparent p-6 text-white">
                            <p class="text-xl font-semibold">{{ $banner->title }}</p>
                            @if ($banner->subtitle)
                                <p class="mt-1 text-sm text-white/80">{{ $banner->subtitle }}</p>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if (($siteSettings['home_show_categories'] ?? '1') === '1')
        <section class="container-store py-14">
            <div class="flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.25em] text-brand">Categorías</p>
                    <h2 class="section-title mt-2">Encuentra tu ritual</h2>
                </div>
                <a href="{{ route('products.index') }}" class="text-sm font-medium text-slate-500 underline-offset-4 hover:text-slate-900 hover:underline">Ver todo el catálogo →</a>
            </div>

            <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
                @foreach ($categories as $category)
                    <a href="{{ route('products.index', ['categoria' => $category->slug]) }}"
                       class="group relative overflow-hidden rounded-3xl border border-slate-200/70 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="aspect-square overflow-hidden bg-slate-100">
                            @if ($category->image_url)
                                <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            @else
                                <div class="grid h-full place-items-center bg-gradient-to-br from-[var(--brand-soft)] to-[color-mix(in_srgb,var(--brand)_45%,white)] text-3xl text-white">{{ mb_substr($category->name, 0, 1) }}</div>
                            @endif
                        </div>
                        <div class="p-4 text-center">
                            <p class="text-sm font-semibold text-slate-900">{{ $category->name }}</p>
                            <p class="mt-0.5 text-xs text-slate-400">{{ $category->products_count }} productos</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if (($siteSettings['home_show_featured'] ?? '1') === '1' && $featured->isNotEmpty())
        <section class="bg-white py-16">
            <div class="container-store">
                <div class="flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-end">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.25em] text-brand">Favoritos</p>
                        <h2 class="section-title mt-2">Los más queridos</h2>
                    </div>
                    <a href="{{ route('products.index') }}" class="text-sm font-medium text-slate-500 underline-offset-4 hover:text-slate-900 hover:underline">Ver más →</a>
                </div>

                <div class="mt-8 grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
                    @foreach ($featured as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="container-store py-14">
        <div class="grid gap-4 rounded-3xl border border-slate-200/70 bg-white p-6 sm:grid-cols-3 sm:p-8">
            <div class="flex items-start gap-3">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-brand-soft text-xl" style="color: var(--brand)">🌸</span>
                <div>
                    <p class="text-sm font-semibold text-slate-900">Productos originales</p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-500">Seleccionamos marcas y fórmulas de calidad para tu piel.</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-brand-soft text-xl" style="color: var(--brand)">🚚</span>
                <div>
                    <p class="text-sm font-semibold text-slate-900">Envío rápido y seguro</p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-500">Enviamos a todo el país con seguimiento de tu pedido.</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-brand-soft text-xl" style="color: var(--brand)">💬</span>
                <div>
                    <p class="text-sm font-semibold text-slate-900">Asesoría personalizada</p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-500">Te ayudamos a elegir lo mejor para tu rutina de belleza.</p>
                </div>
            </div>
        </div>
    </section>

    @if (($siteSettings['home_show_new'] ?? '1') === '1' && $newArrivals->isNotEmpty())
        <section class="bg-white py-16">
            <div class="container-store">
                <div class="flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-end">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.25em] text-brand">Recién llegados</p>
                        <h2 class="section-title mt-2">Novedades para ti</h2>
                    </div>
                    <a href="{{ route('products.index', ['orden' => 'recientes']) }}" class="text-sm font-medium text-slate-500 underline-offset-4 hover:text-slate-900 hover:underline">Ver novedades →</a>
                </div>

                <div class="mt-8 grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
                    @foreach ($newArrivals as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="container-store py-16">
        <div class="relative overflow-hidden rounded-[2.5rem] bg-slate-900 px-6 py-14 text-center text-white sm:px-12">
            <div class="pointer-events-none absolute -left-20 -top-20 h-64 w-64 rounded-full bg-brand-soft0/30 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -right-10 h-72 w-72 rounded-full bg-[color-mix(in_srgb,var(--accent)_25%,transparent)] blur-3xl"></div>
            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-white/60">Newsletter</p>
            <h2 class="mx-auto mt-3 max-w-2xl text-3xl font-semibold sm:text-4xl">Recibe novedades y promociones exclusivas</h2>
            <p class="mx-auto mt-3 max-w-xl text-sm text-white/60">Sé la primera en conocer lanzamientos, ofertas y tips de belleza.</p>
            <form class="mx-auto mt-8 flex max-w-md flex-col gap-3 sm:flex-row" onsubmit="event.preventDefault(); this.reset();">
                <input type="email" required placeholder="Tu correo electrónico" class="w-full rounded-full border border-white/20 bg-white/10 px-5 py-3 text-sm text-white placeholder:text-white/50 focus:outline-none">
                <button type="submit" class="btn bg-white text-slate-900 hover:bg-brand-soft">Suscribirme</button>
            </form>
        </div>
    </section>
@endsection
