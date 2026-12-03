@extends('layouts.app')

@section('title', 'Dashboard Merchant')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-semibold tracking-tight text-stone-900">Dashboard</h1>
        <p class="mt-1 text-stone-500">Ringkasan produk dan pesanan kamu.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-stone-500">Produk aktif</p>
            <p class="mt-2 text-3xl font-semibold text-stone-900">{{ $activeProducts }}</p>
        </div>
        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-stone-500">Pesanan menunggu</p>
            <p class="mt-2 text-3xl font-semibold text-amber-700">{{ $pendingOrders }}</p>
        </div>
        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-stone-500">Pesanan selesai</p>
            <p class="mt-2 text-3xl font-semibold text-emerald-700">{{ $completedOrders }}</p>
        </div>
    </div>

    <div class="mt-8">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-stone-900">Pesanan terbaru</h2>
            <a href="{{ route('merchant.orders.index') }}" class="text-sm font-medium text-emerald-700 hover:text-emerald-800">Lihat semua</a>
        </div>

        @if ($recentOrders->isEmpty())
            <div class="rounded-2xl border border-dashed border-stone-300 bg-white py-10 text-center text-sm text-stone-500">Belum ada pesanan masuk</div>
        @else
            <div class="space-y-3">
                @foreach ($recentOrders as $order)
                    @php $item = $order->items->first(); @endphp
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm">
                        <div>
                            <p class="text-sm font-semibold text-stone-900">#{{ $order->id }} &middot; {{ $item?->product?->name ?? 'Produk' }} &times; {{ $item?->quantity }}</p>
                            <p class="mt-0.5 text-xs text-stone-500">{{ $order->customer?->name ?? '-' }} &middot; {{ $order->created_at->translatedFormat('d M Y, H:i') }}</p>
                        </div>
                        <x-order-status :status="(string) $order->getRawOriginal('status')" />
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection