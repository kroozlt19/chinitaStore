@extends('layouts.store')

@section('title', 'Mis pedidos Â· '.$siteSettings['site_name'])

@section('content')
    <div class="container-store py-10">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.25em] text-rose-500">Mi cuenta</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">Mis pedidos</h1>
            <p class="mt-1 text-sm text-slate-500">Consulta el estado y detalle de tus compras.</p>
        </div>

        <div class="mt-6">
            @include('partials.account-nav')
        </div>

        @if ($orders->isEmpty())
            <div class="card mt-8 grid place-items-center px-6 py-20 text-center">
                <p class="text-5xl">ðŸ“¦</p>
                <p class="mt-4 text-lg font-semibold text-slate-900">AÃºn no tienes pedidos</p>
                <p class="mt-1 text-sm text-slate-500">Cuando realices tu primera compra aparecerÃ¡ aquÃ­.</p>
                <a href="{{ route('products.index') }}" class="btn-primary mt-6">Explorar productos</a>
            </div>
        @else
            <div class="mt-8 space-y-4">
                @foreach ($orders as $order)
                    <div class="card p-5 sm:p-6">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <div class="flex flex-wrap items-center gap-3">
                                    <p class="text-sm font-semibold text-slate-900">{{ $order->order_number }}</p>
                                    <span class="badge {{ $order->status_color }}">{{ $order->status_label }}</span>
                                </div>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $order->created_at->translatedFormat('d \d\e F \d\e Y') }} Â· {{ $order->items_count }} {{ $order->items_count === 1 ? 'producto' : 'productos' }}
                                </p>
                            </div>
                            <div class="flex items-center gap-4">
                                <p class="text-lg font-semibold text-slate-900">{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($order->total, 2) }}</p>
                                <a href="{{ route('account.orders.show', $order) }}" class="btn-outline !py-2 text-xs">Ver detalle</a>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="mt-6">
                    {{ $orders->links() }}
                </div>
            </div>
        @endif
    </div>
@endsection
