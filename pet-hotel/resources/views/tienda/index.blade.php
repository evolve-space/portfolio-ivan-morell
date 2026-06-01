<x-app-layout>
    <section class="mt-16 max-w-7xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-black text-center mb-8">🐾 Productos Recomendados para tu Mascota</h2>

        @php
            $degradados = [
                'camas' => 'from-pink-400 via-pink-500 to-pink-600',
                'alimentacion' => 'from-green-400 via-green-500 to-green-600',
                'juguetes' => 'from-yellow-400 via-orange-500 to-red-500',
                'accesorios' => 'from-teal-400 via-blue-500 to-indigo-500',
                'higiene' => 'from-purple-400 via-fuchsia-500 to-rose-500',
            ];
        @endphp

        {{-- Botones de categorías --}}
        <div class="flex flex-wrap justify-center gap-4 mb-10">
            @foreach (['alimentacion' => '🍽️', 'juguetes' => '🎾', 'higiene' => '🧼', 'camas' => '🛏️', 'accesorios' => '🎒'] as $key => $icono)
                <a href="#{{ $key }}"
                    class="bg-gradient-to-r {{ $degradados[$key] ?? 'from-gray-400 to-gray-600' }} text-white text-center py-2 px-4 rounded transition hover:opacity-90 font-semibold">
                    {{ $icono }} {{ ucfirst($key) }}
                </a>
            @endforeach
        </div>

        {{-- Secciones por categoría --}}
        @foreach (['camas', 'alimentacion', 'juguetes', 'accesorios', 'higiene'] as $categoria)
            @if ($productos->has($categoria))
                <div id="{{ $categoria }}" class="text-center mt-20 mb-12">
                    <h2 class="inline-block text-3xl font-extrabold text-white bg-gradient-to-r {{ $degradados[$categoria] ?? 'from-blue-400 to-purple-500' }} px-6 py-3 rounded-full shadow-lg tracking-wide">
                        {{ ['camas' => '🛏️ Camas', 'alimentacion' => '🍽️ Alimentación', 'juguetes' => '🎾 Juguetes', 'accesorios' => '🎒 Accesorios', 'higiene' => '🧼 Higiene'][$categoria] }}
                    </h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach ($productos[$categoria] as $producto)
                        <div class="bg-white p-4 rounded-lg shadow text-black flex flex-col justify-between max-w-sm">
                            <img src="{{ $producto->imagen_url }}" alt="{{ $producto->nombre }}" class="rounded mb-4 max-h-48 object-contain mx-auto">
                            <h3 class="text-lg font-semibold mb-2">{{ $producto->nombre }}</h3>
                            <p class="text-sm text-gray-600 mb-2">{!! $producto->descripcion !!}</p>
                            @if ($producto->precio_rango)
                                <p class="text-base font-semibold text-green-700 mb-4">Precio: {{ $producto->precio_rango }}</p>
                            @endif
                            <a href="{{ $producto->enlace_afiliado }}" target="_blank" rel="nofollow"
                                class="bg-gradient-to-r {{ $degradados[$categoria] ?? 'from-gray-400 to-gray-600' }} text-white text-center py-2 px-4 rounded transition hover:opacity-90">
                                Ver en Amazon
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        @endforeach
    </section>
</x-app-layout>
