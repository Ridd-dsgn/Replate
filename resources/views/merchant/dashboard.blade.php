@extends('layouts.app')

@section('title', 'Dashboard Merchant')

@section('content')
    <h1 class="text-2xl font-semibold tracking-tight text-stone-900">Dashboard Merchant</h1>
    <p class="mt-1 text-stone-500">
        Halo, {{ auth()->user()->name }}. Fitur produk dan pesanan menyusul.
    </p>
@endsection