<x-guest-layout>
    @section('title', 'Nueva contraseña')

    <h1 class="text-2xl font-semibold tracking-tight text-slate-900" style="font-family: var(--font-heading)">Crea una nueva contraseña</h1>
    <p class="mt-1 text-sm text-slate-500">Elige una contraseña segura para tu cuenta.</p>

    @if ($errors->any())
        <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="label">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username" class="input-base">
        </div>

        <div>
            <label for="password" class="label">Nueva contraseña</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" class="input-base">
        </div>

        <div>
            <label for="password_confirmation" class="label">Confirmar contraseña</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="input-base">
        </div>

        <button class="btn-primary w-full">Restablecer contraseña</button>
    </form>
</x-guest-layout>
