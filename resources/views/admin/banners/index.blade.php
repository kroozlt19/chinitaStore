@extends('layouts.admin')

@section('title', 'Banners')
@section('heading', 'Banners')
@section('subheading', 'Imágenes promocionales de la página de inicio')

@section('content')
    <div class="mb-5 flex items-center justify-end">
        <a href="{{ route('admin.banners.create') }}" class="btn-primary !py-2.5 text-xs">+ Nuevo banner</a>
    </div>

    <div class="card overflow-hidden">
        @if ($banners->isEmpty())
            <div class="px-6 py-16 text-center">
                <p class="text-4xl">🖼️</p>
                <p class="mt-3 text-sm font-medium text-slate-700">Todavía no hay banners</p>
                <a href="{{ route('admin.banners.create') }}" class="btn-primary mt-5 !py-2.5 text-xs">Crear primer banner</a>
            </div>
        @else
            <div class="grid gap-4 p-5 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($banners as $banner)
                    <div class="overflow-hidden rounded-2xl border border-slate-200">
                        <div class="relative h-32 bg-slate-100">
                            @if ($banner->image_url)
                                <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="h-full w-full object-cover">
                            @else
                                <div class="grid h-full place-items-center bg-gradient-to-br from-rose-200 to-rose-400 text-xs text-white">Sin imagen</div>
                            @endif
                            <span class="absolute left-2 top-2 badge {{ $banner->is_active ? 'bg-emerald-500 text-white' : 'bg-slate-700 text-white' }}">
                                {{ $banner->is_active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </div>
                        <div class="p-4">
                            <p class="font-medium text-slate-800">{{ $banner->title }}</p>
                            <p class="mt-0.5 line-clamp-1 text-xs text-slate-400">{{ $banner->subtitle ?: 'Sin subtítulo' }}</p>
                            <div class="mt-3 flex items-center justify-end gap-2">
                                <a href="{{ route('admin.banners.edit', $banner) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50">Editar</a>
                                <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}" onsubmit="return confirm('¿Eliminar este banner?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-lg border border-[color-mix(in_srgb,var(--brand)_25%,white)] px-3 py-1.5 text-xs font-medium text-brand hover:bg-brand-soft">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
