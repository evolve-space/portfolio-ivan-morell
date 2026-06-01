<x-app-layout>
    <div class="max-w-6xl mx-auto py-10 px-4">
        <h2 class="text-3xl font-bold mb-6 text-center text-black">Reseñas de Clientes</h2>
        @if(auth()->user()?->is_admin)
            <form method="POST" action="{{ route('resenas.actualizar') }}" class="text-center mb-6">
                @csrf
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    🔄 Actualizar reseñas
                </button>
            </form>
        @endif
        
        @if(session('success'))
            <div class="bg-green-500 text-white p-3 rounded-md mb-4 text-center">
                {{ session('success') }}
            </div>
        @endif


        @if(!empty($reviews))
    <section class="grid grid-cols-1 md:grid-cols-1 gap-6 w-full max-w-5xl mt-10 mx-auto">
        @foreach($reviews as $review)
            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition-shadow text-black flex flex-col justify-between">
                <div class="flex items-center gap-4 mb-4">
                    <img src="{{ $review['profile_photo_url'] }}"
                         alt="Foto de {{ $review['author_name'] }}"
                         class="w-12 h-12 rounded-full border border-gray-300 shadow-sm">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">{{ $review['author_name'] }}</h3>
                        <div class="flex">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review['rating'])
                                    <span class="text-yellow-500 text-3xl">★</span>
                                @else
                                    <span class="text-gray-300 text-lg">★</span>
                                @endif
                            @endfor
                        </div>
                    </div>
                </div>

                <p class="text-gray-700 italic mb-2">"{{ $review['text'] }}"</p>

                
            </div>
        @endforeach
    </section>
@else
    <div class="text-center text-gray-400 mt-6">
        No hay reseñas disponibles por el momento.
    </div>
@endif

    </div>
</x-app-layout>
