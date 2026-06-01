<x-guest-layout>
    <div class="bg-[#FFFBEA] rounded-lg shadow-lg p-6 max-w-md mx-auto">
        <!-- Título amigable -->
        <h2 class="text-2xl font-bold text-orange-600 text-center mb-4">
            ¿Olvidaste tu contraseña? 🐶
        </h2>

        <!-- Descripción -->
        <div class="mb-4 text-sm text-gray-700 text-center">
            Solo indícanos tu correo electrónico y te enviaremos un enlace para que puedas elegir una nueva contraseña.
        </div>

        <!-- Estado de sesión -->
        <x-auth-session-status class="mb-4 text-green-600 text-sm text-center" :status="session('status')" />

        <!-- Formulario -->
        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Campo email -->
            <div class="mb-4">
                <x-input-label for="email" class="text-gray-800" :value="__('Correo electrónico')" />
                <x-text-input id="email" class="block mt-1 w-full rounded-md border-gray-300 focus:ring-orange-400 focus:border-orange-400" type="email" name="email" :value="old('email')" required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600" />
            </div>

            <!-- Botón centrado -->
            <div class="flex justify-center mt-6">
                <button
                    type="submit"
                    class="bg-yellow-400 hover:bg-yellow-500 text-black font-semibold px-6 py-2 rounded-lg transition text-center">
                    {{ __('Enviar enlace de recuperación') }}
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
