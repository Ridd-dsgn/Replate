@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
    <h1 class="mb-6 text-3xl font-semibold tracking-tight text-stone-900">Tambah produk</h1>
    <form method="POST" action="{{ route('merchant.products.store') }}" class="max-w-2xl rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
        @csrf
        @include('merchant.products._form')
    </form>
@endsection