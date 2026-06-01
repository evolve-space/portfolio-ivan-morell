<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Mis Mascotas') }}
            </h2>
            <a href="{{ route('mascotas.index') }}"
                class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">
                Alta Nueva Mascota
            </a>

        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
            <div class="mb-4 text-green-600 font-medium bg-green-100 p-3 rounded">
                {{ session('success') }}
            </div>
            @endif

            @if($mascotas->isEmpty())
            <div class="flex flex-col items-center justify-center h-64 bg-white rounded-lg ">
                <p class="text-gray-600 text-lg mb-4">Aún no tienes ninguna mascota registrada.</p>
                <a href="{{ route('mascotas.index') }}"
                    class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">
                    Da de Alta una Nueva Mascota
                </a>
            </div>
            @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($mascotas as $mascota)
                <div class="bg-white rounded-lg shadow p-4 relative" x-data="{ showModal: false }">
                    @if($mascota->imagen)
                    <img src="{{ asset('storage/' . $mascota->imagen) }}"
                        alt="Imagen de {{ $mascota->nombre }}"
                        class="w-full h-48 object-cover rounded mb-4">
                    @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center rounded mb-4 text-gray-500">
                        Sin imagen
                    </div>
                    @endif

                    <h3 class="text-lg font-semibold">{{ $mascota->nombre }}</h3>
                    <p class="text-sm text-gray-600">{{ $mascota->raza ?? 'Raza desconocida' }}</p>
                    <p class="text-sm text-gray-600">Tamaño: {{ $mascota->tamano ?? 'No indicado' }}</p>
                    <p class="text-sm text-gray-600">Edad: {{ $mascota->edad ?? 'No indicada' }} años</p>

                    <!-- Botón para abrir modal -->
                    <button @click="showModal = true"
                        class="mt-4 bg-red-500 hover:bg-red-600 text-white text-sm font-semibold py-1 px-3 rounded">
                        Eliminar
                    </button>

                    <!-- Modal -->
                    <div x-show="showModal"
                        x-transition
                        class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
                        <div class="bg-white rounded-lg shadow p-6 max-w-sm w-full">
                            <h2 class="text-lg font-semibold mb-4 text-gray-800">¿Eliminar mascota?</h2>
                            <p class="text-gray-600 mb-6">Esta acción no se puede deshacer.</p>

                            <div class="flex justify-end space-x-4">
                                <button @click="showModal = false"
                                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded text-sm">
                                    Cancelar
                                </button>

                                <form action="{{ route('mascotas.destroy', $mascota) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded text-sm">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

        </div>
    </div>
</x-app-layout>