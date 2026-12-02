<x-guest-layout>
    @section('title', 'Confirmar contraseña')

    <h1 class="text-2xl font-semibold tracking-tight text-slate-900" style="font-family: var(--font-heading)">Confirma tu contraseña</h1>
    <p class="mt-2 text-sm leading-relaxed text-slate-500">
        Esta es un área segura. Por favor confirma tu contraseña antes de continuar.
    </p>

    @if ($errors->any())
        <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="password" class="label">Contraseña</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" class="input-base">
        </div>

        <button class="btn-primary w-full">Confirmar</button>
    </form>
</x-guest-layout>
