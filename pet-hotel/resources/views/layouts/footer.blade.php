<footer class="text-black py-6 mt-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Sección superior: Links principales -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center md:text-left">

            <!-- Logo y descripción -->
            <div>
                <a href="{{ route('dashboard') }}" class="flex items-center justify-center md:justify-start">
                    <img src="{{ asset('images/PetHotel.jpeg') }}" alt="Pet Hotel Logo" class="h-12 w-auto rounded-full">
                </a>
                <p class="mt-2 text-black text-sm">
                    El mejor hospedaje para tu mascota 🐾. Seguridad, confort y amor garantizados.
                </p>
            </div>

            <!-- Enlaces útiles -->
            <div class="flex flex-col space-y-2">
                <a href="{{ route('dashboard') }}" class="hover:text-gray-300 transition duration-200">Home</a>
                <a href="{{ route('tienda.index') }}" class="hover:text-gray-300 transition duration-200">Tienda</a>
                <a href="{{ route('reservas.index') }}" class="hover:text-gray-300 transition duration-200">Reservas</a>
                <a href="{{ route('k9scanner.index') }}" class="hover:text-gray-300 transition duration-200">K9 Scanner</a>
                <a href="{{ route('resenas.index') }}" class="hover:text-gray-300 transition duration-200">Reseñas</a>
                <a href="{{ route('contacto.form') }}" class="hover:text-gray-300 transition duration-200">Contacto</a>
            </div>

            <!-- Redes sociales -->
            <div class="flex flex-col space-y-2 text-center md:text-left">
                <p class="font-semibold">Síguenos en:</p>
                <div class="flex justify-center md:justify-start space-x-4">
                    <a href="https://www.instagram.com/guarderiacanina_benitachell/?igsh=bnp1NmJoMnp4c3h5#" target="_blank" class="hover:text-gray-300 transition">
                        <i class="fab fa-instagram"></i> Instagram
                    </a>
                </div>
                <div class="flex justify-center md:justify-start space-x-4">
                    <a href="https://www.facebook.com/people/PET-HOTEL-Benitachell/61576246827761/?mibextid=wwXIfr&rdid=hEWNTM58f8MRJpsF&share_url=https%3A%2F%2Fwww.facebook.com%2Fshare%2F18zMeY2q5Y%2F%3Fmibextid%3DwwXIfr"
                        target="_blank" class="hover:text-gray-300 transition">
                        <i class="fab fa-instagram"></i> Facebook
                    </a>
                </div>
            </div>
        </div>

        <!-- Separador -->
        <div class="border-t border-gray-400 my-6"></div>

        <!-- Derechos reservados -->
        <div class="text-center text-sm text-gray-300">
            © {{ date('Y') }} Pet Hotel. Todos los derechos reservados. |
            <a href="#" class="hover:text-gray-300">Política de privacidad</a> |
            <a href="#" class="hover:text-gray-300">Términos y condiciones</a>
        </div>
    </div>
</footer>