<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#174b3b">
    <meta name="description" content="Replate membantu makanan surplus menemukan pembeli baru dengan harga lebih hemat.">
    <title>@yield('title', 'Katalog') · Replate</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col font-sans antialiased">
@php
    $user = auth()->user();
    $isMerchant = $user && $user->role === 'merchant';
    $isCustomer = $user && $user->role === 'customer';
    $logoUrl = $isMerchant ? route('merchant.dashboard') : route('products.index');
    $navClass = fn (bool $active) => 'nav-link '.($active ? 'nav-link-active' : '');
@endphp

<header class="site-header sticky top-0 z-40 backdrop-blur-xl">
    <div class="mx-auto flex h-[76px] max-w-[1200px] items-center justify-between gap-4 px-4 sm:px-6">
        <a href="{{ $logoUrl }}" class="flex shrink-0 items-center gap-3" aria-label="Replate beranda">
            <span class="brand-mark">R</span>
            <span class="brand-name">replate<span class="text-emerald-600">.</span></span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex">
            @if (!$isMerchant)
                <a href="{{ route('products.index') }}" class="{{ $navClass(request()->routeIs('products.*')) }}">Jelajahi makanan</a>
            @endif
            @if ($isCustomer)
                <a href="{{ route('customer.orders.index') }}" class="{{ $navClass(request()->routeIs('customer.orders.*')) }}">Pesanan saya</a>
            @endif
            @if ($isMerchant)
                <a href="{{ route('merchant.dashboard') }}" class="{{ $navClass(request()->routeIs('merchant.dashboard')) }}">Ringkasan</a>
                <a href="{{ route('merchant.products.index') }}" class="{{ $navClass(request()->routeIs('merchant.products.*')) }}">Produk</a>
                <a href="{{ route('merchant.orders.index') }}" class="{{ $navClass(request()->routeIs('merchant.orders.*')) }}">Pesanan masuk</a>
            @endif
        </nav>

        <div class="hidden items-center gap-3 lg:flex">
            @auth
                <div class="mr-1 text-right">
                    <p class="text-[12px] font-semibold text-stone-800">{{ $user->name }}</p>
                    <p class="text-[10px] font-medium uppercase tracking-[.12em] text-emerald-700">{{ $isMerchant ? 'Merchant' : 'Customer' }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-secondary !px-4 !py-2.5">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="nav-link">Masuk</a>
                <a href="{{ route('register') }}" class="btn-primary !px-5 !py-2.5">Mulai sekarang</a>
            @endauth
        </div>

        <button type="button" id="menu-toggle" aria-label="Buka menu" aria-expanded="false"
            class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-stone-200 bg-white text-stone-700 lg:hidden">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>

    <div id="mobile-menu" class="hidden border-t border-stone-100 bg-white px-4 pb-5 pt-3 lg:hidden">
        <nav class="flex flex-col gap-1">
            @if (!$isMerchant)
                <a href="{{ route('products.index') }}" class="{{ $navClass(request()->routeIs('products.*')) }}">Jelajahi makanan</a>
            @endif
            @if ($isCustomer)
                <a href="{{ route('customer.orders.index') }}" class="{{ $navClass(request()->routeIs('customer.orders.*')) }}">Pesanan saya</a>
            @endif
            @if ($isMerchant)
                <a href="{{ route('merchant.dashboard') }}" class="{{ $navClass(request()->routeIs('merchant.dashboard')) }}">Ringkasan</a>
                <a href="{{ route('merchant.products.index') }}" class="{{ $navClass(request()->routeIs('merchant.products.*')) }}">Produk</a>
                <a href="{{ route('merchant.orders.index') }}" class="{{ $navClass(request()->routeIs('merchant.orders.*')) }}">Pesanan masuk</a>
            @endif
        </nav>
        <div class="mt-4 border-t border-stone-100 pt-4">
            @auth
                <p class="mb-3 text-sm font-semibold text-stone-800">{{ $user->name }} <span class="font-normal text-stone-400">· {{ ucfirst($user->role) }}</span></p>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="btn-secondary w-full">Keluar dari akun</button>
                </form>
            @else
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('login') }}" class="btn-secondary">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary">Daftar</a>
                </div>
            @endauth
        </div>
    </div>
</header>

<main class="page-wrap flex-1">
    @if (session('status'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
    @endif
    @yield('content')
</main>

<x-footer />

<script>
    const menuToggle = document.getElementById('menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    menuToggle?.addEventListener('click', () => {
        mobileMenu?.classList.toggle('hidden');
        menuToggle.setAttribute('aria-expanded', mobileMenu?.classList.contains('hidden') ? 'false' : 'true');
    });
</script>
</body>
</html>
