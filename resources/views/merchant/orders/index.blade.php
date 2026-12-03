@extends('layouts.app')

@section('title', 'Pesanan Masuk')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-semibold tracking-tight text-stone-900">Pesanan masuk</h1>
        <p class="mt-1 text-stone-500">Konfirmasi pesanan, lalu tandai selesai setelah customer mengambil dan membayar di tempat.</p>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if ($errors->has('status'))
        <div class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first('status') }}</div>
    @endif

    @if ($orders->isEmpty())
        <div class="rounded-2xl border border-dashed border-stone-300 bg-white py-16 text-center">
            <p class="font-medium text-stone-700">Belum ada pesanan masuk</p>
        </div>
    @else
        <div class="space-y-3">
            @foreach ($orders as $order)
                @php
                    $item = $order->items->first();
                    $product = $item?->product;
                    $status = (string) $order->getRawOriginal('status');
                @endphp
                <div class="rounded-2xl border border-stone-200 bg-white p-4 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-stone-900">
                                #{{ $order->id }} &middot; {{ $product?->name ?? 'Produk' }} &times; {{ $item?->quantity }}
                            </p>
                            <p class="mt-0.5 text-xs text-stone-500">
                                Customer: {{ $order->customer?->name ?? '-' }}
                                &middot; {{ $order->created_at->translatedFormat('d M Y, H:i') }}
                            </p>
                            @if ($product)
                                <p class="mt-0.5 text-xs text-stone-500">Batas pengambilan: {{ $product->pickup_deadline_label }}</p>
                            @endif
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-semibold text-stone-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                            <x-order-status :status="$status" />
                        </div>
                    </div>

                    @if (in_array($status, ['pending', 'confirmed']))
                        <div class="mt-4 flex flex-wrap gap-2 border-t border-stone-100 pt-4">
                            <form method="POST" action="{{ route('merchant.orders.status', $order) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ $status === 'pending' ? 'confirmed' : 'completed' }}">
                                <button type="submit" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800">
                                    {{ $status === 'pending' ? 'Konfirmasi' : 'Tandai selesai' }}
                                </button>
                            </form>

                            <form method="POST" action="{{ route('merchant.orders.status', $order) }}"
                                  onsubmit="return confirm('Batalkan pesanan ini? Stok akan dikembalikan.');">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="cancelled">
                                <button type="submit" class="rounded-lg px-4 py-2 text-sm font-medium text-red-700 ring-1 ring-red-200 hover:bg-red-50">Batalkan</button>
                            </form>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $orders->links() }}
        </div>
    @endif
@endsection