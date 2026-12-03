@extends('layouts.app')

@section('title', 'Pesanan #'.$order->id)

@section('content')
    @php
        $item = $order->items->first();
        $product = $item?->product;
        $merchant = $product?->merchant;
    @endphp

    <a href="{{ route('customer.orders.index') }}" class="text-sm font-medium text-emerald-700 hover:text-emerald-800">&larr; Semua pesanan</a>

    @if (session('success'))
        <div class="mt-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-3xl font-semibold tracking-tight text-stone-900">Pesanan #{{ $order->id }}</h1>
        <x-order-status :status="$order->status" />
    </div>
    <p class="mt-1 text-sm text-stone-500">Dibuat {{ $order->created_at->translatedFormat('d M Y, H:i') }}</p>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <dl class="divide-y divide-stone-200 rounded-2xl border border-stone-200 bg-white text-sm">
            <div class="flex justify-between gap-4 px-4 py-3">
                <dt class="text-stone-500">Produk</dt>
                <dd class="text-right font-medium text-stone-900">{{ $product?->name ?? '-' }}</dd>
            </div>
            <div class="flex justify-between gap-4 px-4 py-3">
                <dt class="text-stone-500">Jumlah</dt>
                <dd class="font-medium text-stone-900">{{ $item?->quantity }}</dd>
            </div>
            <div class="flex justify-between gap-4 px-4 py-3">
                <dt class="text-stone-500">Harga satuan</dt>
                <dd class="font-medium text-stone-900">Rp {{ number_format($item?->price ?? 0, 0, ',', '.') }}</dd>
            </div>
            <div class="flex justify-between gap-4 px-4 py-3">
                <dt class="font-medium text-stone-700">Total</dt>
                <dd class="text-base font-semibold text-stone-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</dd>
            </div>
        </dl>

        <div class="space-y-4">
            <dl class="divide-y divide-stone-200 rounded-2xl border border-stone-200 bg-white text-sm">
                <div class="flex justify-between gap-4 px-4 py-3">
                    <dt class="text-stone-500">Merchant</dt>
                    <dd class="text-right font-medium text-stone-900">{{ $merchant?->name ?? '-' }}</dd>
                </div>
                <div class="flex justify-between gap-4 px-4 py-3">
                    <dt class="text-stone-500">Lokasi pickup</dt>
                    <dd class="text-right font-medium text-stone-900">{{ $merchant?->address ?? 'Alamat belum diisi' }}</dd>
                </div>
                <div class="flex justify-between gap-4 px-4 py-3">
                    <dt class="text-stone-500">Kontak</dt>
                    <dd class="font-medium text-stone-900">{{ $merchant?->phone ?? '-' }}</dd>
                </div>
                @if ($product)
                    <div class="flex justify-between gap-4 px-4 py-3">
                        <dt class="text-stone-500">Batas pengambilan</dt>
                        <dd class="text-right font-medium text-stone-900">{{ $product->pickup_deadline_label }}</dd>
                    </div>
                @endif
            </dl>

            @if (in_array($order->status, ['pending', 'confirmed']))
                <div class="rounded-2xl bg-emerald-50 p-4 text-sm text-emerald-900">
                    <p class="font-medium">Instruksi pickup</p>
                    <p class="mt-1">Datang ke lokasi merchant sebelum batas pengambilan, ambil produk, lalu bayar langsung di tempat. Jika ingin membatalkan pesanan, hubungi merchant.</p>
                </div>
            @elseif ($order->status === 'cancelled')
                <div class="rounded-2xl bg-stone-100 p-4 text-sm text-stone-600">Pesanan ini dibatalkan.</div>
            @else
                <div class="rounded-2xl bg-emerald-50 p-4 text-sm text-emerald-900">Pesanan selesai. Terima kasih telah menyelamatkan makanan.</div>
            @endif
        </div>
    </div>
@endsection