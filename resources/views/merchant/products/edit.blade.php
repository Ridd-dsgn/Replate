@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <h1 class="mb-6 text-3xl font-semibold tracking-tight text-stone-900">Edit produk</h1>
    <form method="POST" action="{{ route('merchant.products.update', $product) }}" class="max-w-2xl rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('merchant.products._form')
    </form>
@endsection