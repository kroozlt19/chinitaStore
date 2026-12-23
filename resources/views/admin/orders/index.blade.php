@extends('layouts.admin')

@section('title', 'Pedidos')
@section('heading', 'Pedidos')
@section('subheading', 'Gestiona los pedidos y sus estados')

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-1 flex-wrap gap-2">
            <input type="search" name="buscar" value="{{ request('buscar') }}" placeholder="NÂ° pedido, cliente o correo..." class="input-base max-w-xs">
            <select name="estado" class="input-base max-w-[200px]" onchange="this.form.submit()">
                <option value="">Todos los estados</option>
                @foreach (\App\Models\Order::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected(request('estado') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn-outline !py-2.5 text-xs">Filtrar</button>
            @if (request()->filled('buscar') || request()->filled('estado'))
                <a href="{{ route('admin.orders.index') }}" class="btn-ghost !py-2.5 text-xs">Limpiar</a>
            @endif
        </form>
    </div>

    <div class="card overflow-hidden">
        @if ($orders->isEmpty())
            <div class="px-6 py-16 text-center">
                <p class="text-4xl">ðŸ§¾</p>
                <p class="mt-3 text-sm font-medium text-slate-700">No hay pedidos que coincidan</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead class="bg-slate-50/70">
                        <tr>
                            <th>Pedido</th>
                            <th>Cliente</th>
                            <th>ArtÃ­culos</th>
                            <th>Estado</th>
                            <th class="text-right">Total</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>
                                    <p class="font-medium text-slate-800">{{ $order->order_number }}</p>
                                    <p class="text-xs text-slate-400">{{ $order->created_at->translatedFormat('d M Y Â· H:i') }}</p>
                                </td>
                                <td>
                                    <p class="text-slate-700">{{ $order->customer_name }}</p>
                                    <p class="text-xs text-slate-400">{{ $order->customer_email }}</p>
                                </td>
                                <td class="text-slate-600">{{ $order->items_count }}</td>
                                <td><span class="badge {{ $order->status_color }}">{{ $order->status_label }}</span></td>
                                <td class="text-right font-medium text-slate-800">{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($order->total, 2) }}</td>
                                <td class="text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50">Ver detalle</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 px-4 py-4">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
