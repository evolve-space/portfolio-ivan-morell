<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Registrar nueva mascota') }}
        </h2>
    </x-slot>

    <div>
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">

                @if(session('success'))
                <div class="mb-4 text-green-600 font-medium">
                    {{ session('success') }}
                </div>
                @endif

                <form method="POST" action="{{ route('mascotas.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700">Nombre *</label>
                        <input type="text" name="nombre" value="{{ old('nombre') }}" required
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Raza</label>
                        <input type="text" name="raza" value="{{ old('raza') }}"
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Tamaño</label>
                        <select name="tamano" class="mt-1 block w-full rounded-md shadow-sm border-gray-300">
                            <option value="">-- Selecciona --</option>
                            <option value="pequeño" {{ old('tamano') == 'pequeño' ? 'selected' : '' }}>Pequeño</option>
                            <option value="mediano" {{ old('tamano') == 'mediano' ? 'selected' : '' }}>Mediano</option>
                            <option value="grande" {{ old('tamano') == 'grande' ? 'selected' : '' }}>Grande</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Edad (años)</label>
                        <input type="number" name="edad" min="0" value="{{ old('edad') }}"
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Observaciones</label>
                        <textarea name="observaciones"
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300">{{ old('observaciones') }}</textarea>
                    </div>


                    <div class="mb-4">
                        <label class="block text-gray-700">Imagen</label>
                        <input type="file" name="imagen"
                            accept=".jpeg,.jpg,.png"
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300">

                        <p class="text-sm text-gray-500 mt-1">Formatos permitidos: <strong>.jpeg, .jpg, .png</strong></p>
                    </div>


                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Guardar mascota
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>