<x-guest-layout>
    @section('title', 'Verificar correo')

    <h1 class="text-2xl font-semibold tracking-tight text-slate-900" style="font-family: var(--font-heading)">Verifica tu correo</h1>
    <p class="mt-2 text-sm leading-relaxed text-slate-500">
        ¡Gracias por registrarte! Antes de empezar, verifica tu correo electrónico haciendo clic en el enlace que te enviamos.
        Si no lo recibiste, con gusto te enviaremos otro.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-4 rounded-xl bg-emerald-50 px-4 py-2 text-sm text-emerald-700">
            Se envió un nuevo enlace de verificación al correo que registraste.
        </div>
    @endif

    <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button class="btn-primary !py-2.5 text-xs">Reenviar correo de verificación</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm font-medium text-slate-500 hover:text-slate-900">Cerrar sesión</button>
        </form>
    </div>
</x-guest-layout>
