@extends('layouts.store')

@section('title', 'Mis direcciones · '.$siteSettings['site_name'])

@section('content')
    <div class="container-store py-10">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.25em] text-rose-500">Mi cuenta</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">Mis direcciones</h1>
            <p class="mt-1 text-sm text-slate-500">Guarda tus direcciones para agilizar tus próximas compras.</p>
        </div>

        <div class="mt-6">
            @include('partials.account-nav')
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-[360px_1fr]">
            <div class="card h-fit p-6">
                <h2 class="text-lg font-semibold text-slate-900">Nueva dirección</h2>
                <form method="POST" action="{{ route('account.addresses.store') }}" class="mt-4 space-y-3">
                    @csrf
                    <div>
                        <label class="label">Etiqueta</label>
                        <input name="label" type="text" value="{{ old('label', 'Casa') }}" required class="input-base">
                        @error('label') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label">Recibe</label>
                        <input name="recipient" type="text" value="{{ old('recipient', $user->name ?? '') }}" required class="input-base">
                        @error('recipient') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label">Teléfono</label>
                        <input name="phone" type="text" value="{{ old('phone', $user->phone ?? '') }}" required class="input-base">
                        @error('phone') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label">Dirección</label>
                        <input name="address" type="text" value="{{ old('address') }}" required class="input-base" placeholder="Av. / Calle, número, dpto.">
                        @error('address') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label">Ciudad / Distrito</label>
                        <input name="city" type="text" value="{{ old('city') }}" required class="input-base">
                        @error('city') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label">Referencia (opcional)</label>
                        <input name="reference" type="text" value="{{ old('reference') }}" class="input-base">
                    </div>
                    <button class="btn-primary w-full">Guardar dirección</button>
                </form>
            </div>

            <div class="space-y-4">
                @if ($addresses->isEmpty())
                    <div class="card grid place-items-center px-6 py-16 text-center">
                        <p class="text-4xl">📍</p>
                        <p class="mt-3 text-sm font-medium text-slate-700">Todavía no tienes direcciones guardadas</p>
                    </div>
                @endif

                @foreach ($addresses as $address)
                    <div class="card p-5" x-data="{ edit: false }">
                        <div x-show="!edit" class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="text-sm font-semibold text-slate-900">{{ $address->label }}</p>
                                    @if ($address->is_default)
                                        <span class="badge bg-rose-50 text-rose-700">Principal</span>
                                    @endif
                                </div>
                                <p class="mt-1 text-sm text-slate-600">{{ $address->recipient }} · {{ $address->phone }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $address->address }}, {{ $address->city }}</p>
                                @if ($address->reference)
                                    <p class="text-xs text-slate-400">Ref: {{ $address->reference }}</p>
                                @endif
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                @if (! $address->is_default)
                                    <form method="POST" action="{{ route('account.addresses.default', $address) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="rounded-full border border-slate-200 px-3 py-1.5 text-xs text-slate-600 hover:bg-slate-50">Hacer principal</button>
                                    </form>
                                @endif
                                <button type="button" @click="edit = true" class="rounded-full border border-slate-200 px-3 py-1.5 text-xs text-slate-600 hover:bg-slate-50">Editar</button>
                                <form method="POST" action="{{ route('account.addresses.destroy', $address) }}" onsubmit="return confirm('¿Eliminar esta dirección?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-full border border-rose-200 px-3 py-1.5 text-xs text-rose-600 hover:bg-rose-50">Eliminar</button>
                                </form>
                            </div>
                        </div>

                        <form x-show="edit" method="POST" action="{{ route('account.addresses.update', $address) }}" class="space-y-3">
                            @csrf
                            @method('PATCH')
                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="label">Etiqueta</label>
                                    <input name="label" value="{{ $address->label }}" required class="input-base">
                                </div>
                                <div>
                                    <label class="label">Recibe</label>
                                    <input name="recipient" value="{{ $address->recipient }}" required class="input-base">
                                </div>
                                <div>
                                    <label class="label">Teléfono</label>
                                    <input name="phone" value="{{ $address->phone }}" required class="input-base">
                                </div>
                                <div>
                                    <label class="label">Ciudad / Distrito</label>
                                    <input name="city" value="{{ $address->city }}" required class="input-base">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="label">Dirección</label>
                                    <input name="address" value="{{ $address->address }}" required class="input-base">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="label">Referencia</label>
                                    <input name="reference" value="{{ $address->reference }}" class="input-base">
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <button class="btn-primary !py-2 text-xs">Guardar cambios</button>
                                <button type="button" @click="edit = false" class="btn-outline !py-2 text-xs">Cancelar</button>
                            </div>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
