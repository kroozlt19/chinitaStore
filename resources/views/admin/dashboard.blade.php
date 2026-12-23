@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'Resumen general de tu tienda')

@section('content')
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card p-5">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Ventas totales</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($totalSales, 2) }}</p>
            <p class="mt-1 text-xs text-emerald-600">Pedidos pagados y en proceso</p>
        </div>
        <div class="card p-5">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Pedidos</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $ordersCount }}</p>
            <p class="mt-1 text-xs text-amber-600">{{ $pendingCount }} pendientes de pago</p>
        </div>
        <div class="card p-5">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Clientes</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $customersCount }}</p>
            <p class="mt-1 text-xs text-slate-400">Cuentas registradas</p>
        </div>
        <div class="card p-5">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Productos</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $productsCount }}</p>
            <p class="mt-1 text-xs text-slate-400">En catÃ¡logo</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_360px]">
        <div class="card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Ventas de los Ãºltimos 7 dÃ­as</h2>
                    <p class="text-xs text-slate-400">Pedidos pagados, en preparaciÃ³n, enviados y entregados</p>
                </div>
            </div>

            <div class="mt-8 flex h-56 items-end gap-3">
                @foreach ($salesByDay as $day)
                    <div class="flex flex-1 flex-col items-center gap-2">
                        <div class="flex w-full flex-1 items-end">
                            <div class="w-full rounded-t-xl bg-gradient-to-t from-[color-mix(in_srgb,var(--brand)_30%,white)] to-[var(--brand)] transition-all"
                                 style="height: {{ max(4, round(($day['total'] / $maxDaily) * 100)) }}%"
                                 title="{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($day['total'], 2) }}"></div>
                        </div>
                        <span class="text-[10px] text-slate-400">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card p-6">
            <h2 class="text-lg font-semibold text-slate-900">Pedidos por estado</h2>
            <div class="mt-4 space-y-3">
                @foreach (\App\Models\Order::STATUSES as $status => $label)
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-2 text-slate-600">
                            <span class="h-2 w-2 rounded-full {{ match($status) {
                                'pending' => 'bg-amber-400',
                                'paid' => 'bg-sky-400',
                                'preparing' => 'bg-indigo-400',
                                'shipped' => 'bg-violet-400',
                                'delivered' => 'bg-emerald-400',
                                'cancelled' => 'bg-red-400',
                                default => 'bg-slate-300',
                            } }}"></span>
                            {{ $label }}
                        </span>
                        <span class="font-semibold text-slate-800">{{ $statusCounts[$status] ?? 0 }}</span>
                    </div>
                @endforeach
            </div>

            <a href="{{ route('admin.orders.index') }}" class="mt-6 inline-block text-xs font-semibold text-brand hover:text-brand-dark">Ver todos los pedidos â†’</a>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_360px]">
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <h2 class="text-lg font-semibold text-slate-900">Pedidos recientes</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-medium text-slate-500 hover:text-slate-900">Ver todos â†’</a>
            </div>

            @if ($recentOrders->isEmpty())
                <p class="px-6 py-12 text-center text-sm text-slate-400">TodavÃ­a no hay pedidos registrados.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="table-admin">
                        <thead class="bg-slate-50/70">
                            <tr>
                                <th>Pedido</th>
                                <th>Cliente</th>
                                <th>Estado</th>
                                <th class="text-right">Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentOrders as $order)
                                <tr>
                                    <td>
                                        <p class="font-medium text-slate-800">{{ $order->order_number }}</p>
                                        <p class="text-xs text-slate-400">{{ $order->created_at->translatedFormat('d M Y') }}</p>
                                    </td>
                                    <td class="text-slate-600">{{ $order->customer_name }}</td>
                                    <td><span class="badge {{ $order->status_color }}">{{ $order->status_label }}</span></td>
                                    <td class="text-right font-medium text-slate-800">{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($order->total, 2) }}</td>
                                    <td class="text-right"><a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-semibold text-brand hover:text-brand-dark">Ver</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="card p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">Bajo stock</h2>
                <a href="{{ route('admin.products.index') }}" class="text-xs text-slate-400 hover:text-slate-700">Gestionar</a>
            </div>

            @if ($lowStock->isEmpty())
                <p class="mt-4 text-sm text-slate-400">Todo el catÃ¡logo tiene stock suficiente.</p>
            @else
                <div class="mt-4 space-y-3">
                    @foreach ($lowStock as $product)
                        <div class="flex items-center justify-between gap-3 text-sm">
                            <div class="min-w-0">
                                <p class="truncate font-medium text-slate-700">{{ $product->name }}</p>
                                <p class="text-xs text-slate-400">{{ $product->category?->name }}</p>
                            </div>
                            <span class="badge {{ $product->stock === 0 ? 'bg-[color-mix(in_srgb,var(--brand)_12%,white)] text-brand-dark' : 'bg-amber-100 text-amber-700' }}">{{ $product->stock }} uds.</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
