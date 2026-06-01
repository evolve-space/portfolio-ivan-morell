<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@props(['imageStyle' => "background-image: url('" . asset('images/agua.jpeg') . "');"])

<body class="font-sans antialiased text-gray-900">
    <div class="min-h-screen grid grid-cols-1 md:grid-cols-2">
        <!-- Columna izquierda con imagen de fondo -->
        <div class="hidden md:flex relative flex-col justify-end items-center bg-cover bg-center bg-no-repeat px-10 pb-10"
            style="{{ $imageStyle }}">
            <!-- Difuminado y contenido igual que antes -->
            <div class="absolute right-0 top-0 h-full w-24 bg-gradient-to-r from-transparent to-[#FAF3E0] z-0"></div>

        </div>

        <!-- Columna derecha -->
        <div class="relative flex flex-col items-center bg-gradient-to-b from-[#FAF3E0] via-[#FCD9A0] to-[#FFFBEA] p-6 overflow-hidden  pt-16 md:pt-16 justify-center">
            <div class="absolute top-4 left-4 right-4 flex justify-between gap-2 z-10 sm:top-6 sm:right-6 sm:left-auto sm:justify-end">
                @if (Route::has('login'))
                @auth
                <a href="{{ url('/dashboard') }}" class="inline-block px-5 py-1.5 text-[#1b1b18] border-[#000000] border bg-[#E0E0E0] hover:bg-[#000000] hover:text-[#FFFFFF] hover:border-[#000000] rounded-sm text-sm leading-normal">Página Principal</a>
                @else
                <a href="{{ route('login') }}" class="inline-block px-5 py-1.5 text-[#1b1b18] border-[#000000] border bg-[#E0E0E0] hover:bg-[#000000] hover:text-[#FFFFFF] hover:border-[#000000] rounded-sm text-sm leading-normal">Inicio de Sesión</a>

                @if (Route::has('register'))
                <a href="{{ route('register') }}" class="inline-block px-5 py-1.5 text-[#1b1b18] border-[#000000] border bg-[#E0E0E0] hover:bg-[#000000] hover:text-[#FFFFFF] hover:border-[#000000] rounded-sm text-sm leading-normal">Registro</a>
                @endif
                @endauth
                @endif
            </div>
            <div class="absolute left-0 top-0 h-full w-40 bg-gradient-to-l from-transparent to-[#FAF3E0] backdrop-blur-md z-0 pointer-events-none"></div>
            <div class="relative z-10 w-full max-w-md flex flex-col items-center">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>

</html>