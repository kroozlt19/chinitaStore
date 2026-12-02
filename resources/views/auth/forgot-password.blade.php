<x-guest-layout>
    @section('title', 'Recuperar contraseña')

    <h1 class="text-2xl font-semibold tracking-tight text-slate-900" style="font-family: var(--font-heading)">Recupera tu contraseña</h1>
    <p class="mt-2 text-sm leading-relaxed text-slate-500">
        Ingresa tu correo y te enviaremos un enlace para que puedas crear una nueva contraseña.
    </p>

    <x-auth-session-status class="mt-4 rounded-xl bg-emerald-50 px-4 py-2 text-sm text-emerald-700" :status="session('status')" />

    @if ($errors->any())
        <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="email" class="label">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="input-base">
        </div>

        <button class="btn-primary w-full">Enviar enlace de recuperación</button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        <a href="{{ route('login') }}" class="font-semibold text-rose-600 hover:text-rose-700">Volver a iniciar sesión</a>
    </p>
</x-guest-layout>
