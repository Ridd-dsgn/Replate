@extends('layouts.app')
@section('title', 'Produk Saya')
@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div><p class="section-kicker">Inventory management</p><h1 class="page-title mt-2">Produk saya</h1><p class="page-subtitle">Atur katalog makanan surplus dan pantau ketersediaan stok.</p></div>
        <a href="{{ route('merchant.products.create') }}" class="btn-primary">+ Tambah produk</a>
    </div>
    @if (session('success'))<div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>@endif
    @if ($products->isEmpty())
        <div class="empty-state"><p class="font-bold text-stone-800">Belum ada produk</p><p class="mt-2 text-sm text-stone-500">Tambahkan produk surplus pertamamu agar dapat ditemukan customer.</p><a href="{{ route('merchant.products.create') }}" class="btn-primary mt-5">Tambah produk pertama</a></div>
    @else
        <div class="space-y-3">
            @foreach ($products as $product)
                <div class="panel flex flex-wrap items-center justify-between gap-4 p-4 sm:p-5">
                    <div class="flex min-w-0 items-center gap-4">
                        <div class="grid h-14 w-14 shrink-0 place-items-center overflow-hidden rounded-xl bg-emerald-50 text-xl font-bold text-emerald-700">
                            @if ($product->image)<img src="{{ asset('storage/'.$product->image) }}" alt="" class="h-full w-full object-cover">@else{{ mb_strtoupper(mb_substr($product->name, 0, 1)) }}@endif
                        </div>
                        <div class="min-w-0"><p class="truncate font-bold text-stone-800">{{ $product->name }}</p><p class="mt-1 text-xs text-stone-500">{{ $product->category?->name ?? '-' }} · Stok {{ $product->stock }}</p><p class="mt-1 text-sm font-bold text-emerald-800">Rp {{ number_format($product->surplus_price, 0, ',', '.') }}</p></div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full px-3 py-1 text-[11px] font-bold {{ $product->status === 'active' ? 'bg-emerald-50 text-emerald-800' : 'bg-stone-100 text-stone-600' }}">{{ $product->status === 'active' ? 'Aktif' : 'Nonaktif' }}</span>
                        <a href="{{ route('merchant.products.edit', $product) }}" class="btn-secondary !px-3 !py-2">Edit</a>
                        <form method="POST" action="{{ route('merchant.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?');">@csrf @method('DELETE')<button type="submit" class="rounded-xl border border-red-100 px-3 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-50">Hapus</button></form>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-8">{{ $products->links() }}</div>
    @endif
@endsection
