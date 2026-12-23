@extends('layouts.admin')

@section('title', 'Categorías')
@section('heading', 'Categorías')
@section('subheading', 'Organiza el catálogo por categorías')

@section('content')
    <div class="mb-5 flex items-center justify-end">
        <a href="{{ route('admin.categories.create') }}" class="btn-primary !py-2.5 text-xs">+ Nueva categoría</a>
    </div>

    <div class="card overflow-hidden">
        @if ($categories->isEmpty())
            <div class="px-6 py-16 text-center">
                <p class="text-4xl">🏷️</p>
                <p class="mt-3 text-sm font-medium text-slate-700">Todavía no hay categorías</p>
                <a href="{{ route('admin.categories.create') }}" class="btn-primary mt-5 !py-2.5 text-xs">Crear categoría</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead class="bg-slate-50/70">
                        <tr>
                            <th>Categoría</th>
                            <th>Productos</th>
                            <th>Orden</th>
                            <th>Estado</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="h-11 w-11 shrink-0 overflow-hidden rounded-lg bg-slate-100">
                                            @if ($category->image_url)
                                                <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="h-full w-full object-cover">
                                            @else
                                                <div class="grid h-full place-items-center bg-gradient-to-br from-rose-100 to-rose-300 text-xs text-white">{{ mb_substr($category->name, 0, 1) }}</div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-medium text-slate-800">{{ $category->name }}</p>
                                            <p class="text-xs text-slate-400">/{{ $category->slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-slate-600">{{ $category->products_count }}</td>
                                <td class="text-slate-600">{{ $category->sort_order }}</td>
                                <td>
                                    <span class="badge {{ $category->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $category->is_active ? 'Activa' : 'Inactiva' }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50">Editar</a>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('¿Eliminar esta categoría? Los productos quedarán sin categoría.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-lg border border-[color-mix(in_srgb,var(--brand)_25%,white)] px-3 py-1.5 text-xs font-medium text-brand hover:bg-brand-soft">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 px-4 py-4">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
@endsection
