@props(['product'])

@php $low = $product->stock <= 3; @endphp

<a href="{{ route('products.show', $product) }}"
   class="group flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
    <div class="relative flex aspect-[4/3] items-center justify-center overflow-hidden bg-gradient-to-br from-emerald-50 to-stone-100">
        @if ($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition group-hover:scale-105">
        @else
            <span class="text-5xl font-semibold text-emerald-300" aria-hidden="true">{{ mb_strtoupper(mb_substr($product->name, 0, 1)) }}</span>
        @endif

        <span class="absolute left-3 top-3 rounded-full bg-emerald-700 px-2.5 py-1 text-xs font-semibold text-white shadow-sm">
            -{{ $product->discount_percent }}%
        </span>
        <span class="absolute right-3 top-3 rounded-full px-2.5 py-1 text-xs font-medium shadow-sm {{ $low ? 'bg-amber-100 text-amber-800' : 'bg-white/90 text-stone-700' }}">
            Sisa {{ $product->stock }}
        </span>
    </div>

    <div class="flex flex-1 flex-col p-4">
        <p class="text-xs font-medium uppercase tracking-wide text-emerald-700">{{ $product->category->name }}</p>
        <h3 class="mt-1 line-clamp-2 min-h-[3rem] text-base font-semibold text-stone-900 group-hover:text-emerald-800">{{ $product->name }}</h3>
        <p class="mt-0.5 text-sm text-stone-500">{{ $product->merchant->name }}</p>

        <div class="mt-3 flex items-baseline gap-2">
            <span class="text-lg font-semibold text-stone-900">{{ $product->surplus_price_formatted }}</span>
            <span class="text-sm text-stone-400 line-through">{{ $product->normal_price_formatted }}</span>
        </div>

        <div class="mt-auto border-t border-stone-100 pt-3 text-xs text-stone-500">
            Ambil: {{ $product->pickup_deadline_diff }}
        </div>
    </div>
</a>