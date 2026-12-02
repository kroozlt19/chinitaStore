<x-guest-layout>
    @section('title', 'Crear cuenta')

    <h1 class="text-2xl font-semibold tracking-tight text-slate-900" style="font-family: var(--font-heading)">Crea tu cuenta</h1>
    <p class="mt-1 text-sm text-slate-500">Únete y disfruta de una experiencia de belleza a tu medida.</p>

    @if ($errors->any())
        <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="name" class="label">Nombre completo</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="input-base">
        </div>

        <div>
            <label for="email" class="label">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="input-base">
        </div>

        <div>
            <label for="password" class="label">Contraseña</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" class="input-base">
        </div>

        <div>
            <label for="password_confirmation" class="label">Confirmar contraseña</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="input-base">
        </div>

        <button class="btn-primary w-full">Crear cuenta</button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        ¿Ya tienes cuenta?
        <a href="{{ route('login') }}" class="font-semibold text-rose-600 hover:text-rose-700">Iniciar sesión</a>
    </p>
</x-guest-layout>
