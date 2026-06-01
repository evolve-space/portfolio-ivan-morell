<x-guest-layout>
    <div class="bg-[#FFFBEA] rounded-lg shadow-lg p-6 max-w-md mx-auto">
        <!-- Título amigable -->
        <h2 class="text-2xl font-bold text-orange-600 text-center mb-4">
            Restablece tu contraseña 🐾
        </h2>

        <!-- Descripción -->
        <div class="mb-6 text-sm text-gray-700 text-center">
            Ingresa tu nueva contraseña para continuar cuidando de tus peluditos. 💛
        </div>

        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            <!-- Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email -->
            <div class="mb-4">
                <x-input-label for="email" class="text-gray-800" :value="__('Correo electrónico')" />
                <x-text-input id="email" class="block mt-1 w-full rounded-md border-gray-300 focus:ring-orange-400 focus:border-orange-400" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600" />
            </div>

            <!-- Nueva contraseña -->
            <div class="mb-4">
                <x-input-label for="password" class="text-gray-800" :value="__('Nueva contraseña')" />
                <x-text-input id="password" class="block mt-1 w-full rounded-md border-gray-300 focus:ring-orange-400 focus:border-orange-400" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600" />
            </div>

            <!-- Confirmar contraseña -->
            <div class="mb-6">
                <x-input-label for="password_confirmation" class="text-gray-800" :value="__('Confirmar contraseña')" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full rounded-md border-gray-300 focus:ring-orange-400 focus:border-orange-400" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-600" />
            </div>

            <!-- Botón -->
            <div class="flex justify-center">
                <button
                    type="submit"
                    class="bg-yellow-400 hover:bg-yellow-500 text-black font-semibold px-6 py-2 rounded-lg transition">
                    {{ __('Restablecer contraseña') }}
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
