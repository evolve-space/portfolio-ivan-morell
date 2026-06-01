<x-app-layout>
    <div class="max-w-xl mx-auto py-10 px-4">
        <h2 class="text-2xl font-bold mb-2">Formulario de Contacto</h2>

        <p class="text-gray-700 mb-6">
            También puedes llamarnos directamente al:
            <span class="font-semibold text-blue-700 text-lg">
                <a href="tel:+34644159343" class="hover:underline">644 15 93 43</a>
            </span>
        </p>

        @if (session('success'))
        <div class="bg-green-500 text-white p-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        @if (session('error'))
        <div class="bg-red-500 text-white p-3 rounded mb-4">
            {{ session('error') }}
        </div>
        @endif

        <form method="POST" action="{{ route('contacto.enviar') }}">
            @csrf

            <div class="mb-4">
                <label class="block font-bold">Nombre</label>
                <input type="text" name="nombre" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block font-bold">Email</label>
                <input type="email" name="email" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block font-bold">Motivo</label>
                <input type="text" name="motivo" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block font-bold">Teléfono de contacto</label>
                <input type="tel" name="telefono" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block font-bold">Descripción</label>
                <textarea name="descripcion" rows="5" class="w-full border p-2 rounded" required></textarea>
            </div>

            @error('g-recaptcha-response')
            <p class="text-black b text-lg my-2">
                El campo <span class="bg-yellow-300 text-black font-bold px-1 rounded">NO SOY UN ROBOT</span> es obligatorio
            </p>
            @enderror

            {!! NoCaptcha::display() !!}

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 my-5 rounded hover:bg-blue-700 transition">
                Enviar
            </button>



        </form>
    </div>
</x-app-layout>