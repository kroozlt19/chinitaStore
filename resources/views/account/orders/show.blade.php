@extends('layouts.store')

@section('title', 'Pedido '.$order->order_number.' Â· '.$siteSettings['site_name'])

@section('content')
    @php
        $steps = \App\Models\Order::FLOW;
        $statuses = \App\Models\Order::STATUSES;
        $currentStep = $order->step_index;
    @endphp

    <div class="container-store py-10">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-rose-500">Mi cuenta</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">Pedido {{ $order->order_number }}</h1>
                <p class="mt-1 text-sm text-slate-500">Realizado el {{ $order->created_at->translatedFormat('d \d\e F \d\e Y Â· H:i') }}</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="badge {{ $order->status_color }}">{{ $order->status_label }}</span>
                <a href="{{ route('account.orders.index') }}" class="btn-outline !py-2 text-xs">Volver</a>
            </div>
        </div>

        <div class="mt-6">
            @include('partials.account-nav')
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_340px]">
            <div class="space-y-6">
                <div class="card p-6">
                    <h2 class="text-lg font-semibold text-slate-900">Productos</h2>
                    <div class="mt-4 divide-y divide-slate-100">
                        @foreach ($order->items as $item)
                            <div class="flex items-center gap-3 py-3">
                                <div class="h-16 w-14 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                                    @if ($item->product?->image_url)
                                        <img src="{{ $item->product->image_url }}" alt="{{ $item->product_name }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="grid h-full place-items-center bg-gradient-to-br from-rose-100 to-rose-300 text-lg text-white">{{ mb_substr($item->product_name, 0, 1) }}</div>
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

                    @if ($order->status === 'pending')
                        <form method="POST" action="{{ route('checkout.pay-demo', $order) }}" class="mt-5">
                            @csrf
                            <button class="btn-primary w-full">Confirmar pago simulado</button>
                        </form>
                    @endif
                </div>

                <div class="card p-6">
                    <h2 class="text-lg font-semibold text-slate-900">Estado del pedido</h2>
                    @if ($order->is_cancelled)
                        <p class="mt-3 rounded-2xl bg-rose-50 px-4 py-3 text-sm text-rose-700">Este pedido fue cancelado.</p>
                    @else
                        <div class="mt-5 space-y-4">
                            @foreach ($steps as $index => $step)
                                <div class="flex items-start gap-3">
                                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full text-xs font-bold {{ $currentStep >= $index ? 'text-white' : 'bg-slate-100 text-slate-400' }}"
                                          style="{{ $currentStep >= $index ? 'background-color: var(--brand)' : '' }}">
                                        {{ $currentStep > $index ? 'âœ“' : $index + 1 }}
                                    </span>
                                    <div>
                                        <p class="text-sm font-medium {{ $currentStep >= $index ? 'text-slate-900' : 'text-slate-400' }}">{{ $statuses[$step] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if ($order->histories->isNotEmpty())
                        <div class="mt-6 border-t border-slate-100 pt-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Historial</p>
                            <div class="mt-3 space-y-3">
                                @foreach ($order->histories as $history)
                                    <div class="flex gap-3 text-xs">
                                        <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-rose-400"></span>
                                        <div>
                                            <p class="font-medium text-slate-700">{{ $history->status_label }}</p>
                                            <p class="text-slate-400">{{ $history->created_at->translatedFormat('d M Y Â· H:i') }}</p>
                                            @if ($history->note)
                                                <p class="mt-0.5 text-slate-500">{{ $history->note }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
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
                    <h2 class="text-sm font-semibold text-slate-900">Pago</h2>
                    <p class="mt-2 text-sm text-slate-500">MÃ©todo: Pago simulado (demo)</p>
                    <p class="text-sm text-slate-500">Estado: {{ $order->status_label }}</p>
                    @if ($order->paid_at)
                        <p class="mt-1 text-xs text-slate-400">Pagado el {{ $order->paid_at->translatedFormat('d M Y Â· H:i') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
