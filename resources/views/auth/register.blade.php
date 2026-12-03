@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
    <div class="mx-auto w-full max-w-md">
        <div class="rounded-2xl border border-stone-200 bg-white p-8 shadow-sm">
            <h1 class="text-2xl font-semibold tracking-tight text-stone-900">Buat akun customer</h1>
            <p class="mt-1 text-sm text-stone-500">Daftar untuk memesan makanan surplus dari merchant terdekat.</p>

            <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-stone-700">Nama</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                        class="mt-1 block w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-stone-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                        class="mt-1 block w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-stone-700">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                        class="mt-1 block w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                    <p class="mt-1 text-xs text-stone-500">Minimal 8 karakter.</p>
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-stone-700">Konfirmasi password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                        class="mt-1 block w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                </div>

                <button type="submit"
                    class="w-full rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600/40">
                    Daftar
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-stone-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-medium text-emerald-700 hover:text-emerald-800">Masuk</a>
            </p>
        </div>
    </div>
@endsection
