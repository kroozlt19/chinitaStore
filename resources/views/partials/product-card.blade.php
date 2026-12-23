@props(['product'])

<div class="group card flex flex-col overflow-hidden transition duration-300 hover:-translate-y-1 hover:shadow-xl">
    <a href="{{ route('products.show', $product) }}" class="relative block aspect-[4/5] overflow-hidden bg-slate-100">
        @if ($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
        @else
            <div class="grid h-full place-items-center bg-gradient-to-br from-[var(--brand-soft)] to-[color-mix(in_srgb,var(--brand)_45%,white)] text-4xl font-semibold text-white">
                {{ mb_substr($product->name, 0, 1) }}
            </div>
        @endif

        @if ($product->has_discount)
            <span class="badge absolute left-3 top-3 bg-brand text-white">-{{ $product->discount_percentage }}%</span>
        @endif

        @if (! $product->in_stock)
            <div class="absolute inset-0 grid place-items-center bg-white/70 backdrop-blur-sm">
                <span class="badge bg-slate-900 text-white">Agotado</span>
            </div>
        @endif
    </a>

    <div class="flex flex-1 flex-col gap-1 p-4">
        <p class="text-[10px] uppercase tracking-[0.2em] text-slate-400">{{ $product->category?->name ?? 'Belleza' }}</p>
        <a href="{{ route('products.show', $product) }}" class="line-clamp-2 text-sm font-medium text-slate-900 transition hover:text-brand">
            {{ $product->name }}
        </a>
        <div class="flex items-baseline gap-2 pt-1">
            <span class="text-lg font-semibold" style="color: var(--brand)">{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($product->effective_price, 2) }}</span>
            @if ($product->has_discount)
                <span class="text-xs text-slate-400 line-through">{{ $siteSettings['currency'] ?? 'S/' }} {{ number_format($product->price, 2) }}</span>
            @endif
        </div>
    </div>

    <div class="px-4 pb-4">
        @if ($product->in_stock)
            <form method="POST" action="{{ route('cart.add', $product) }}">
                @csrf
                <button class="btn-outline w-full !py-2.5 text-xs">Agregar al carrito</button>
            </form>
        @else
            <button class="btn-outline w-full !py-2.5 text-xs" disabled>Sin stock</button>
        @endif
    </div>
</div>
