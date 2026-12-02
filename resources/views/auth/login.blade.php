<x-guest-layout>
    @section('title', 'Iniciar sesión')

    <h1 class="text-2xl font-semibold tracking-tight text-slate-900" style="font-family: var(--font-heading)">Bienvenida de vuelta</h1>
    <p class="mt-1 text-sm text-slate-500">Ingresa a tu cuenta para continuar comprando.</p>

    <x-auth-session-status class="mt-4 rounded-xl bg-emerald-50 px-4 py-2 text-sm text-emerald-700" :status="session('status')" />

    @if ($errors->any())
        <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="email" class="label">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="input-base">
        </div>

        <div>
            <label for="password" class="label">Contraseña</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" class="input-base">
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                Recordarme
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-xs font-medium text-slate-500 underline-offset-4 hover:text-slate-900 hover:underline">
                    ¿Olvidaste tu contraseña?
                </a>
            @endif
        </div>

        <button class="btn-primary w-full">Iniciar sesión</button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        ¿No tienes cuenta?
        <a href="{{ route('register') }}" class="font-semibold text-rose-600 hover:text-rose-700">Crear una cuenta</a>
    </p>

    <div class="mt-8 rounded-xl bg-slate-50 px-4 py-3 text-xs text-slate-500">
        <p class="font-semibold text-slate-600">Cuentas demo</p>
        <p class="mt-1">Admin: admin@chinitastore.com · password</p>
        <p>Cliente: cliente@demo.com · password</p>
    </div>
</x-guest-layout>
