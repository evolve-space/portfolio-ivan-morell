<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Pet Hotel') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.ico') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Tom Select -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
    <!-- Alpine Siempre Después -->
    <script src="//unpkg.com/alpinejs" defer></script>
    {!! NoCaptcha::renderJs() !!}


</head>

<body class="font-sans antialiased bg-gradient-to-b from-[#ffe4c2] via-[#ffd2a6] to-[#f2b880] text-black">
    <div class="min-h-screen ">

        <!-- Barra de Navegación -->
        <div class="shadow-md">
            @include('layouts.navigation')
        </div>

        <!-- Encabezado de la Página -->
        @isset($header)
        <header>
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 text-black">
                {{ $header }}
            </div>
        </header>
        @endisset

        <main class="p-6">
            {{ $slot }}
        </main>

        <div class=" shadow-md">
            @include('layouts.footer')
        </div>

    </div>
</body>

</html>