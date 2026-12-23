@extends('layouts.store')

@section('title', 'Checkout Â· '.$siteSettings['site_name'])

@section('content')
    <div class="container-store py-10">
        <nav class="text-xs text-slate-400">
            <a href="{{ route('home') }}" class="hover:text-slate-700">Inicio</a>
            <span class="mx-2">/</span>
            <a href="{{ route('cart.index') }}" class="hover:text-slate-700">Carrito</a>
            <span class="mx-2">/</span>
            <span class="text-slate-600">Checkout</span>
        </nav>

        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">Finaliza tu compra</h1>
        <p class="mt-1 text-sm text-slate-500">Completa tus datos y confirma el pedido. El pago es simulado.</p>

        @if ($errors->any())
            <div class="mt-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('checkout.store') }}" class="mt-8 grid gap-8 lg:grid-cols-[1fr_380px]" x-data>
            @csrf

            <div class="space-y-6">
                @if ($user->addresses->isNotEmpty())
                    <div class="card p-5">
                        <p class="text-sm font-semibold text-slate-900">Usar una direcciÃ³n guardada</p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach ($user->addresses as $address)
                                <button type="button"
                                        @click="
                                            document.getElementById('customer_name').value = @js($address->recipient);
                                            document.getElementById('customer_phone').value = @js($address->phone);
                                            document.getElementById('shipping_address').value = @js($address->address);
                                            document.getElementById('shipping_city').value = @js($address->city);
                                            document.getElementById('shipping_reference').value = @js($address->reference ?? '');
                                        "
                                        class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-left text-xs text-slate-600 transition hover:border-[var(--brand)] hover:bg-brand-soft">
                                    <span class="block font-semibold text-slate-800">{{ $address->label }}</span>
                                    {{ $address->address }}, {{ $address->city }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="card p-6">
                    <h2 class="text-lg font-semibold text-slate-900">Datos de contacto</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="customer_name" class="label">Nombre completo</label>
                            <input id="customer_name" name="customer_name" type="text" required
                                   value="{{ old('customer_name', $defaultAddress?->recipient ?? $user->name) }}" class="input-base">
                        </div>
                        <div>
                            <label for="customer_email" class="label">Correo electrÃ³nico</label>
                            <input id="customer_email" name="customer_email" type="email" required
                                   value="{{ old('customer_email', $user->email) }}" class="input-base">
                        </div>
                        <div>
                            <label for="customer_phone" class="label">TelÃ©fono</label>
                            <input id="customer_phone" name="customer_phone" type="text" required
                                   value="{{ old('customer_phone', $defaultAddress?->phone ?? $user->phone) }}" class="input-base">
                        </div>
                    </div>
                </div>

                <div class="card p-6">
                    <h2 class="text-lg font-semibold text-slate-900">DirecciÃ³n de envÃ­o</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="shipping_address" class="label">DirecciÃ³n</label>
                            <input id="shipping_address" name="shipping_address" type="text" required
                                   value="{{ old('shipping_address', $defaultAddress?->address) }}" class="input-base" placeholder="Av. / Calle, nÃºmero, dpto.">
                        </div>
                        <div>
                            <label for="shipping_city" class="label">Ciudad / Distrito</label>
                            <input id="shipping_city" name="shipping_city" type="text" required
                                   value="{{ old('shipping_city', $defaultAddress?->city) }}" class="input-base">
                        </div>
                        <div>
                            <label for="shipping_reference" class="label">Referencia (opcional)</label>
                            <input id="shipping_reference" name="shipping_reference" type="text"
                                   value="{{ old('shipping_reference', $defaultAddress?->reference) }}" class="input-base" placeholder="Frente al parque...">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="notes" class="label">Notas del pedido (opcional)</label>
                            <textarea id="notes" name="notes" rows="3" class="input-base">{{ old('notes') }}</textarea>
                        </div>
                        <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600 sm:col-span-2">
                            <input type="checkbox" name="save_address" value="1" @checked(old('save_address')) class="rounded border-slate-300 text-brand focus:ring-[var(--brand)]">
                            Guardar esta direcciÃ³n en mi cuenta
                        </label>
                    </div>
                </div>

                <div class="card p-6">
                    <h2 class="text-lg font-semibold text-slate-900">MÃ©todo de pago</h2>
                    <div class="mt-4 flex items-start gap-3 rounded-2xl border-2 border-[color-mix(in_srgb,var(--brand)_25%,white)] bg-[color-mix(in_srgb,var(--brand-soft)_60%,transparent)] p-4">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white text-lg shadow-sm">ðŸ’³</span>
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Pago simulado (demo)</p>
                            <p class="mt-1 text-xs leading-relaxed text-slate-500">
                                Este entorno no procesa cobros reales. Al confirmar el pedido podrÃ¡s marcarlo como pagado de forma simulada.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <aside class="h-fit lg:sticky lg:top-28">
                <div class="card p-6">
                    <h2 class="text-lg font-semibold text-slate-900">Tu pedido</h2>

                    <div class="mt-4 max-h-72 space-y-3 overflow-auto pr-1">
                        @foreach ($cart->items as $item)
                            <div class="flex items-center gap-3">
                                <div class="h-14 w-12 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                                    @if ($item->product->image_url)
                                        <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="grid h-full place-items-center bg-gradient-to-br from-[var(--brand-soft)] to-[color-mix(in_srgb,var(--brand)_45%,white)] text-lg text-white">{{ mb_substr($item->product->name, 0, 1) }}</div>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="line-clamp-1 text-xs font-medium text-slate-800">{{ $item->product->name }}</p>
                                    <p class="text-[11px] text-slate-400">x{{ $item->quantity }}</p>
                                </div>
                                <p class="text-xs font-semibold text-slate-700">{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($item->line_total, 2) }}</p>
                            </div>
                        @endforeach
                    </div>

                    <dl class="mt-5 space-y-2 border-t border-slate-100 pt-4 text-sm">
                        <div class="flex justify-between text-slate-600">
                            <dt>Subtotal</dt>
                            <dd>{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($cart->subtotal, 2) }}</dd>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <dt>EnvÃ­o</dt>
                            <dd>{{ $shippingCost == 0 ? 'Gratis' : 'S/ '.number_format($shippingCost, 2) }}</dd>
                        </div>
                        <div class="flex justify-between border-t border-slate-100 pt-3 text-base font-semibold text-slate-900">
                            <dt>Total</dt>
                            <dd>{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($cart->subtotal + $shippingCost, 2) }}</dd>
                        </div>
                    </dl>

                    <button type="submit" class="btn-primary mt-6 w-full">Confirmar pedido</button>
                    <p class="mt-3 text-center text-[11px] leading-relaxed text-slate-400">
                        Al confirmar aceptas nuestras polÃ­ticas de compra. No se realizarÃ¡ ningÃºn cobro real.
                    </p>
                </div>
            </aside>
        </form>
    </div>
@endsection
