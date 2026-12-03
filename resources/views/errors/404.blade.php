@extends('layouts.app')

@section('title', 'Halaman tidak ditemukan')

@section('content')
    <div class="py-16 text-center">
        <p class="text-5xl font-semibold text-emerald-700">404</p>
        <h1 class="mt-3 text-2xl font-semibold text-stone-900">Halaman tidak ditemukan</h1>
        <p class="mt-2 text-stone-500">Alamat yang kamu buka tidak ada atau sudah dipindahkan.</p>
        <a href="{{ route('home') }}" class="mt-6 inline-block rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-emerald-800">Kembali ke beranda</a>
    </div>
@endsection