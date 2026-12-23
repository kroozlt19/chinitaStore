@extends('layouts.admin')

@section('title', $banner->exists ? 'Editar banner' : 'Nuevo banner')
@section('heading', $banner->exists ? 'Editar banner' : 'Nuevo banner')
@section('subheading', 'Configura la imagen y el enlace promocional')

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

    <form method="POST" action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}"
          enctype="multipart/form-data" class="grid gap-6 xl:grid-cols-[1fr_340px]">
        @csrf
        @if ($banner->exists)
            @method('PUT')
        @endif

        <div class="card p-6">
            <h2 class="text-lg font-semibold text-slate-900">Información del banner</h2>
            <div class="mt-4 space-y-4">
                <div>
                    <label class="label">Título *</label>
                    <input name="title" value="{{ old('title', $banner->title) }}" required class="input-base">
                </div>
                <div>
                    <label class="label">Subtítulo</label>
                    <input name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}" class="input-base">
                </div>
                <div>
                    <label class="label">Enlace</label>
                    <input name="link" value="{{ old('link', $banner->link) }}" class="input-base" placeholder="https://...">
                </div>
                <div>
                    <label class="label">Imagen</label>
                    <input type="file" name="image" accept="image/*" class="input-base !py-2 text-xs">
                    @if ($banner->image_url)
                        <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="mt-3 h-28 w-full rounded-xl object-cover">
                    @endif
                </div>
            </div>
        </div>

        <aside class="space-y-6">
            <div class="card p-6">
                <h2 class="text-lg font-semibold text-slate-900">Publicación</h2>
                <div class="mt-4 space-y-3">
                    <div>
                        <label class="label">Orden</label>
                        <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $banner->sort_order ?? 0) }}" class="input-base">
                    </div>
                    <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $banner->exists ? $banner->is_active : true)) class="rounded border-slate-300 text-brand focus:ring-[var(--brand)]">
                        Banner activo
                    </label>
                </div>
            </div>

            <div class="card p-6">
                <button class="btn-primary w-full">{{ $banner->exists ? 'Guardar cambios' : 'Crear banner' }}</button>
                <a href="{{ route('admin.banners.index') }}" class="btn-outline mt-2 w-full">Cancelar</a>
            </div>
        </aside>
    </form>
@endsection
