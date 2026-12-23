@extends('layouts.admin')

@section('title', $category->exists ? 'Editar categoría' : 'Nueva categoría')
@section('heading', $category->exists ? 'Editar categoría' : 'Nueva categoría')
@section('subheading', 'Define el nombre y la imagen de la categoría')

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

    <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
          enctype="multipart/form-data" class="grid gap-6 xl:grid-cols-[1fr_340px]">
        @csrf
        @if ($category->exists)
            @method('PUT')
        @endif

        <div class="card p-6">
            <h2 class="text-lg font-semibold text-slate-900">Información de la categoría</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="label">Nombre *</label>
                    <input name="name" value="{{ old('name', $category->name) }}" required class="input-base">
                </div>
                <div>
                    <label class="label">Slug (opcional)</label>
                    <input name="slug" value="{{ old('slug', $category->slug) }}" class="input-base" placeholder="se-genera-automatico">
                </div>
                <div>
                    <label class="label">Orden</label>
                    <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="input-base">
                </div>
                <div class="sm:col-span-2">
                    <label class="label">Descripción</label>
                    <textarea name="description" rows="4" class="input-base">{{ old('description', $category->description) }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="label">Imagen</label>
                    <input name="image" type="file" accept="image/*" class="input-base !py-2 text-xs">
                    @if ($category->image_url)
                        <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="mt-3 h-24 w-24 rounded-xl object-cover">
                    @endif
                </div>
            </div>
        </div>

        <aside class="space-y-6">
            <div class="card p-6">
                <h2 class="text-lg font-semibold text-slate-900">Visibilidad</h2>
                <label class="mt-4 flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->exists ? $category->is_active : true)) class="rounded border-slate-300 text-brand focus:ring-[var(--brand)]">
                    Categoría activa
                </label>
            </div>

            <div class="card p-6">
                <button class="btn-primary w-full">{{ $category->exists ? 'Guardar cambios' : 'Crear categoría' }}</button>
                <a href="{{ route('admin.categories.index') }}" class="btn-outline mt-2 w-full">Cancelar</a>
            </div>
        </aside>
    </form>
@endsection
