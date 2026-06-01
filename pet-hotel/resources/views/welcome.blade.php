<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Pet Hotel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="text-[#1b1b18] h-screen flex items-center justify-center">
    <!-- Contenedor principal -->
    <div class="w-full h-screen flex flex-col md:flex-row overflow-hidden relative">
        
        <!-- Contenedor de la imagen (60%) -->
        <div class="w-full md:w-[60%] h-[40vh] md:h-full flex items-center justify-center bg-gradient-to-r from-[#FFE5BF] via-[#FFEDD5] to-[#FFF8EF]">
            <div class="w-[90%] h-[90%] rounded-lg overflow-hiddene shadow-md">
                <img src="{{ asset('images/PetHotel.jpeg') }}" alt="Fondo" class="w-full h-full object-cover" />
            </div>
        </div>

        <!-- Contenedor del contenido (40%) -->
        <div class="w-full md:w-[40%] flex flex-col p-6 bg-gradient-to-r from-[#FFF8EF] via-[#FFEDD5] to-[#FFE5BF] relative overflow-hidden h-full">
            
            <!-- Contenedor del contenido principal -->
            <div class="flex flex-col items-center justify-center h-full relative w-full">
                
                <!-- Botones en la esquina superior derecha -->
                <div class="absolute top-4 right-4 flex gap-4">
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

                <!-- Contenido centrado -->
                <h1 class="text-3xl font-bold text-center">Bienvenido a Pet Hotel 🐾</h1>
                
                <p class="mt-4 text-lg mx-4 md:mx-10 text-center md:text-left leading-relaxed">
                    El segundo hogar perfecto para tu mejor amigo.
                    <br><br>
                    En Pet Hotel, ofrecemos un servicio de hospedaje canino con el máximo confort y seguridad. 
                    Tu mascota disfrutará de amplios espacios, cuidados personalizados y un ambiente familiar mientras estás fuera.
                    <br><br>
                    ¡Reserva ahora y deja que tu perro disfrute de una experiencia única! 🏡🐶
                </p>

            </div>
        </div>
    </div>
</body>

</html>
