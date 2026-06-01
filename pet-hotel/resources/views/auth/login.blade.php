<x-guest-layout :imageStyle="'background-image: url(' . asset('images/BillExp.jpeg') . ');'">
    <!-- <div class="flex justify-center mb-4">
        <a href="/">
            <x-application-logo size="h-24 w-24" />
        </a>
    </div> -->



    <div class="w-full max-w-md p-8 bg-white shadow-lg rounded-xl">
        <div class="flex justify-center mb-4">
            <a href="/">
                <x-application-logo size="h-16 w-16" />
            </a>
        </div>
        <h2 class="text-2xl font-bold text-center text-[#255A3A] mb-6">Inicia sesión</h2>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Correo -->
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700">Correo electrónico</label>
                <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                    class="w-full p-2 mt-1 border border-gray-300 rounded-lg focus:ring-[#255A3A] focus:border-[#255A3A]" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Contraseña -->
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700">Contraseña</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="w-full p-2 mt-1 border border-gray-300 rounded-lg focus:ring-[#255A3A] focus:border-[#255A3A]" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Recordarme -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-2">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox"
                        class="rounded border-gray-300 text-[#255A3A] shadow-sm focus:ring-[#255A3A]" name="remember">
                    <span class="ml-2 text-sm text-gray-600">Recuérdame</span>
                </label>

                @if (Route::has('password.request'))
                <a class="text-sm text-[#D97706] hover:text-[#b35f00] transition duration-200"
                    href="{{ route('password.request') }}">
                    ¿Olvidaste tu contraseña?
                </a>
                @endif
            </div>

            <!-- Botón -->
            <div class="flex justify-end">
                <button type="submit"
                    class="bg-[#255A3A] text-white px-4 py-2 rounded-lg hover:bg-[#1e4a2e] transition duration-200">
                    Iniciar sesión
                </button>
            </div>
        </form>
        <div class="my-6">
            <div class="flex items-center justify-center">
                <span class="text-sm text-gray-500">O inicia sesión con</span>
            </div>

            <div class="mt-4 flex justify-center">
                <a href="{{ route('auth.google') }}"
                    class="flex items-center gap-2 bg-white text-gray-700 border border-gray-300 px-4 py-2 rounded-lg shadow hover:bg-gray-100 transition duration-200">
                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" class="w-5 h-5" />
                    <span class="text-sm font-medium">Google</span>
                </a>
            </div>
        </div>

    </div>
</x-guest-layout>