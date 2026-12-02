@php
    $settings = $siteSettings ?? \App\Models\Setting::defaults();
    $logoUrl = \App\Support\ImageUpload::url($settings['logo_path'] ?? null);
    $faviconUrl = \App\Support\ImageUpload::url($settings['favicon_path'] ?? null);
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', $settings['site_tagline'])">
    <title>@yield('title', $settings['site_name'].' · '.$settings['site_tagline'])</title>
    @if ($faviconUrl)
        <link rel="icon" href="{{ $faviconUrl }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --brand: {{ $settings['theme_primary'] }};
            --brand-dark: {{ $settings['theme_primary_dark'] }};
            --brand-soft: {{ $settings['theme_secondary'] }};
            --accent: {{ $settings['theme_accent'] }};
            --font-heading: '{{ $settings['theme_heading_font'] }}', Georgia, serif;
            --font-body: '{{ $settings['theme_body_font'] }}', system-ui, sans-serif;
        }
    </style>
</head>
<body class="flex min-h-screen flex-col">
    @if (($settings['announcement_active'] ?? '1') === '1' && filled($settings['announcement_text'] ?? null))
        <div class="text-center text-xs font-medium tracking-wide text-white" style="background-color: var(--brand-dark)">
            <div class="container-store py-2">{{ $settings['announcement_text'] }}</div>
        </div>
    @endif

    <header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/90 backdrop-blur">
        <div class="container-store flex h-20 items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                @if ($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $settings['site_name'] }}" class="h-11 w-auto">
                @else
                    <span class="grid h-11 w-11 place-items-center rounded-full text-lg text-white shadow-md" style="background-color: var(--brand)">✿</span>
                    <span class="leading-tight">
                        <span class="block text-lg font-semibold tracking-tight text-slate-900" style="font-family: var(--font-heading)">{{ $settings['site_name'] }}</span>
                        <span class="block text-[10px] uppercase tracking-[0.28em] text-slate-400">{{ $settings['site_tagline'] }}</span>
                    </span>
                @endif
            </a>

            <nav class="hidden items-center gap-7 text-sm font-medium text-slate-600 lg:flex">
                <a href="{{ route('home') }}" class="transition hover:text-slate-900">Inicio</a>
                <a href="{{ route('products.index') }}" class="transition hover:text-slate-900">Productos</a>
                @foreach ($navCategories->take(4) as $category)
                    <a href="{{ route('products.index', ['categoria' => $category->slug]) }}" class="transition hover:text-slate-900">{{ $category->name }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-1 sm:gap-2">
                <form action="{{ route('products.index') }}" method="GET" class="hidden items-center md:flex">
                    <div class="relative">
                        <input type="search" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar productos..."
                               class="w-44 rounded-full border border-slate-200 bg-slate-50 py-2 pl-4 pr-9 text-sm outline-none transition focus:w-56 focus:border-slate-300 focus:bg-white lg:w-52">
                        <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700" aria-label="Buscar">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </button>
                    </div>
                </form>

                <div class="relative" x-data="{ account: false }">
                    <button @click="account = !account" type="button" class="grid h-10 w-10 place-items-center rounded-full text-slate-600 transition hover:bg-slate-100" aria-label="Mi cuenta">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </button>
                    <div x-show="account" @click.outside="account = false" x-transition
                         class="absolute right-0 mt-2 w-56 overflow-hidden rounded-2xl border border-slate-100 bg-white p-2 shadow-xl">
                        @auth
                            <p class="px-3 py-2 text-xs text-slate-400">Hola, {{ auth()->user()->name }}</p>
                            <a href="{{ route('account.index') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">Mi cuenta</a>
                            <a href="{{ route('account.orders.index') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">Mis pedidos</a>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-rose-600 hover:bg-rose-50">Panel de administración</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="mt-1 w-full rounded-xl px-3 py-2 text-left text-sm text-slate-500 hover:bg-slate-50">Cerrar sesión</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">Iniciar sesión</a>
                            <a href="{{ route('register') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">Crear cuenta</a>
                        @endauth
                    </div>
                </div>

                <a href="{{ route('cart.index') }}" class="relative grid h-10 w-10 place-items-center rounded-full text-slate-600 transition hover:bg-slate-100" aria-label="Carrito">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                    </svg>
                    @if ($cartCount > 0)
                        <span class="absolute -right-0.5 -top-0.5 grid h-5 min-w-5 place-items-center rounded-full px-1 text-[10px] font-bold text-white" style="background-color: var(--brand)">{{ $cartCount }}</span>
                    @endif
                </a>

                <button @click="open = !open" type="button" class="grid h-10 w-10 place-items-center rounded-full text-slate-600 transition hover:bg-slate-100 lg:hidden" aria-label="Menú">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="open" x-transition class="border-t border-slate-100 bg-white lg:hidden">
            <div class="container-store space-y-1 py-4">
                <form action="{{ route('products.index') }}" method="GET" class="mb-3">
                    <input type="search" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar productos..."
                           class="input-base">
                </form>
                <a href="{{ route('home') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Inicio</a>
                <a href="{{ route('products.index') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Productos</a>
                @foreach ($navCategories as $category)
                    <a href="{{ route('products.index', ['categoria' => $category->slug]) }}" class="block rounded-xl px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">{{ $category->name }}</a>
                @endforeach
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-slate-200 bg-white">
        <div class="container-store grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <p class="text-xl font-semibold text-slate-900" style="font-family: var(--font-heading)">{{ $settings['site_name'] }}</p>
                <p class="mt-3 text-sm leading-relaxed text-slate-500">{{ $settings['footer_about'] }}</p>
                <div class="mt-4 flex gap-3">
                    @if (filled($settings['instagram_url'] ?? null))
                        <a href="{{ $settings['instagram_url'] }}" target="_blank" rel="noopener" class="grid h-9 w-9 place-items-center rounded-full bg-slate-100 text-slate-600 transition hover:bg-slate-200" aria-label="Instagram">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 1.366.062 2.633.334 3.608 1.31.975.975 1.247 2.242 1.309 3.608.058 1.266.07 1.646.07 4.85s-.012 3.584-.07 4.85c-.062 1.366-.334 2.633-1.31 3.608-.975.975-2.242 1.247-3.608 1.309-1.266.058-1.646.07-4.85.07s-3.584-.012-4.85-.07c-1.366-.062-2.633-.334-3.608-1.31-.975-.975-1.247-2.242-1.309-3.608C2.175 15.584 2.163 15.204 2.163 12s.012-3.584.07-4.85c.062-1.366.334-2.633 1.31-3.608.975-.975 2.242-1.247 3.608-1.309C8.416 2.175 8.796 2.163 12 2.163Zm0 1.802c-3.15 0-3.51.012-4.75.068-.9.041-1.39.192-1.716.318-.43.168-.737.368-1.06.69-.322.323-.522.63-.69 1.06-.126.326-.277.816-.318 1.716-.056 1.24-.068 1.6-.068 4.75s.012 3.51.068 4.75c.041.9.192 1.39.318 1.716.168.43.368.737.69 1.06.323.322.63.522 1.06.69.326.126.816.277 1.716.318 1.24.056 1.6.068 4.75.068s3.51-.012 4.75-.068c.9-.041 1.39-.192 1.716-.318.43-.168.737-.368 1.06-.69.322-.323.522-.63.69-1.06.126-.326.277-.816.318-1.716.056-1.24.068-1.6.068-4.75s-.012-3.51-.068-4.75c-.041-.9-.192-1.39-.318-1.716a2.86 2.86 0 0 0-.69-1.06 2.86 2.86 0 0 0-1.06-.69c-.326-.126-.816-.277-1.716-.318-1.24-.056-1.6-.068-4.75-.068Zm0 3.065A4.97 4.97 0 1 1 12 16.97a4.97 4.97 0 0 1 0-9.94Zm0 8.2a3.23 3.23 0 1 0 0-6.46 3.23 3.23 0 0 0 0 6.46Zm5.175-8.44a1.16 1.16 0 1 1-2.32 0 1.16 1.16 0 0 1 2.32 0Z"/></svg>
                        </a>
                    @endif
                    @if (filled($settings['facebook_url'] ?? null))
                        <a href="{{ $settings['facebook_url'] }}" target="_blank" rel="noopener" class="grid h-9 w-9 place-items-center rounded-full bg-slate-100 text-slate-600 transition hover:bg-slate-200" aria-label="Facebook">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.23.2 2.23.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0 0 22 12Z"/></svg>
                        </a>
                    @endif
                    @if (filled($settings['tiktok_url'] ?? null))
                        <a href="{{ $settings['tiktok_url'] }}" target="_blank" rel="noopener" class="grid h-9 w-9 place-items-center rounded-full bg-slate-100 text-slate-600 transition hover:bg-slate-200" aria-label="TikTok">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M16.6 5.82a5.5 5.5 0 0 1-3.3-1.1v9.6a5.13 5.13 0 1 1-5.13-5.13c.2 0 .4.01.6.04v2.6a2.55 2.55 0 1 0 1.93 2.49V2h2.6a5.5 5.5 0 0 0 5.5 5.5v2.6a8.1 8.1 0 0 1-2.2-.3V5.82Z"/></svg>
                        </a>
                    @endif
                </div>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Tienda</p>
                <ul class="mt-4 space-y-2 text-sm text-slate-500">
                    <li><a href="{{ route('products.index') }}" class="link-muted">Todos los productos</a></li>
                    @foreach ($navCategories->take(5) as $category)
                        <li><a href="{{ route('products.index', ['categoria' => $category->slug]) }}" class="link-muted">{{ $category->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Mi cuenta</p>
                <ul class="mt-4 space-y-2 text-sm text-slate-500">
                    @auth
                        <li><a href="{{ route('account.index') }}" class="link-muted">Mi cuenta</a></li>
                        <li><a href="{{ route('account.orders.index') }}" class="link-muted">Mis pedidos</a></li>
                        <li><a href="{{ route('account.addresses.index') }}" class="link-muted">Mis direcciones</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="link-muted">Iniciar sesión</a></li>
                        <li><a href="{{ route('register') }}" class="link-muted">Crear cuenta</a></li>
                    @endauth
                    <li><a href="{{ route('cart.index') }}" class="link-muted">Carrito</a></li>
                </ul>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Contacto</p>
                <ul class="mt-4 space-y-2 text-sm text-slate-500">
                    <li>{{ $settings['site_email'] }}</li>
                    <li>{{ $settings['site_phone'] }}</li>
                    <li>{{ $settings['site_address'] }}</li>
                </ul>
                <p class="mt-4 text-xs text-slate-400">Lun a sáb · 9:00 a 19:00</p>
            </div>
        </div>
        <div class="border-t border-slate-100">
            <div class="container-store flex flex-col items-center justify-between gap-2 py-5 text-xs text-slate-400 sm:flex-row">
                <p>© {{ date('Y') }} {{ $settings['site_name'] }}. Todos los derechos reservados.</p>
                <p>Hecho con cariño para tu belleza.</p>
            </div>
        </div>
    </footer>

    @if (session('success') || session('error'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-transition
             class="fixed bottom-5 right-5 z-50 max-w-sm">
            <div class="flex items-start gap-3 rounded-2xl border px-4 py-3 shadow-xl {{ session('error') ? 'border-rose-200 bg-rose-50 text-rose-800' : 'border-emerald-200 bg-emerald-50 text-emerald-800' }}">
                <span class="text-lg leading-none">{{ session('error') ? '!' : '✓' }}</span>
                <p class="text-sm">{{ session('error') ?? session('success') }}</p>
                <button @click="show = false" class="ml-2 text-xs opacity-60 hover:opacity-100">✕</button>
            </div>
        </div>
    @endif
</body>
</html>
