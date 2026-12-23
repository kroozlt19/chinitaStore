@extends('layouts.store')

@section('title', 'Carrito Â· '.$siteSettings['site_name'])

@section('content')
    <div class="container-store py-10">
        <nav class="text-xs text-slate-400">
            <a href="{{ route('home') }}" class="hover:text-slate-700">Inicio</a>
            <span class="mx-2">/</span>
            <span class="text-slate-600">Carrito</span>
        </nav>

        <div class="mt-3 flex items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">Tu carrito</h1>
                <p class="mt-1 text-sm text-slate-500">{{ $cart->total_items }} {{ $cart->total_items === 1 ? 'artÃ­culo' : 'artÃ­culos' }}</p>
            </div>
            @if ($cart->items->isNotEmpty())
                <form method="POST" action="{{ route('cart.clear') }}">
                    @csrf
                    @method('DELETE')
                    <button class="text-xs font-medium text-slate-400 underline-offset-4 hover:text-brand hover:underline">Vaciar carrito</button>
                </form>
            @endif
        </div>

        @if ($cart->items->isEmpty())
            <div class="card mt-8 grid place-items-center px-6 py-20 text-center">
                <p class="text-5xl">ðŸ›ï¸</p>
                <p class="mt-4 text-lg font-semibold text-slate-900">Tu carrito estÃ¡ vacÃ­o</p>
                <p class="mt-1 max-w-sm text-sm text-slate-500">Descubre nuestros productos favoritos y empieza a armar tu rutina de belleza.</p>
                <a href="{{ route('products.index') }}" class="btn-primary mt-6">Explorar productos</a>
            </div>
        @else
            <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_360px]">
                <div class="space-y-4">
                    @foreach ($cart->items as $item)
                        <div class="card flex flex-col gap-4 p-4 sm:flex-row sm:items-center">
                            <a href="{{ route('products.show', $item->product) }}" class="h-28 w-24 shrink-0 overflow-hidden rounded-2xl bg-slate-100">
                                @if ($item->product->image_url)
                                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="h-full w-full object-cover">
                                @else
                                    <div class="grid h-full place-items-center bg-gradient-to-br from-[var(--brand-soft)] to-[color-mix(in_srgb,var(--brand)_45%,white)] text-2xl text-white">{{ mb_substr($item->product->name, 0, 1) }}</div>
                                @endif
                            </a>

                            <div class="min-w-0 flex-1">
                                <p class="text-[10px] uppercase tracking-[0.2em] text-slate-400">{{ $item->product->category?->name }}</p>
                                <a href="{{ route('products.show', $item->product) }}" class="line-clamp-2 text-sm font-semibold text-slate-900 hover:text-brand">{{ $item->product->name }}</a>
                                <p class="mt-1 text-sm text-slate-500">{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($item->unit_price, 2) }} c/u</p>
                            </div>

                            <div class="flex items-center justify-between gap-4 sm:flex-col sm:items-end">
                                <form method="POST" action="{{ route('cart.update') }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="item_id" value="{{ $item->id }}">
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}"
                                           class="input-base w-16 !px-2 text-center text-sm" onchange="this.form.submit()">
                                </form>
                                <p class="text-sm font-semibold text-slate-900">{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($item->line_total, 2) }}</p>
                                <form method="POST" action="{{ route('cart.remove') }}">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="item_id" value="{{ $item->id }}">
                                    <button class="text-xs text-slate-400 underline-offset-4 hover:text-brand hover:underline">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    @endforeach

                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-slate-900">
                        â† Seguir comprando
                    </a>
                </div>

                <aside class="h-fit lg:sticky lg:top-28">
                    <div class="card p-6">
                        <h2 class="text-lg font-semibold text-slate-900">Resumen del pedido</h2>

                        @php
                            $subtotal = $cart->subtotal;
                            $freeFrom = (float) $siteSettings['free_shipping_from'];
                            $shipping = ($freeFrom > 0 && $subtotal >= $freeFrom) ? 0 : (float) $siteSettings['shipping_cost'];
                        @endphp

                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex justify-between text-slate-600">
                                <dt>Subtotal</dt>
                                <dd>{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($subtotal, 2) }}</dd>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <dt>EnvÃ­o</dt>
                                <dd>{{ $shipping == 0 ? 'Gratis' : 'S/ '.number_format($shipping, 2) }}</dd>
                            </div>
                            @if ($freeFrom > 0 && $subtotal < $freeFrom)
                                <p class="rounded-xl bg-brand-soft px-3 py-2 text-xs text-brand-dark">
                                    Te faltan {{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($freeFrom - $subtotal, 2) }} para envÃ­o gratis.
                                </p>
                            @endif
                            <div class="flex justify-between border-t border-slate-100 pt-3 text-base font-semibold text-slate-900">
                                <dt>Total</dt>
                                <dd>{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($subtotal + $shipping, 2) }}</dd>
                            </div>
                        </dl>

                        <a href="{{ route('checkout.index') }}" class="btn-primary mt-6 w-full">Finalizar compra</a>
                        <p class="mt-3 text-center text-[11px] text-slate-400">Pago simulado Â· Sin cargos reales</p>
                    </div>
                </aside>
            </div>
        @endif
    </div>
@endsection
