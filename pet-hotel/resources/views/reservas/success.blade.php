<x-app-layout>
    <div class="max-w-2xl mx-auto py-12 px-6 bg-white shadow-md rounded-lg text-center">
        <img src="{{ asset('images/PetHotel.jpeg') }}" alt="Pet Hotel" class="w-24 mx-auto mb-6 rounded">
        <h1 class="text-3xl font-bold text-green-600 mb-4">¡Pago completado con éxito!</h1>
        <p class="text-lg mb-8 text-gray-700">
            Gracias por confiar en Pet Hotel. Tu reserva ha sido registrada y el pago procesado correctamente.
        </p>

        <div class="flex justify-center gap-4">
            <a href="{{ route('reservas.index') }}"
               class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition">
                Ver mis reservas
            </a>
            <a href="{{ route('dashboard') }}"
               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition">
                Volver al inicio
            </a>
        </div>
    </div>
</x-app-layout>
