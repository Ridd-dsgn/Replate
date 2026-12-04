@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <div class="mb-7">
        <a href="{{ route('merchant.products.index') }}" class="text-sm font-semibold text-emerald-800 hover:text-emerald-600">← Kembali ke produk</a>
        <p class="section-kicker mt-6">Inventory management</p>
        <h1 class="page-title mt-2">Edit produk</h1>
        <p class="page-subtitle">Perbarui informasi, harga, stok, dan status produk.</p>
    </div>
    <form method="POST" action="{{ route('merchant.products.update', $product) }}" class="panel max-w-3xl p-5 sm:p-8">
        @csrf
        @method('PUT')
        @include('merchant.products._form')
    </form>
@endsection