@extends('layouts.store')

@section('title', 'Mi cuenta Â· '.$siteSettings['site_name'])

@section('content')
    <div class="container-store py-10">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-brand">Mi cuenta</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">Hola, {{ $user->name }}</h1>
                <p class="mt-1 text-sm text-slate-500">Gestiona tus pedidos, direcciones y datos personales.</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn-outline !py-2.5 text-xs">Seguir comprando</a>
        </div>

        <div class="mt-8">
            @include('partials.account-nav')
        </div>

        <div class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="card p-5">
                <p class="text-xs uppercase tracking-wide text-slate-400">Pedidos</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['orders'] }}</p>
            </div>
            <div class="card p-5">
                <p class="text-xs uppercase tracking-wide text-slate-400">Pendientes</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['pending'] }}</p>
            </div>
            <div class="card p-5">
                <p class="text-xs uppercase tracking-wide text-slate-400">Entregados</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['delivered'] }}</p>
            </div>
            <div class="card p-5">
                <p class="text-xs uppercase tracking-wide text-slate-400">Direcciones</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['addresses'] }}</p>
            </div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_320px]">
            <div class="card overflow-hidden">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                    <h2 class="text-lg font-semibold text-slate-900">Pedidos recientes</h2>
                    <a href="{{ route('account.orders.index') }}" class="text-xs font-medium text-slate-500 hover:text-slate-900">Ver todos â†’</a>
                </div>

                @if ($recentOrders->isEmpty())
                    <div class="px-6 py-14 text-center">
                        <p class="text-3xl">ðŸ›ï¸</p>
                        <p class="mt-3 text-sm font-medium text-slate-700">AÃºn no tienes pedidos</p>
                        <a href="{{ route('products.index') }}" class="btn-primary mt-5 !py-2.5 text-xs">Descubrir productos</a>
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach ($recentOrders as $order)
                            <a href="{{ route('account.orders.show', $order) }}" class="flex items-center justify-between gap-4 px-6 py-4 transition hover:bg-slate-50">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">{{ $order->order_number }}</p>
                                    <p class="text-xs text-slate-400">{{ $order->created_at->translatedFormat('d M Y') }}</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="badge {{ $order->status_color }}">{{ $order->status_label }}</span>
                                    <span class="text-sm font-semibold text-slate-700">{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($order->total, 2) }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="space-y-4">
                <div class="card p-6">
                    <h2 class="text-sm font-semibold text-slate-900">Datos personales</h2>
                    <p class="mt-3 text-sm text-slate-600">{{ $user->name }}</p>
                    <p class="text-sm text-slate-500">{{ $user->email }}</p>
                    <p class="text-sm text-slate-500">{{ $user->phone ?? 'Sin telÃ©fono registrado' }}</p>
                    <a href="{{ route('account.profile') }}" class="mt-4 inline-block text-xs font-semibold text-brand hover:text-brand-dark">Editar perfil â†’</a>
                </div>
                <div class="card p-6">
                    <h2 class="text-sm font-semibold text-slate-900">Direcciones</h2>
                    <p class="mt-2 text-xs text-slate-500">Administra tus direcciones de envÃ­o para comprar mÃ¡s rÃ¡pido.</p>
                    <a href="{{ route('account.addresses.index') }}" class="mt-4 inline-block text-xs font-semibold text-brand hover:text-brand-dark">Gestionar direcciones â†’</a>
                </div>
            </div>
        </div>
    </div>
@endsection
