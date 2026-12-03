@extends('layouts.app')

@section('title', 'Produk Saya')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight text-stone-900">Produk saya</h1>
            <p class="mt-1 text-stone-500">Kelola produk surplus yang kamu jual.</p>
        </div>
        <a href="{{ route('merchant.products.create') }}" class="rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-emerald-800">Tambah produk</a>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    @if ($products->isEmpty())
        <div class="rounded-2xl border border-dashed border-stone-300 bg-white py-16 text-center">
            <p class="font-medium text-stone-700">Belum ada produk</p>
        </div>
    @else
        <div class="space-y-3">
            @foreach ($products as $product)
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm">
                    <div>
                        <p class="text-sm font-semibold text-stone-900">{{ $product->name }}</p>
                        <p class="mt-0.5 text-xs text-stone-500">
                            {{ $product->category?->name ?? '-' }}
                            &middot; Rp {{ number_format($product->surplus_price, 0, ',', '.') }}
                            &middot; Stok {{ $product->stock }}
                            &middot; {{ $product->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                        </p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('merchant.products.edit', $product) }}" class="rounded-lg px-4 py-2 text-sm font-medium text-emerald-700 ring-1 ring-emerald-200 hover:bg-emerald-50">Edit</a>
                        <form method="POST" action="{{ route('merchant.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg px-4 py-2 text-sm font-medium text-red-700 ring-1 ring-red-200 hover:bg-red-50">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">{{ $products->links() }}</div>
    @endif
@endsection