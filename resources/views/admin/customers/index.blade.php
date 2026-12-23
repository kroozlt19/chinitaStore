@extends('layouts.admin')

@section('title', 'Clientes')
@section('heading', 'Clientes')
@section('subheading', 'Consulta y gestiona las cuentas de tus clientas')

@section('content')
    <div class="mb-5">
        <form method="GET" action="{{ route('admin.customers.index') }}" class="flex flex-wrap gap-2">
            <input type="search" name="buscar" value="{{ request('buscar') }}" placeholder="Nombre, correo o telÃ©fono..." class="input-base max-w-sm">
            <button class="btn-outline !py-2.5 text-xs">Buscar</button>
            @if (request()->filled('buscar'))
                <a href="{{ route('admin.customers.index') }}" class="btn-ghost !py-2.5 text-xs">Limpiar</a>
            @endif
        </form>
    </div>

    <div class="card overflow-hidden">
        @if ($customers->isEmpty())
            <div class="px-6 py-16 text-center">
                <p class="text-4xl">ðŸ‘¥</p>
                <p class="mt-3 text-sm font-medium text-slate-700">No hay clientes que coincidan</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead class="bg-slate-50/70">
                        <tr>
                            <th>Cliente</th>
                            <th>Contacto</th>
                            <th>Pedidos</th>
                            <th>Gastado</th>
                            <th>Estado</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customers as $customer)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-9 w-9 place-items-center rounded-full bg-brand-soft text-xs font-semibold text-brand-dark">
                                            {{ mb_substr($customer->name, 0, 1) }}
                                        </span>
                                        <div>
                                            <p class="font-medium text-slate-800">{{ $customer->name }}</p>
                                            <p class="text-xs text-slate-400">{{ $customer->created_at->translatedFormat('d M Y') }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p class="text-slate-600">{{ $customer->email }}</p>
                                    <p class="text-xs text-slate-400">{{ $customer->phone ?: 'Sin telÃ©fono' }}</p>
                                </td>
                                <td class="text-slate-600">{{ $customer->orders_count }}</td>
                                <td class="font-medium text-slate-800">{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format((float) ($customer->orders_sum_total ?? 0), 2) }}</td>
                                <td>
                                    <span class="badge {{ $customer->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $customer->is_active ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.customers.show', $customer) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50">Ver</a>
                                        <form method="POST" action="{{ route('admin.customers.toggle', $customer) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="rounded-lg border px-3 py-1.5 text-xs font-medium {{ $customer->is_active ? 'border-[color-mix(in_srgb,var(--brand)_25%,white)] text-brand hover:bg-brand-soft' : 'border-emerald-200 text-emerald-600 hover:bg-emerald-50' }}">
                                                {{ $customer->is_active ? 'Desactivar' : 'Activar' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 px-4 py-4">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
@endsection
