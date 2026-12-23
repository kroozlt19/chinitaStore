@php
    $nav = [
        ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'grid'],
        ['route' => 'admin.products.index', 'label' => 'Productos', 'pattern' => 'admin.products.*', 'icon' => 'box'],
        ['route' => 'admin.categories.index', 'label' => 'Categorías', 'pattern' => 'admin.categories.*', 'icon' => 'tag'],
        ['route' => 'admin.orders.index', 'label' => 'Pedidos', 'pattern' => 'admin.orders.*', 'icon' => 'cart'],
        ['route' => 'admin.customers.index', 'label' => 'Clientes', 'pattern' => 'admin.customers.*', 'icon' => 'users'],
        ['route' => 'admin.appearance.index', 'label' => 'Apariencia', 'pattern' => 'admin.appearance.*', 'icon' => 'palette'],
        ['route' => 'admin.banners.index', 'label' => 'Banners', 'pattern' => 'admin.banners.*', 'icon' => 'image'],
        ['route' => 'admin.media.index', 'label' => 'Medios', 'pattern' => 'admin.media.*', 'icon' => 'photo'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administración') · {{ $siteSettings['site_name'] }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --brand: {{ $siteSettings['theme_primary'] ?? '#c2185b' }};
            --brand-dark: {{ $siteSettings['theme_primary_dark'] ?? '#8e1244' }};
            --brand-soft: {{ $siteSettings['theme_secondary'] ?? '#fce4ec' }};
            --accent: {{ $siteSettings['theme_accent'] ?? '#b08968' }};
            --font-heading: '{{ $siteSettings['theme_heading_font'] ?? 'Playfair Display' }}', Georgia, serif;
            --font-body: '{{ $siteSettings['theme_body_font'] ?? 'Inter' }}', system-ui, sans-serif;
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased" x-data="{ sidebar: false }">
    <div class="min-h-screen lg:flex">
        <div x-show="sidebar" @click="sidebar = false" class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden"></div>

        <aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-slate-900 text-slate-300 transition-transform duration-200 lg:translate-x-0">
            <div class="flex h-20 items-center gap-3 border-b border-white/10 px-5">
                <span class="grid h-10 w-10 place-items-center rounded-xl text-lg text-white" style="background-color: var(--brand)">✿</span>
                <div>
                    <p class="text-sm font-semibold text-white">{{ $siteSettings['site_name'] }}</p>
                    <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500">Administración</p>
                </div>
            </div>

            <nav class="admin-scroll flex-1 space-y-1 overflow-y-auto px-3 py-5">
                @foreach ($nav as $item)
                    @php $active = request()->routeIs($item['pattern']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition {{ $active ? 'bg-white/10 font-semibold text-white' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                        <span class="grid h-5 w-5 place-items-center">
                            @switch($item['icon'])
                                @case('grid')
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 5.25h6.5v6.5h-6.5zM13.75 5.25h6.5v6.5h-6.5zM3.75 15.25h6.5v3.5h-6.5zM13.75 15.25h6.5v3.5h-6.5z" /></svg>
                                    @break
                                @case('box')
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" /></svg>
                                    @break
                                @case('tag')
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581a2.25 2.25 0 0 0 3.181 0l4.318-4.318a2.25 2.25 0 0 0 0-3.181L11.159 3.66A2.25 2.25 0 0 0 9.568 3Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" /></svg>
                                    @break
                                @case('cart')
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" /></svg>
                                    @break
                                @case('users')
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                                    @break
                                @case('palette')
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.098 19.902a3.75 3.75 0 0 0 5.304 0l6.401-6.402M6.75 21A3.75 3.75 0 0 1 3 17.25V4.125C3 3.504 3.504 3 4.125 3h5.25c.621 0 1.125.504 1.125 1.125v4.072M6.75 21a3.75 3.75 0 0 0 3.75-3.75V8.197M6.75 21h13.125c.621 0 1.125-.504 1.125-1.125v-5.25c0-.621-.504-1.125-1.125-1.125h-4.072M10.5 8.197l2.88-2.88c.438-.439 1.15-.439 1.59 0l3.712 3.713c.44.44.44 1.152 0 1.59l-2.879 2.88M6.75 17.25h.008v.008H6.75v-.008Z" /></svg>
                                    @break
                                @case('image')
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" /></svg>
                                    @break
                                @default
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75 8.25 9.75l4.5 4.5 2.25-2.25 6 6M2.25 18.75h19.5" /></svg>
                            @endswitch
                        </span>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-white/10 p-3">
                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-slate-400 transition hover:bg-white/5 hover:text-white">
                    <span class="text-base">↗</span> Ver tienda
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-slate-400 transition hover:bg-white/5 hover:text-white">
                        <span class="text-base">⎋</span> Cerrar sesión
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col lg:pl-64">
            <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
                <div class="flex h-16 items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-3">
                        <button @click="sidebar = true" class="grid h-9 w-9 place-items-center rounded-lg text-slate-500 hover:bg-slate-100 lg:hidden" aria-label="Abrir menú">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                        </button>
                        <div>
                            <h1 class="text-sm font-semibold text-slate-900">@yield('heading', 'Panel')</h1>
                            @hasSection('subheading')
                                <p class="text-xs text-slate-400">@yield('subheading')</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="hidden text-right sm:block">
                            <p class="text-xs font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] uppercase tracking-wide text-slate-400">Administrador</p>
                        </div>
                        <span class="grid h-9 w-9 place-items-center rounded-full text-sm font-semibold text-white" style="background-color: var(--brand)">
                            {{ mb_substr(auth()->user()->name, 0, 1) }}
                        </span>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    @if (session('success') || session('error'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-transition
             class="fixed bottom-5 right-5 z-50 max-w-sm">
            <div class="flex items-start gap-3 rounded-2xl border px-4 py-3 shadow-xl {{ session('error') ? 'border-red-200 bg-red-50 text-red-800' : 'border-emerald-200 bg-emerald-50 text-emerald-800' }}">
                <span class="text-lg leading-none">{{ session('error') ? '!' : '✓' }}</span>
                <p class="text-sm">{{ session('error') ?? session('success') }}</p>
                <button @click="show = false" class="ml-2 text-xs opacity-60 hover:opacity-100">✕</button>
            </div>
        </div>
    @endif
</body>
</html>
