@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <a href="{{ route('products.index') }}" class="text-sm font-medium text-emerald-700 hover:text-emerald-800">&larr; Kembali ke katalog</a>
        @if (session('success'))
        <div class="mt-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="mt-4 grid gap-8 lg:grid-cols-2">
        <div class="relative flex aspect-[4/3] items-center justify-center overflow-hidden rounded-2xl border border-stone-200 bg-gradient-to-br from-emerald-50 to-stone-100">
            @if ($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
            @else
                <span class="text-7xl font-semibold text-emerald-300" aria-hidden="true">{{ mb_substr($product->name, 0, 1) }}</span>
            @endif

            <span class="absolute left-4 top-4 rounded-full bg-emerald-700 px-3 py-1 text-sm font-semibold text-white shadow-sm">
                -{{ $product->discount_percent }}%
            </span>
        </div>

        <div>
            <p class="text-xs font-medium uppercase tracking-wide text-emerald-700">{{ $product->category->name }}</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight text-stone-900">{{ $product->name }}</h1>
            <p class="mt-1 text-stone-500">Dijual oleh {{ $product->merchant->name }}</p>

            <div class="mt-4 flex items-baseline gap-3">
                <span class="text-3xl font-semibold text-stone-900">{{ $product->surplus_price_formatted }}</span>
                <span class="text-lg text-stone-400 line-through">{{ $product->normal_price_formatted }}</span>
            </div>

            @if ($product->description)
                <p class="mt-4 text-stone-600">{{ $product->description }}</p>
            @endif

            <dl class="mt-6 divide-y divide-stone-200 rounded-2xl border border-stone-200 bg-white text-sm">
                <div class="flex justify-between gap-4 px-4 py-3">
                    <dt class="text-stone-500">Stok tersedia</dt>
                    <dd class="font-medium text-stone-900">{{ $product->stock }}</dd>
                </div>
                <div class="flex justify-between gap-4 px-4 py-3">
                    <dt class="text-stone-500">Batas pengambilan</dt>
                    <dd class="text-right font-medium text-stone-900">
                        {{ $product->pickup_deadline_label }}
                        <span class="block text-xs font-normal text-stone-500">{{ $product->pickup_deadline_diff }}</span>
                    </dd>
                </div>
                <div class="flex justify-between gap-4 px-4 py-3">
                    <dt class="text-stone-500">Lokasi pickup</dt>
                    <dd class="text-right font-medium text-stone-900">{{ $product->merchant->address ?? 'Alamat belum diisi' }}</dd>
                </div>
                <div class="flex justify-between gap-4 px-4 py-3">
                    <dt class="text-stone-500">Kontak merchant</dt>
                    <dd class="font-medium text-stone-900">{{ $product->merchant->phone ?? '-' }}</dd>
                </div>
            </dl>

            <p class="mt-3 text-xs text-stone-500">Bayar langsung saat pengambilan. Tidak ada pembayaran online.</p>

            <div class="mt-6">
                @if (! $product->isAvailable())
                    <div class="rounded-xl bg-stone-100 px-4 py-3 text-sm text-stone-600">
                        @if ($product->stock <= 0)
                            Stok habis.
                        @else
                            Batas pengambilan sudah lewat.
                        @endif
                    </div>
                @else
                    @guest
                        <a href="{{ route('login') }}"
                           class="block w-full rounded-xl bg-emerald-700 px-4 py-3 text-center text-sm font-medium text-white shadow-sm hover:bg-emerald-800">
                            Masuk untuk memesan
                        </a>
                    @endguest

                    @auth
                        @if (auth()->user()->isCustomer())
                            <form method="POST" action="{{ route('orders.store') }}" class="space-y-3">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">

                                <div>
                                    <label for="quantity" class="block text-sm font-medium text-stone-700">Jumlah</label>
                                    <input id="quantity" name="quantity" type="number" min="1" max="{{ $product->stock }}"
                                           value="{{ old('quantity', 1) }}" required
                                           class="mt-1 w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm focus:border-emerald-600 focus:outline-none focus:ring-1 focus:ring-emerald-600">
                                    @error('quantity')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                    @error('product_id')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button type="submit"
                                        class="block w-full rounded-xl bg-emerald-700 px-4 py-3 text-center text-sm font-medium text-white shadow-sm hover:bg-emerald-800">
                                    Pesan sekarang
                                </button>
                                <p class="text-xs text-stone-500">Bayar langsung saat pickup. Jika ingin membatalkan, hubungi merchant.</p>
                            </form>
                        @else
                            <p class="rounded-xl bg-stone-100 px-4 py-3 text-sm text-stone-600">
                                Akun merchant tidak dapat memesan produk.
                            </p>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </div>
@endsection