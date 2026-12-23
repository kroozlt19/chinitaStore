@extends('layouts.admin')

@section('title', 'Pedido '.$order->order_number)
@section('heading', 'Pedido '.$order->order_number)
@section('subheading', $order->created_at->translatedFormat('d \d\e F \d\e Y Â· H:i'))

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">â† Volver a pedidos</a>
        <span class="badge {{ $order->status_color }}">{{ $order->status_label }}</span>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1fr_360px]">
        <div class="space-y-6">
            <div class="card p-6">
                <h2 class="text-lg font-semibold text-slate-900">Productos del pedido</h2>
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
                                <p class="text-sm font-medium text-slate-900">{{ $item->product_name }}</p>
                                <p class="text-xs text-slate-400">{{ $item->quantity }} x {{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($item->unit_price, 2) }}</p>
                            </div>
                            <p class="text-sm font-semibold text-slate-700">{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($item->line_total, 2) }}</p>
                        </div>
                    @endforeach
                </div>

                <dl class="mt-4 space-y-2 border-t border-slate-100 pt-4 text-sm">
                    <div class="flex justify-between text-slate-600"><dt>Subtotal</dt><dd>{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($order->subtotal, 2) }}</dd></div>
                    <div class="flex justify-between text-slate-600"><dt>EnvÃ­o</dt><dd>{{ $order->shipping_cost == 0 ? 'Gratis' : 'S/ '.number_format($order->shipping_cost, 2) }}</dd></div>
                    @if ($order->discount > 0)
                        <div class="flex justify-between text-emerald-600"><dt>Descuento</dt><dd>- {{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($order->discount, 2) }}</dd></div>
                    @endif
                    <div class="flex justify-between border-t border-slate-100 pt-2 text-base font-semibold text-slate-900"><dt>Total</dt><dd>{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($order->total, 2) }}</dd></div>
                </dl>
            </div>

            <div class="card p-6">
                <h2 class="text-lg font-semibold text-slate-900">Actualizar estado</h2>
                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="mt-4 space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="label">Nuevo estado</label>
                        <select name="status" class="input-base">
                            @foreach (\App\Models\Order::STATUSES as $value => $label)
                                <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="label">Nota (opcional)</label>
                        <textarea name="note" rows="2" class="input-base" placeholder="Ej. Pedido entregado por el courier...">{{ old('note') }}</textarea>
                    </div>

                    <button class="btn-primary !py-2.5 text-xs">Guardar estado</button>
                </form>
            </div>

            <div class="card p-6">
                <h2 class="text-lg font-semibold text-slate-900">Historial de estados</h2>
                <div class="mt-4 space-y-4">
                    @forelse ($order->histories as $history)
                        <div class="flex gap-3">
                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full" style="background-color: var(--brand)"></span>
                            <div>
                                <p class="text-sm font-medium text-slate-800">{{ $history->status_label }}</p>
                                <p class="text-xs text-slate-400">
                                    {{ $history->created_at->translatedFormat('d M Y Â· H:i') }}
                                    @if ($history->changedBy)
                                        Â· {{ $history->changedBy->name }}
                                    @endif
                                </p>
                                @if ($history->note)
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $history->note }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">Sin cambios de estado registrados.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card p-6">
                <h2 class="text-sm font-semibold text-slate-900">Cliente</h2>
                <p class="mt-3 text-sm font-medium text-slate-800">{{ $order->customer_name }}</p>
                <p class="text-sm text-slate-500">{{ $order->customer_email }}</p>
                <p class="text-sm text-slate-500">{{ $order->customer_phone }}</p>
                @if ($order->user)
                    <a href="{{ route('admin.customers.show', $order->user) }}" class="mt-3 inline-block text-xs font-semibold text-brand hover:text-brand-dark">Ver perfil del cliente â†’</a>
                @endif
            </div>

            <div class="card p-6">
                <h2 class="text-sm font-semibold text-slate-900">EnvÃ­o</h2>
                <p class="mt-3 text-sm text-slate-600">{{ $order->shipping_address }}</p>
                <p class="text-sm text-slate-600">{{ $order->shipping_city }}</p>
                @if ($order->shipping_reference)
                    <p class="mt-1 text-xs text-slate-400">Ref: {{ $order->shipping_reference }}</p>
                @endif
                @if ($order->notes)
                    <p class="mt-3 rounded-xl bg-slate-50 px-3 py-2 text-xs text-slate-600">{{ $order->notes }}</p>
                @endif
            </div>

            <div class="card p-6">
                <h2 class="text-sm font-semibold text-slate-900">Pago</h2>
                <p class="mt-2 text-sm text-slate-500">MÃ©todo: {{ $order->payment_method ?: 'Pago simulado' }}</p>
                @if ($order->paid_at)
                    <p class="mt-1 text-xs text-slate-400">Pagado el {{ $order->paid_at->translatedFormat('d M Y Â· H:i') }}</p>
                @endif
                @if ($order->shipped_at)
                    <p class="mt-1 text-xs text-slate-400">Enviado el {{ $order->shipped_at->translatedFormat('d M Y Â· H:i') }}</p>
                @endif
                @if ($order->delivered_at)
                    <p class="mt-1 text-xs text-slate-400">Entregado el {{ $order->delivered_at->translatedFormat('d M Y Â· H:i') }}</p>
                @endif
                @if ($order->cancelled_at)
                    <p class="mt-1 text-xs text-rose-500">Cancelado el {{ $order->cancelled_at->translatedFormat('d M Y Â· H:i') }}</p>
                @endif
            </div>
        </div>
    </div>
@endsection
