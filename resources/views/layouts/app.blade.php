<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') &middot; {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-stone-50 font-sans text-stone-800 antialiased">
@php
    $user = auth()->user();
    $isMerchant = $user && $user->role === 'merchant';
    $isCustomer = $user && $user->role === 'customer';
    $logoUrl = $isMerchant ? route('merchant.dashboard') : route('home');

    $link = fn (bool $active) => 'rounded-lg px-3 py-2 text-sm font-medium transition '
        .($active ? 'bg-emerald-50 text-emerald-800' : 'text-stone-600 hover:bg-stone-100');
@endphp

<header class="sticky top-0 z-30 border-b border-stone-200 bg-white/90 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6">
        <a href="{{ $logoUrl }}" class="flex items-center gap-2">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-700 text-lg font-bold text-white">R</span>
            <span class="text-lg font-semibold tracking-tight text-emerald-900">Replate</span>
        </a>

        <nav class="hidden items-center gap-1 md:flex">
            <a href="{{ route('products.index') }}" class="{{ $link(request()->routeIs('products.*')) }}">Katalog</a>
            @if ($isCustomer)
                <a href="{{ route('customer.orders.index') }}" class="{{ $link(request()->routeIs('customer.orders.*')) }}">Pesanan Saya</a>
            @endif
            @if ($isMerchant)
                <a href="{{ route('merchant.dashboard') }}" class="{{ $link(request()->routeIs('merchant.dashboard')) }}">Dashboard</a>
                <a href="{{ route('merchant.orders.index') }}" class="{{ $link(request()->routeIs('merchant.orders.*')) }}">Pesanan Masuk</a>
                <a href="{{ route('merchant.products.index') }}" class="{{ $link(request()->routeIs('merchant.products.*')) }}">Produk Saya</a>
            @endif
        </nav>

        <div class="hidden items-center gap-3 md:flex">
            @auth
                <span class="text-sm text-stone-500">{{ $user->name }}</span>
                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 ring-1 ring-emerald-600/20">{{ ucfirst($user->role) }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg px-3 py-2 text-sm font-medium text-stone-600 ring-1 ring-stone-300 hover:bg-stone-50">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-stone-600 hover:bg-stone-100">Masuk</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-emerald-800">Daftar</a>
            @endauth
        </div>

        <button type="button" id="menu-toggle" aria-label="Menu" class="rounded-lg p-2 text-stone-600 ring-1 ring-stone-300 md:hidden">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>

    <div id="mobile-menu" class="hidden border-t border-stone-200 px-4 pb-4 pt-2 md:hidden">
        <div class="flex flex-col gap-1">
            <a href="{{ route('products.index') }}" class="{{ $link(request()->routeIs('products.*')) }}">Katalog</a>
            @if ($isCustomer)
                <a href="{{ route('customer.orders.index') }}" class="{{ $link(request()->routeIs('customer.orders.*')) }}">Pesanan Saya</a>
            @endif
            @if ($isMerchant)
                <a href="{{ route('merchant.dashboard') }}" class="{{ $link(request()->routeIs('merchant.dashboard')) }}">Dashboard</a>
                <a href="{{ route('merchant.orders.index') }}" class="{{ $link(request()->routeIs('merchant.orders.*')) }}">Pesanan Masuk</a>
                <a href="{{ route('merchant.products.index') }}" class="{{ $link(request()->routeIs('merchant.products.*')) }}">Produk Saya</a>
            @endif
        </div>
        <div class="mt-3 border-t border-stone-100 pt-3">
            @auth
                <p class="px-3 text-sm font-medium text-stone-900">{{ $user->name }}
                    <span class="text-xs font-normal text-stone-500">&middot; {{ ucfirst($user->role) }}</span>
                </p>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-red-700 hover:bg-red-50">Keluar</button>
                </form>
            @else
                <div class="flex gap-2">
                    <a href="{{ route('login') }}" class="flex-1 rounded-lg px-3 py-2 text-center text-sm font-medium text-stone-600 ring-1 ring-stone-300">Masuk</a>
                    <a href="{{ route('register') }}" class="flex-1 rounded-lg bg-emerald-700 px-3 py-2 text-center text-sm font-medium text-white">Daftar</a>
                </div>
            @endauth
        </div>
    </div>
</header>

<main class="mx-auto w-full max-w-6xl flex-1 px-4 py-10 sm:px-6">
    @if (session('status'))
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
    @endif

    @yield('content')
</main>

<x-footer />

<script>
    document.getElementById('menu-toggle')?.addEventListener('click', function () {
        document.getElementById('mobile-menu')?.classList.toggle('hidden');
    });
</script>
</body>
</html>