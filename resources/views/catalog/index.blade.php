@extends('layouts.app')

@section('title', 'Temukan makanan surplus')

@section('content')
    <x-hero />

    <section id="daftar-produk" class="scroll-mt-28">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="section-kicker">CURATED FOR YOU</p>
                <h2 class="section-title">Good food, great finds.</h2>
                <p class="mt-1 text-sm text-stone-500">Pilihan makanan surplus berkualitas dengan harga spesial.</p>
            </div>
            <p class="text-xs font-medium text-stone-400">{{ $products->total() }} produk tersedia</p>
        </div>

        <div class="mb-7 flex gap-2 overflow-x-auto pb-2">
            <a href="{{ route('products.index') }}" class="shrink-0 rounded-full px-4 py-2.5 text-xs font-bold transition {{ $activeCategory ? 'border border-stone-200 bg-white text-stone-600 hover:border-emerald-300' : 'bg-[#174b3b] text-white shadow-sm' }}">Semua produk</a>
            @foreach ($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->id]) }}"
                   class="shrink-0 rounded-full px-4 py-2.5 text-xs font-bold transition {{ $activeCategory === $category->id ? 'bg-[#174b3b] text-white shadow-sm' : 'border border-stone-200 bg-white text-stone-600 hover:border-emerald-300 hover:text-emerald-800' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        @if ($products->isEmpty())
            <div class="empty-state">
                <p class="text-lg font-bold text-stone-800">Belum ada produk yang tersedia</p>
                <p class="mt-2 text-sm text-stone-500">Coba kategori lain atau kunjungi kembali beberapa saat lagi.</p>
                @if ($activeCategory)
                    <a href="{{ route('products.index') }}" class="btn-secondary mt-5">Lihat semua produk</a>
                @endif
            </div>
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
            <div class="mt-9">{{ $products->links() }}</div>
        @endif
    </section>
@endsection
