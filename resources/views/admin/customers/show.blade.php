@extends('layouts.admin')

@section('title', 'Cliente '.$customer->name)
@section('heading', $customer->name)
@section('subheading', 'Perfil y actividad del cliente')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.customers.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">â† Volver a clientes</a>
        <span class="badge {{ $customer->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
            {{ $customer->is_active ? 'Activo' : 'Inactivo' }}
        </span>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1fr_340px]">
        <div class="space-y-6">
            <div class="card overflow-hidden">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                    <h2 class="text-lg font-semibold text-slate-900">Pedidos</h2>
                    <p class="text-xs text-slate-400">{{ $customer->orders->count() }} en total</p>
                </div>

                @if ($customer->orders->isEmpty())
                    <p class="px-6 py-10 text-center text-sm text-slate-400">Este cliente todavÃ­a no ha realizado pedidos.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="table-admin">
                            <thead class="bg-slate-50/70">
                                <tr>
                                    <th>Pedido</th>
                                    <th>Fecha</th>
                                    <th>Estado</th>
                                    <th class="text-right">Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($customer->orders as $order)
                                    <tr>
                                        <td class="font-medium text-slate-800">{{ $order->order_number }}</td>
                                        <td class="text-slate-500">{{ $order->created_at->translatedFormat('d M Y') }}</td>
                                        <td><span class="badge {{ $order->status_color }}">{{ $order->status_label }}</span></td>
                                        <td class="text-right font-medium text-slate-800">{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($order->total, 2) }}</td>
                                        <td class="text-right">
                                            <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-semibold text-brand hover:text-brand-dark">Ver</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="card p-6">
                <h2 class="text-lg font-semibold text-slate-900">Direcciones guardadas</h2>
                @if ($customer->addresses->isEmpty())
                    <p class="mt-3 text-sm text-slate-400">Sin direcciones registradas.</p>
                @else
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach ($customer->addresses as $address)
                            <div class="rounded-xl border border-slate-200 p-4 text-sm">
                                <div class="flex items-center gap-2">
                                    <p class="font-medium text-slate-800">{{ $address->label }}</p>
                                    @if ($address->is_default)
                                        <span class="badge bg-brand-soft text-brand-dark">Principal</span>
                                    @endif
                                </div>
                                <p class="mt-1 text-slate-600">{{ $address->recipient }} Â· {{ $address->phone }}</p>
                                <p class="text-slate-500">{{ $address->address }}, {{ $address->city }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            <div class="card p-6">
                <h2 class="text-sm font-semibold text-slate-900">Resumen</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between"><dt class="text-slate-500">Total gastado</dt><dd class="font-semibold text-slate-900">{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($totalSpent, 2) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Pedidos</dt><dd class="text-slate-800">{{ $customer->orders->count() }}</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Registrado</dt><dd class="text-slate-800">{{ $customer->created_at->translatedFormat('d M Y') }}</dd></div>
                </dl>
            </div>

            <div class="card p-6">
                <h2 class="text-sm font-semibold text-slate-900">Contacto</h2>
                <p class="mt-3 text-sm text-slate-600">{{ $customer->email }}</p>
                <p class="text-sm text-slate-500">{{ $customer->phone ?: 'Sin telÃ©fono' }}</p>
            </div>

            <div class="card p-6">
                <form method="POST" action="{{ route('admin.customers.toggle', $customer) }}">
                    @csrf
                    @method('PATCH')
                    <button class="btn w-full {{ $customer->is_active ? 'btn-danger' : 'btn-primary' }}">
                        {{ $customer->is_active ? 'Desactivar cliente' : 'Activar cliente' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
