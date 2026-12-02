@php
    $links = [
        ['route' => 'account.index', 'label' => 'Resumen', 'active' => request()->routeIs('account.index')],
        ['route' => 'account.orders.index', 'label' => 'Mis pedidos', 'active' => request()->routeIs('account.orders.*')],
        ['route' => 'account.addresses.index', 'label' => 'Direcciones', 'active' => request()->routeIs('account.addresses.*')],
        ['route' => 'account.profile', 'label' => 'Mi perfil', 'active' => request()->routeIs('account.profile')],
    ];
@endphp

<nav class="flex flex-wrap gap-2">
    @foreach ($links as $link)
        <a href="{{ route($link['route']) }}"
           class="rounded-full px-4 py-2 text-sm font-medium transition {{ $link['active'] ? 'text-white shadow-sm' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}"
           style="{{ $link['active'] ? 'background-color: var(--brand)' : '' }}">
            {{ $link['label'] }}
        </a>
    @endforeach
</nav>
