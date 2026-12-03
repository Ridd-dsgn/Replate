@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-semibold tracking-tight text-stone-900">Pesanan saya</h1>
        <p class="mt-1 text-stone-500">Ambil dan bayar langsung di lokasi merchant.</p>
    </div>

    @if ($orders->isEmpty())
        <div class="rounded-2xl border border-dashed border-stone-300 bg-white py-16 text-center">
            <p class="font-medium text-stone-700">Belum ada pesanan</p>
            <a href="{{ route('products.index') }}" class="mt-2 inline-block text-sm font-medium text-emerald-700 hover:text-emerald-800">Lihat katalog</a>
        </div>
    @else
        <div class="space-y-3">
            @foreach ($orders as $order)
                @php $item = $order->items->first(); @endphp
                <a href="{{ route('customer.orders.show', $order) }}"
                   class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm transition hover:shadow-md">
                    <div>
                        <p class="text-sm font-semibold text-stone-900">
                            #{{ $order->id }} &middot; {{ $item?->product?->name ?? 'Produk' }}
                        </p>
                        <p class="mt-0.5 text-xs text-stone-500">
                            {{ $item?->quantity }} item &middot; {{ $order->created_at->translatedFormat('d M Y, H:i') }}
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-semibold text-stone-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        <x-order-status :status="$order->status" />
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $orders->links() }}
        </div>
    @endif
@endsection