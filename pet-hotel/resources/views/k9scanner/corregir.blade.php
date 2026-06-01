<x-app-layout>
    <div class="py-12">
        <div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow text-center">
            <h2 class="text-xl font-semibold mb-4">¿Cuál es la raza correcta? 🧐</h2>
            <form method="POST" action="{{ route('k9scanner.guardarCorreccion') }}">
                @csrf
                <input type="hidden" name="prediccion_id" value="{{ $prediccion_id }}">

                <input type="text" name="raza_real" placeholder="Ej: Border Collie" required
                    class="w-full p-2 border border-gray-300 rounded mb-4">

                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    Guardar corrección 📝
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
