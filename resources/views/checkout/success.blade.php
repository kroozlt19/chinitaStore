@extends('layouts.store')

@section('title', 'Pedido '.$order->order_number.' Â· '.$siteSettings['site_name'])

@section('content')
    @php
        $steps = \App\Models\Order::FLOW;
        $statuses = \App\Models\Order::STATUSES;
        $currentStep = $order->step_index;
    @endphp

    <div class="container-store py-12">
        <div class="mx-auto max-w-4xl">
            <div class="card overflow-hidden">
                <div class="bg-gradient-to-br from-[color-mix(in_srgb,var(--brand)_8%,white)] via-white to-[color-mix(in_srgb,var(--accent)_14%,white)] px-6 py-10 text-center sm:px-10">
                    <span class="mx-auto grid h-16 w-16 place-items-center rounded-full text-3xl text-white shadow-lg" style="background-color: var(--brand)">
                        {{ $order->status === 'cancelled' ? 'âœ•' : 'âœ“' }}
                    </span>
                    <h1 class="mt-5 text-3xl font-semibold tracking-tight text-slate-900">
                        {{ $order->status === 'cancelled' ? 'Pedido cancelado' : 'Â¡Gracias por tu compra!' }}
                    </h1>
                    <p class="mt-2 text-sm text-slate-600">
                        Tu pedido <span class="font-semibold text-slate-900">{{ $order->order_number }}</span> fue registrado el {{ $order->created_at->translatedFormat('d \d\e F \d\e Y') }}.
                    </p>
                    <div class="mt-4 inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold {{ $order->status_color }}">
                        Estado: {{ $order->status_label }}
                    </div>
                </div>

                @if ($order->status !== 'cancelled')
                    <div class="border-t border-slate-100 px-6 py-8 sm:px-10">
                        <div class="flex items-center justify-between gap-2">
                            @foreach ($steps as $index => $step)
                                <div class="flex flex-1 flex-col items-center text-center">
                                    <div class="flex w-full items-center">
                                        <div class="h-0.5 flex-1 {{ $index === 0 ? 'bg-transparent' : ($currentStep >= $index ? 'bg-brand' : 'bg-slate-200') }}"></div>
                                        <div class="grid h-9 w-9 shrink-0 place-items-center rounded-full text-xs font-bold {{ $currentStep >= $index ? 'text-white' : 'bg-slate-100 text-slate-400' }}"
                                             style="{{ $currentStep >= $index ? 'background-color: var(--brand)' : '' }}">
                                            {{ $index + 1 }}
                                        </div>
                                        <div class="h-0.5 flex-1 {{ $index === count($steps) - 1 ? 'bg-transparent' : ($currentStep > $index ? 'bg-brand' : 'bg-slate-200') }}"></div>
                                    </div>
                                    <p class="mt-2 text-[10px] font-medium uppercase tracking-wide {{ $currentStep >= $index ? 'text-slate-700' : 'text-slate-400' }}">{{ $statuses[$step] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($order->status === 'pending')
                    <div class="border-t border-slate-100 bg-amber-50/60 px-6 py-5 sm:px-10">
                        <div class="flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-center">
                            <div>
                                <p class="text-sm font-semibold text-amber-900">Pago pendiente</p>
                                <p class="mt-0.5 text-xs text-amber-700">Este pedido usa pago simulado. ConfÃ­rmalo para continuar el flujo.</p>
                            </div>
                            <form method="POST" action="{{ route('checkout.pay-demo', $order) }}">
                                @csrf
                                <button class="btn-primary !py-2.5 text-xs">Confirmar pago simulado</button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>

            <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_340px]">
                <div class="card p-6">
                    <h2 class="text-lg font-semibold text-slate-900">Productos</h2>
                    <div class="mt-4 divide-y divide-slate-100">
                        @foreach ($order->items as $item)
                            <div class="flex items-center gap-3 py-3">
                                <div class="h-14 w-12 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                                    @if ($item->product?->image_url)
                                        <img src="{{ $item->product->image_url }}" alt="{{ $item->product_name }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="grid h-full place-items-center bg-gradient-to-br from-[var(--brand-soft)] to-[color-mix(in_srgb,var(--brand)_45%,white)] text-lg text-white">{{ mb_substr($item->product_name, 0, 1) }}</div>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="line-clamp-1 text-sm font-medium text-slate-900">{{ $item->product_name }}</p>
                                    <p class="text-xs text-slate-400">{{ $item->quantity }} x {{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($item->unit_price, 2) }}</p>
                                </div>
                                <p class="text-sm font-semibold text-slate-700">{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($item->line_total, 2) }}</p>
                            </div>
                        @endforeach
                    </div>

                    <dl class="mt-4 space-y-2 border-t border-slate-100 pt-4 text-sm">
                        <div class="flex justify-between text-slate-600"><dt>Subtotal</dt><dd>{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($order->subtotal, 2) }}</dd></div>
                        <div class="flex justify-between text-slate-600"><dt>EnvÃ­o</dt><dd>{{ $order->shipping_cost == 0 ? 'Gratis' : 'S/ '.number_format($order->shipping_cost, 2) }}</dd></div>
                        <div class="flex justify-between border-t border-slate-100 pt-2 text-base font-semibold text-slate-900"><dt>Total</dt><dd>{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($order->total, 2) }}</dd></div>
                    </dl>
                </div>

                <div class="space-y-6">
                    <div class="card p-6">
                        <h2 class="text-sm font-semibold text-slate-900">Datos de envÃ­o</h2>
                        <p class="mt-3 text-sm font-medium text-slate-800">{{ $order->customer_name }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ $order->shipping_address }}</p>
                        <p class="text-sm text-slate-500">{{ $order->shipping_city }}</p>
                        @if ($order->shipping_reference)
                            <p class="mt-1 text-xs text-slate-400">Ref: {{ $order->shipping_reference }}</p>
                        @endif
                        <p class="mt-3 text-sm text-slate-500">{{ $order->customer_phone }}</p>
                        <p class="text-sm text-slate-500">{{ $order->customer_email }}</p>
                    </div>

                    <div class="card p-6">
                        <h2 class="text-sm font-semibold text-slate-900">Seguimiento</h2>
                        <div class="mt-3 space-y-3">
                            @foreach ($order->histories as $history)
                                <div class="flex gap-3">
                                    <span class="mt-1 h-2 w-2 shrink-0 rounded-full" style="background-color: var(--brand)"></span>
                                    <div>
                                        <p class="text-xs font-semibold text-slate-800">{{ $history->status_label }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $history->created_at->translatedFormat('d M Y Â· H:i') }}</p>
                                        @if ($history->note)
                                            <p class="mt-0.5 text-xs text-slate-500">{{ $history->note }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('account.orders.show', $order) }}" class="btn-primary">Ver en mis pedidos</a>
                <a href="{{ route('products.index') }}" class="btn-outline">Seguir comprando</a>
            </div>
        </div>
    </div>
@endsection
