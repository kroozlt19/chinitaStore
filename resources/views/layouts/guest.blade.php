@php
    $settings = $siteSettings ?? \App\Models\Setting::defaults();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Acceso') · {{ $settings['site_name'] }}</title>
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
<body class="min-h-screen bg-[#fdfbfb] text-slate-800 antialiased">
    <div class="grid min-h-screen lg:grid-cols-2">
        {{-- Brand panel --}}
        <aside class="relative hidden overflow-hidden bg-slate-900 lg:flex lg:flex-col lg:justify-between lg:p-12">
            <div class="pointer-events-none absolute -left-20 top-10 h-80 w-80 rounded-full blur-3xl" style="background-color: color-mix(in srgb, var(--brand) 45%, transparent)"></div>
            <div class="pointer-events-none absolute -bottom-24 -right-16 h-96 w-96 rounded-full bg-amber-400/20 blur-3xl"></div>

            <a href="{{ route('home') }}" class="relative flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-full text-lg text-white shadow-md" style="background-color: var(--brand)">✿</span>
                <span class="leading-tight">
                    <span class="block text-lg font-semibold text-white" style="font-family: var(--font-heading)">{{ $settings['site_name'] }}</span>
                    <span class="block text-[10px] uppercase tracking-[0.28em] text-white/40">{{ $settings['site_tagline'] }}</span>
                </span>
            </a>

            <div class="relative">
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-white/50">{{ $settings['hero_eyebrow'] }}</p>
                <h1 class="mt-4 max-w-md text-4xl font-semibold leading-tight text-white" style="font-family: var(--font-heading)">
                    {{ $settings['hero_title'] }}
                </h1>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-white/60">{{ $settings['hero_subtitle'] }}</p>
            </div>

            <p class="relative text-xs text-white/40">© {{ date('Y') }} {{ $settings['site_name'] }}</p>
        </aside>

        {{-- Form panel --}}
        <main class="flex flex-col justify-center px-6 py-12 sm:px-12 lg:px-20">
            <div class="mx-auto w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-10 flex items-center gap-3 lg:hidden">
                    <span class="grid h-10 w-10 place-items-center rounded-full text-base text-white shadow-md" style="background-color: var(--brand)">✿</span>
                    <span class="text-lg font-semibold text-slate-900" style="font-family: var(--font-heading)">{{ $settings['site_name'] }}</span>
                </a>

                <a href="{{ route('home') }}" class="mb-8 inline-flex items-center gap-1 text-xs font-medium text-slate-400 hover:text-slate-700">← Volver a la tienda</a>

                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
