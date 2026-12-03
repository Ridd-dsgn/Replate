@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <div class="mx-auto w-full max-w-md">
        <div class="rounded-2xl border border-stone-200 bg-white p-8 shadow-sm">
            <h1 class="text-2xl font-semibold tracking-tight text-stone-900">Masuk ke Replate</h1>
            <p class="mt-1 text-sm text-stone-500">Selamatkan makanan layak konsumsi dengan harga lebih hemat.</p>

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-stone-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                        class="mt-1 block w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-stone-700">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                        class="mt-1 block w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-sm text-stone-600">
                    <input type="checkbox" name="remember" value="1" class="rounded border-stone-300 text-emerald-700 focus:ring-emerald-600">
                    Ingat saya
                </label>

                <button type="submit"
                    class="w-full rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600/40">
                    Masuk
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-stone-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-medium text-emerald-700 hover:text-emerald-800">Daftar sebagai customer</a>
            </p>
        </div>
    </div>
@endsection