@extends('layouts.admin')

@section('title', 'Apariencia')
@section('heading', 'Apariencia y contenido')
@section('subheading', 'Personaliza colores, textos e imágenes de la tienda')

@section('content')
    @if ($errors->any())
        <div class="mb-5 rounded-2xl border border-[color-mix(in_srgb,var(--brand)_25%,white)] bg-brand-soft px-4 py-3 text-sm text-brand-dark">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.appearance.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid gap-6 xl:grid-cols-2">
            {{-- Identidad --}}
            <div class="card p-6">
                <h2 class="text-lg font-semibold text-slate-900">Identidad de la tienda</h2>
                <div class="mt-4 space-y-4">
                    <div>
                        <label class="label">Nombre</label>
                        <input name="site_name" value="{{ old('site_name', $settings['site_name']) }}" class="input-base">
                    </div>
                    <div>
                        <label class="label">Eslogan</label>
                        <input name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline']) }}" class="input-base">
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label">Correo</label>
                            <input name="site_email" type="email" value="{{ old('site_email', $settings['site_email']) }}" class="input-base">
                        </div>
                        <div>
                            <label class="label">Teléfono</label>
                            <input name="site_phone" value="{{ old('site_phone', $settings['site_phone']) }}" class="input-base">
                        </div>
                    </div>
                    <div>
                        <label class="label">Dirección</label>
                        <input name="site_address" value="{{ old('site_address', $settings['site_address']) }}" class="input-base">
                    </div>
                    <div>
                        <label class="label">Texto "sobre nosotros" (footer)</label>
                        <textarea name="footer_about" rows="3" class="input-base">{{ old('footer_about', $settings['footer_about']) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Colores y tipografía --}}
            <div class="card p-6">
                <h2 class="text-lg font-semibold text-slate-900">Colores y tipografía</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    @foreach ([
                        'theme_primary' => 'Color principal',
                        'theme_primary_dark' => 'Color principal oscuro',
                        'theme_secondary' => 'Color secundario',
                        'theme_accent' => 'Color de acento',
                    ] as $key => $label)
                        <div x-data="{ color: '{{ old($key, $settings[$key]) }}' }">
                            <label class="label">{{ $label }}</label>
                            <div class="flex items-center gap-2">
                                <input type="color" x-model="color" class="h-10 w-12 cursor-pointer rounded-lg border border-slate-300 bg-white p-1">
                                <input type="text" name="{{ $key }}" x-model="color" class="input-base font-mono uppercase" maxlength="7" placeholder="#c2185b">
                            </div>
                        </div>
                    @endforeach
                    <div>
                        <label class="label">Fuente de títulos</label>
                        <select name="theme_heading_font" class="input-base">
                            @foreach (['Playfair Display', 'Lora', 'Poppins', 'Montserrat', 'Inter'] as $font)
                                <option value="{{ $font }}" @selected($settings['theme_heading_font'] === $font)>{{ $font }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label">Fuente del cuerpo</label>
                        <select name="theme_body_font" class="input-base">
                            @foreach (['Inter', 'Poppins', 'Montserrat', 'Lora'] as $font)
                                <option value="{{ $font }}" @selected($settings['theme_body_font'] === $font)>{{ $font }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Hero --}}
        <div class="card p-6">
            <h2 class="text-lg font-semibold text-slate-900">Sección principal (hero)</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label">Etiqueta superior</label>
                    <input name="hero_eyebrow" value="{{ old('hero_eyebrow', $settings['hero_eyebrow']) }}" class="input-base">
                </div>
                <div>
                    <label class="label">Texto del botón</label>
                    <input name="hero_cta_text" value="{{ old('hero_cta_text', $settings['hero_cta_text']) }}" class="input-base">
                </div>
                <div class="sm:col-span-2">
                    <label class="label">Título</label>
                    <input name="hero_title" value="{{ old('hero_title', $settings['hero_title']) }}" class="input-base">
                </div>
                <div class="sm:col-span-2">
                    <label class="label">Subtítulo</label>
                    <textarea name="hero_subtitle" rows="2" class="input-base">{{ old('hero_subtitle', $settings['hero_subtitle']) }}</textarea>
                </div>
                <div>
                    <label class="label">Enlace del botón</label>
                    <input name="hero_cta_link" value="{{ old('hero_cta_link', $settings['hero_cta_link']) }}" class="input-base">
                </div>
                <div>
                    <label class="label">Imagen principal</label>
                    <input type="file" name="hero_image" accept="image/*" class="input-base !py-2 text-xs">
                    <input type="hidden" name="hero_image_current" value="{{ $settings['hero_image'] }}">
                    @if (\App\Support\ImageUpload::url($settings['hero_image']))
                        <img src="{{ \App\Support\ImageUpload::url($settings['hero_image']) }}" alt="Hero" class="mt-2 h-20 w-32 rounded-lg object-cover">
                    @endif
                </div>
            </div>
        </div>

        {{-- Secciones / anuncio --}}
        <div class="grid gap-6 xl:grid-cols-2">
            <div class="card p-6">
                <h2 class="text-lg font-semibold text-slate-900">Anuncio superior</h2>
                <div class="mt-4 space-y-3">
                    <div>
                        <label class="label">Texto del anuncio</label>
                        <input name="announcement_text" value="{{ old('announcement_text', $settings['announcement_text']) }}" class="input-base">
                    </div>
                    <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="announcement_active" value="1" @checked($settings['announcement_active'] === '1') class="rounded border-slate-300 text-brand focus:ring-[var(--brand)]">
                        Mostrar anuncio en la tienda
                    </label>
                </div>

                <h3 class="mt-6 text-sm font-semibold text-slate-800">Secciones de la home</h3>
                <div class="mt-3 space-y-3">
                    <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="home_show_featured" value="1" @checked($settings['home_show_featured'] === '1') class="rounded border-slate-300 text-brand focus:ring-[var(--brand)]">
                        Mostrar productos destacados
                    </label>
                    <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="home_show_categories" value="1" @checked($settings['home_show_categories'] === '1') class="rounded border-slate-300 text-brand focus:ring-[var(--brand)]">
                        Mostrar categorías
                    </label>
                    <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="home_show_new" value="1" @checked($settings['home_show_new'] === '1') class="rounded border-slate-300 text-brand focus:ring-[var(--brand)]">
                        Mostrar novedades
                    </label>
                </div>
            </div>

            <div class="card p-6">
                <h2 class="text-lg font-semibold text-slate-900">Envío y redes</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label">Costo de envío (S/)</label>
                        <input name="shipping_cost" type="number" step="0.01" min="0" value="{{ old('shipping_cost', $settings['shipping_cost']) }}" class="input-base">
                    </div>
                    <div>
                        <label class="label">Envío gratis desde (S/)</label>
                        <input name="free_shipping_from" type="number" step="0.01" min="0" value="{{ old('free_shipping_from', $settings['free_shipping_from']) }}" class="input-base">
                    </div>
                    <div>
                        <label class="label">Símbolo de moneda</label>
                        <input name="currency" value="{{ old('currency', $settings['currency']) }}" class="input-base">
                    </div>
                    <div>
                        <label class="label">WhatsApp</label>
                        <input name="site_whatsapp" value="{{ old('site_whatsapp', $settings['site_whatsapp']) }}" class="input-base">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label">Instagram</label>
                        <input name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url']) }}" class="input-base">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label">Facebook</label>
                        <input name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url']) }}" class="input-base">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label">TikTok</label>
                        <input name="tiktok_url" value="{{ old('tiktok_url', $settings['tiktok_url']) }}" class="input-base">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label">URL de WhatsApp (opcional)</label>
                        <input name="whatsapp_url" value="{{ old('whatsapp_url', $settings['whatsapp_url']) }}" class="input-base">
                    </div>
                </div>
            </div>
        </div>

        {{-- Logos --}}
        <div class="card p-6">
            <h2 class="text-lg font-semibold text-slate-900">Logo y favicon</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label">Logo</label>
                    <input type="file" name="logo" accept="image/*" class="input-base !py-2 text-xs">
                    <input type="hidden" name="logo_path_current" value="{{ $settings['logo_path'] }}">
                    @if (\App\Support\ImageUpload::url($settings['logo_path']))
                        <img src="{{ \App\Support\ImageUpload::url($settings['logo_path']) }}" alt="Logo" class="mt-2 h-12 w-auto">
                    @endif
                </div>
                <div>
                    <label class="label">Favicon</label>
                    <input type="file" name="favicon" accept="image/*" class="input-base !py-2 text-xs">
                    <input type="hidden" name="favicon_path_current" value="{{ $settings['favicon_path'] }}">
                    @if (\App\Support\ImageUpload::url($settings['favicon_path']))
                        <img src="{{ \App\Support\ImageUpload::url($settings['favicon_path']) }}" alt="Favicon" class="mt-2 h-8 w-8">
                    @endif
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button class="btn-primary">Guardar apariencia</button>
        </div>
    </form>
@endsection
