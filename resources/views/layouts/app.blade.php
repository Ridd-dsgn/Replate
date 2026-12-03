<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-50 font-sans text-stone-800 antialiased">
    <header class="border-b border-stone-200 bg-white">
        <nav class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
            <a href="{{ auth()->check() && auth()->user()->role === 'merchant' ? route('merchant.dashboard') : route('home') }}" ...>
                <span class="inline-block h-2.5 w-2.5 rounded-full bg-emerald-600"></span>
                Replate
            </a>

            <div class="flex items-center gap-3 text-sm">
                <a href="{{ route('products.index') }}" class="rounded-lg px-3 py-2 font-medium text-stone-600 hover:bg-stone-100">Katalog</a>
                @auth
                    @if (auth()->user()->isCustomer())
                        <a href="{{ route('customer.orders.index') }}" class="rounded-lg px-3 py-2 font-medium text-stone-600 hover:bg-stone-100">Pesanan Saya</a>
                    @endif
                @endauth
                 @auth
                    @if (auth()->user()->role === 'merchant')
                        <a href="{{ route('merchant.dashboard') }}" class="rounded-lg px-3 py-2 font-medium text-stone-600 hover:bg-stone-100">Dashboard</a>
                        <a href="{{ route('merchant.orders.index') }}" class="rounded-lg px-3 py-2 font-medium text-stone-600 hover:bg-stone-100">Pesanan Masuk</a>
                        <a href="{{ route('merchant.products.index') }}" class="rounded-lg px-3 py-2 font-medium text-stone-600 hover:bg-stone-100">Produk Saya</a>
                    @endif
                @endauth
                @auth
                    <span class="hidden text-stone-500 sm:inline">{{ auth()->user()->name }}</span>
                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 ring-1 ring-emerald-600/20">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg px-3 py-2 font-medium text-stone-600 hover:bg-stone-100">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 font-medium text-stone-600 hover:bg-stone-100">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-emerald-700 px-4 py-2 font-medium text-white shadow-sm hover:bg-emerald-800">Daftar</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        @if (session('status'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>