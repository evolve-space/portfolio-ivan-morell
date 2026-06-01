<x-app-layout>

    <div class="max-w-3xl mx-auto mt-10 p-6 bg-white shadow-md rounded-lg relative">

        <a href="{{ route('reservas.index') }}"
            class="inline-block text-sm text-green-700 bg-green-200 hover:bg-green-300 px-4 py-1 rounded-md shadow transition duration-200 mb-4">
            ← Ver mis reservas
        </a>

        <h2 class="text-2xl font-bold mb-6 text-center my-5">Solicitar Reserva</h2>

        @if(session('success'))
        <div class="bg-green-500 text-white p-3 rounded-md mb-4">
            {{ session('success') }}
        </div>
        @endif

        @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('reservas.store') }}" method="POST" x-data="{ usandoMascotas: false }">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                @if ($mascotas->count() > 0)
                <div class="col-span-2">
                    <p class="text-sm text-gray-600 mb-2">
                        Selecciona tus mascotas registradas. Para usar mascotas nuevas, crea una desde el apartado "Mis Mascotas".
                    </p>
                    <label for="mascotas" class="block text-sm font-medium text-gray-700 mb-1">
                        Selecciona una o más de tus mascotas
                    </label>
                    <select id="mascotas" name="mascotas[]" multiple
                        class="w-full p-2 border border-gray-300 rounded-lg"
                        x-on:change="usandoMascotas = $event.target.selectedOptions.length > 0"
                        x-init="
                                    () => {
                                        if (window.TomSelect) {
                                            new TomSelect($el, {
                                                plugins: ['remove_button'],
                                                persist: false,
                                                create: false,
                                                maxItems: null,
                                                placeholder: 'Selecciona tus mascotas'
                                            });
                                        }
                                    }
                                ">
                        @foreach($mascotas as $mascota)
                        <option value="{{ $mascota->id }}">
                            {{ $mascota->nombre }} ({{ $mascota->raza ?? 'Raza desconocida' }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Campos manuales ocultos si se seleccionan mascotas -->
                <div x-show="!usandoMascotas" class="col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="nombre_animal" class="block text-sm font-medium text-gray-700">Nombre de tu mascota</label>
                        <input type="text" id="nombre_animal" name="nombre_animal"
                            class="w-full p-2 border border-gray-300 rounded-lg">
                        @error('nombre_animal')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="raza_animal" class="block text-sm font-medium text-gray-700">Raza (opcional)</label>
                        <input type="text" id="raza_animal" name="raza_animal"
                            class="w-full p-2 border border-gray-300 rounded-lg">
                        @error('raza_animal')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                @else
                <div class="col-span-2">
                    <p class="text-sm text-yellow-600 mb-2">
                        No tienes mascotas guardadas. Introduce los datos manualmente.
                    </p>
                </div>
                <div class="col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="nombre_animal" class="block text-sm font-medium text-gray-700">Nombre de tu mascota</label>
                        <input type="text" id="nombre_animal" name="nombre_animal"
                            class="w-full p-2 border border-gray-300 rounded-lg" required>
                        @error('nombre_animal')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="raza_animal" class="block text-sm font-medium text-gray-700">Raza (opcional)</label>
                        <input type="text" id="raza_animal" name="raza_animal"
                            class="w-full p-2 border border-gray-300 rounded-lg">
                        @error('raza_animal')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                @endif

                <!-- Número de teléfono y nombre del cliente -->
                <div class="col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="num_telefono" class="block text-sm font-medium text-gray-700">Número de teléfono</label>
                        <input type="text" id="num_telefono" name="num_telefono" required
                            class="w-full p-2 border border-gray-300 rounded-lg">
                        @error('num_telefono')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nombre_persona" class="block text-sm font-medium text-gray-700">Tu Nombre</label>
                        <input type="text" id="nombre_persona" name="nombre_persona" required
                            class="w-full p-2 border border-gray-300 rounded-lg">
                        @error('nombre_persona')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Fechas -->
                <div class="col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="fecha_inicio" class="block text-sm font-medium text-gray-700">Fecha de inicio</label>
                        <input type="date" id="fecha_inicio" name="fecha_inicio" required
                            class="w-full p-2 border border-gray-300 rounded-lg">
                        @error('fecha_inicio')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="fecha_fin" class="block text-sm font-medium text-gray-700">Fecha de fin</label>
                        <input type="date" id="fecha_fin" name="fecha_fin" required
                            class="w-full p-2 border border-gray-300 rounded-lg">
                        @error('fecha_fin')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>


            </div>

            <div class="text-center">
                <button type="submit"
                    class="w-full my-5 bg-green-600 text-white p-2 rounded-lg hover:bg-green-700 transition">
                    Enviar Reserva
                </button>
            </div>
        </form>

    </div>

</x-app-layout>