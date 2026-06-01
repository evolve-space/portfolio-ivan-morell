<x-guest-layout :imageStyle="'background-image: url(' . asset('images/SquadCesped.jpeg') . ');'">
    <div class="mb-6">
        <a href="/">
            <x-application-logo size="h-24 w-24" />
        </a>
    </div>
    <div class="w-full max-w-md p-8 bg-white shadow-lg rounded-xl">
        <h2 class="text-2xl font-bold text-center text-[#255A3A] mb-6">Crear una cuenta</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Nombre -->
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Nombre</label>
                <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                    class="w-full p-2 mt-1 border border-gray-300 rounded-lg focus:ring-[#255A3A] focus:border-[#255A3A]" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Correo -->
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700">Correo electrónico</label>
                <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username"
                    class="w-full p-2 mt-1 border border-gray-300 rounded-lg focus:ring-[#255A3A] focus:border-[#255A3A]" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Contraseña -->
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700">Contraseña</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                    class="w-full p-2 mt-1 border border-gray-300 rounded-lg focus:ring-[#255A3A] focus:border-[#255A3A]" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirmar contraseña -->
            <div class="mb-6">
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmar contraseña</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                    class="w-full p-2 mt-1 border border-gray-300 rounded-lg focus:ring-[#255A3A] focus:border-[#255A3A]" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <!-- Botones -->
            <div class="flex items-center justify-between">
                <a href="{{ route('login') }}"
                   class="text-sm text-[#D97706] hover:text-[#b35f00] transition duration-200">
                    ¿Ya tienes cuenta?
                </a>

                <button type="submit"
                        class="bg-[#255A3A] text-white px-4 py-2 rounded-lg hover:bg-[#1e4a2e] transition duration-200">
                    Registrarse
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
