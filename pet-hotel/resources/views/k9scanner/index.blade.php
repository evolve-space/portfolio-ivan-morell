<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/10 backdrop-blur-md p-8 rounded-lg shadow-lg text-black text-center">
                <h1 class="text-3xl font-bold">📷 Identifica la raza de tu perro</h1>
                <p class="mt-2 text-lg text-black">
                    Sube una imagen de tu perro y deja que nuestra IA haga su magia 🧠🐶
                </p>
            </div>

            <div class="bg-white p-8 mt-10 rounded-lg shadow-lg text-black">
                <form method="POST" action="{{ route('k9scanner.predict') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2" for="image">Selecciona una imagen</label>
                        <input 
                            type="file" 
                            name="image" 
                            id="image" 
                            accept="image/*"
                            class="block w-full text-sm text-gray-500
                                   file:mr-4 file:py-2 file:px-4
                                   file:rounded-full file:border-0
                                   file:text-sm file:font-semibold
                                   file:bg-blue-50 file:text-blue-700
                                   hover:file:bg-blue-100"
                            required
                            onchange="previewImage(event)"
                        >
                    </div>

                    <div id="preview-container" class="hidden mt-4 text-center">
                        <p class="text-gray-600 mb-2">Vista previa de la imagen:</p>
                        <img id="preview" src="#" alt="Vista previa" class="mx-auto rounded-lg max-h-64 object-contain border border-gray-300 shadow" />
                    </div>

                    <div>
                        <button 
                            type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition"
                        >
                            Enviar imagen
                        </button>
                    </div>
                </form>

                {{-- Resultado de predicción --}}
                @if(session('resultado'))
                    <div class="mt-6 bg-green-100 text-green-800 p-4 rounded-lg text-center">
                        🐶 <span class="font-bold">Raza detectada:</span> {{ session('resultado') }}
                    </div>

                    <div class="mt-4 text-center space-x-4">
                        <form method="POST" action="{{ route('k9scanner.confirmar', ['respuesta' => 'si']) }}" class="inline">
                            @csrf
                            <button class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded">Sí, es correcta ✅</button>
                        </form>
                        <form method="POST" action="{{ route('k9scanner.confirmar', ['respuesta' => 'no']) }}" class="inline">
                            @csrf
                            <button class="bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded">No, está mal ❌</button>
                        </form>
                    </div>
                @endif

                {{-- Mensaje de éxito --}}
                @if(session('mensaje'))
                    <div class="mt-6 bg-blue-100 text-blue-800 p-4 rounded-lg text-center">
                        {{ session('mensaje') }}
                    </div>
                @endif

                {{-- Mensaje de error --}}
                @if(session('error'))
                    <div class="mt-6 bg-red-100 text-red-800 p-4 rounded-lg text-center">
                        ❌ <span class="font-bold">Error:</span> {{ session('error') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('preview');
            const container = document.getElementById('preview-container');

            if (input.files && input.files.length === 1) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    container.classList.remove('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                container.classList.add('hidden');
                preview.src = '#';
            }
        }
    </script>
</x-app-layout>
