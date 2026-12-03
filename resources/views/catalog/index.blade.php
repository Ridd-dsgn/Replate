@extends('layouts.app')

@section('title', 'Katalog')

@section('content')
    <x-hero />

    <div class="mb-6">
        <h2 class="text-2xl font-semibold tracking-tight text-stone-900">Produk surplus tersedia</h2>
        <p class="mt-1 text-sm text-stone-500">Makanan layak konsumsi dengan harga lebih hemat. Ambil langsung di lokasi merchant.</p>
    </div>

    <div class="mb-6 flex flex-wrap gap-2">
        <a href="{{ route('products.index') }}"
           class="rounded-full px-4 py-1.5 text-sm font-medium ring-1 {{ $activeCategory ? 'bg-white text-stone-600 ring-stone-200 hover:bg-stone-100' : 'bg-emerald-700 text-white ring-emerald-700' }}">
            Semua
        </a>
        @foreach ($categories as $category)
            <a href="{{ route('products.index', ['category' => $category->id]) }}"
               class="rounded-full px-4 py-1.5 text-sm font-medium ring-1 {{ $activeCategory === $category->id ? 'bg-emerald-700 text-white ring-emerald-700' : 'bg-white text-stone-600 ring-stone-200 hover:bg-stone-100' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    @if ($products->isEmpty())
        <div class="rounded-2xl border border-dashed border-stone-300 bg-white py-16 text-center">
            <p class="font-medium text-stone-700">Belum ada produk yang tersedia</p>
            <p class="mt-1 text-sm text-stone-500">Coba pilih kategori lain atau kembali lagi nanti.</p>
        </div>
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    @endif
@endsection