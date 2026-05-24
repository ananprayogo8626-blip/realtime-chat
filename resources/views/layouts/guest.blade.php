<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Realtime Chat') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/guest.js'])
    </head>
    @php
        $isRegister = request()->routeIs('register');
    @endphp
    <body class="font-sans text-gray-900 antialiased min-h-screen bg-[#800000]">
        <div class="min-h-screen flex flex-col sm:justify-center items-center py-8 px-4">
            <div class="mb-6 text-center max-w-md">
                <h1 class="text-2xl font-bold text-white">
                    {{ $isRegister ? 'Daftar Akun' : config('app.name', 'Realtime Chat') }}
                </h1>
                <p class="mt-2 text-sm text-red-100">
                    {{ $isRegister ? 'Buat akun baru untuk mulai chat' : 'Masuk ke akun Anda' }}
                </p>
            </div>

            <div class="w-full sm:max-w-md px-6 py-6 bg-white shadow-lg rounded-xl border border-[#5c2020]/20">
                {{ $slot }}

                <p class="mt-6 text-center text-sm text-gray-600">
                    @if ($isRegister)
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="font-semibold text-[#800000] hover:text-[#722f37] underline">Masuk di sini</a>
                    @else
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-semibold text-[#800000] hover:text-[#722f37] underline">Daftar di sini</a>
                    @endif
                </p>
            </div>
        </div>
    </body>
</html>
