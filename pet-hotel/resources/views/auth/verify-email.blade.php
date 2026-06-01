<x-guest-layout>
    <div class="max-w-md mx-auto bg-white shadow-md rounded-lg p-6 text-gray-800">
        <!-- Mensaje inicial -->
        <div class="mb-4 text-md">
            {{ __('¡Gracias por registrarte en Pet Hotel! 🐾 Antes de empezar, por favor verifica tu dirección de correo haciendo clic en este botón para que te enviemos el correo de verificación.') }}
            {{ __('Si no recibiste el correo, podemos enviarte uno nuevo sin problema. Revisa tu apartado de Spam.') }}
        </div>

        <!-- Mensaje de éxito si se ha reenviado -->
        @if (session('status') == 'verification-link-sent')
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ __('¡Te hemos enviado un nuevo enlace de verificación a tu correo electrónico!') }}
            </div>
        @endif

        <!-- Botones -->
        <div class="mt-6 flex items-center justify-between">
            <!-- Reenviar -->
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf

                <x-primary-button class="bg-yellow-400 hover:bg-yellow-500 text-black">
                    {{ __('Enviar correo de verificación') }}
                </x-primary-button>
            </form>

            <!-- Cerrar sesión -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                    class="text-sm text-gray-700 hover:text-red-600 underline transition duration-150 ease-in-out">
                    {{ __('Cerrar sesión') }}
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
