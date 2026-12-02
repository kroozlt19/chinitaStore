@extends('layouts.store')

@section('title', 'Mi perfil · '.$siteSettings['site_name'])

@section('content')
    <div class="container-store py-10">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.25em] text-rose-500">Mi cuenta</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">Mi perfil</h1>
            <p class="mt-1 text-sm text-slate-500">Actualiza tus datos personales y contraseña.</p>
        </div>

        <div class="mt-6">
            @include('partials.account-nav')
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            <div class="card p-6">
                <h2 class="text-lg font-semibold text-slate-900">Datos personales</h2>
                <form method="POST" action="{{ route('account.profile.update') }}" class="mt-5 space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="name" class="label">Nombre completo</label>
                        <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}" class="input-base">
                        @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="label">Correo electrónico</label>
                        <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}" class="input-base">
                        @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="phone" class="label">Teléfono</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" class="input-base">
                        @error('phone') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <button class="btn-primary">Guardar cambios</button>
                </form>
            </div>

            <div class="card p-6">
                <h2 class="text-lg font-semibold text-slate-900">Cambiar contraseña</h2>
                <form method="POST" action="{{ route('account.password.update') }}" class="mt-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="label">Contraseña actual</label>
                        <input id="current_password" name="current_password" type="password" required class="input-base" autocomplete="current-password">
                        @error('current_password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="label">Nueva contraseña</label>
                        <input id="password" name="password" type="password" required class="input-base" autocomplete="new-password">
                        @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="label">Confirmar nueva contraseña</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required class="input-base" autocomplete="new-password">
                    </div>

                    <button class="btn-primary">Actualizar contraseña</button>
                </form>
            </div>
        </div>
    </div>
@endsection
