@extends('layouts.admin')

@section('title', 'Biblioteca de medios')
@section('heading', 'Biblioteca de medios')
@section('subheading', 'Sube y administra las imágenes de la tienda')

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

    <div class="card mb-6 p-6">
        <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="flex flex-col gap-4 sm:flex-row sm:items-end">
            @csrf
            <div class="flex-1">
                <label class="label">Subir imágenes</label>
                <input type="file" name="files[]" accept="image/*" multiple required class="input-base !py-2 text-xs">
                <p class="mt-1 text-[11px] text-slate-400">Puedes seleccionar varias imágenes. Máx. 8 MB cada una.</p>
            </div>
            <button class="btn-primary !py-2.5 text-xs">Subir imágenes</button>
        </form>
    </div>

    @if ($media->isEmpty())
        <div class="card grid place-items-center px-6 py-16 text-center">
            <p class="text-4xl">📷</p>
            <p class="mt-3 text-sm font-medium text-slate-700">La biblioteca está vacía</p>
            <p class="mt-1 text-xs text-slate-400">Sube tu primera imagen para usarla en productos, banners o el hero.</p>
        </div>
    @else
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
            @foreach ($media as $item)
                <div class="group overflow-hidden rounded-2xl border border-slate-200 bg-white">
                    <div class="relative aspect-square bg-slate-100">
                        <img src="{{ $item->url }}" alt="{{ $item->name }}" class="h-full w-full object-cover">
                        <form method="POST" action="{{ route('admin.media.destroy', $item) }}" onsubmit="return confirm('¿Eliminar esta imagen?')"
                              class="absolute right-2 top-2 opacity-0 transition group-hover:opacity-100">
                            @csrf
                            @method('DELETE')
                            <button class="grid h-8 w-8 place-items-center rounded-full bg-brand text-white shadow hover:brightness-110" aria-label="Eliminar">✕</button>
                        </form>
                    </div>
                    <div class="p-3">
                        <p class="line-clamp-1 text-xs font-medium text-slate-700">{{ $item->name }}</p>
                        <p class="mt-0.5 text-[10px] text-slate-400">{{ number_format($item->size / 1024, 0) }} KB</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $media->links() }}
        </div>
    @endif
@endsection
