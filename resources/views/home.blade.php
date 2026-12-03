@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <div class="py-16 text-center">
        <h1 class="text-3xl font-semibold tracking-tight text-stone-900">Replate</h1>
        <p class="mt-2 text-stone-500">Selamatkan makanan layak konsumsi dengan harga lebih hemat.</p>
        <a href="{{ route('products.index') }}"
           class="mt-6 inline-block rounded-xl bg-emerald-700 px-6 py-3 text-sm font-medium text-white shadow-sm hover:bg-emerald-800">
            Lihat katalog
        </a>
    </div>
@endsection