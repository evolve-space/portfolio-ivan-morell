<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/10 backdrop-blur-md p-8 rounded-lg shadow-lg text-black text-center">
                <h1 class="text-3xl font-bold">🐶 ¡Bienvenido a Pet Hotel! 🏨</h1>

                <p class="mt-2 text-lg text-black">
                    El mejor lugar para el descanso y bienestar de tu mascota.
                    ¡Tu amigo peludo se sentirá como en casa!
                </p>
            </div>

            <div class="text-center mt-20">
                <h2 class="text-2xl font-semibold text-black">Nuestros Servicios</h2>
            </div>
            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-4 text-left text-black">
                <div class="bg-white/70 backdrop-blur p-4 rounded-xl shadow-md">
                    <h3 class="font-bold text-lg text-orange-700 mb-2">🚗 Recogida y entrega a domicilio</h3>
                    <p class="text-sm">
                        Facilitamos la recogida y vuelta de tu mascota en tu propio hogar, con total seguridad y puntualidad.
                    </p>
                </div>
                <div class="bg-white/70 backdrop-blur p-4 rounded-xl shadow-md">
                    <h3 class="font-bold text-lg text-orange-700 mb-2">🏥 Acompañamiento a veterinario</h3>
                    <p class="text-sm">
                        Si tu mascota necesita una visita veterinaria, nosotros la llevamos y te informamos de todo lo necesario.
                    </p>
                </div>
                <div class="bg-white/70 backdrop-blur p-4 rounded-xl shadow-md">
                    <h3 class="font-bold text-lg text-orange-700 mb-2">💬 Atención personalizada</h3>
                    <p class="text-sm">
                        Ofrecemos asistencia directa para resolver tus dudas y atender cualquier necesidad especial que tenga tu peludo.
                    </p>
                </div>
                <!-- Nueva tarjeta -->
                <div class="bg-white/70 backdrop-blur p-4 rounded-xl shadow-md">
                    <h3 class="font-bold text-lg text-orange-700 mb-2">🏨 Hospedaje canino</h3>
                    <p class="text-sm">
                        Tu mascota disfrutará de un alojamiento confortable, seguro y con atención constante por parte de cuidadores profesionales.
                    </p>
                </div>
            </div>


            <!-- Sección de Tarjetas -->
            <section class="grid grid-cols-1 gap-8 w-full max-w-6xl mt-20 mx-auto px-4">

                {{-- Fila 1 - Imagen primero --}}
                <div class="flex flex-col md:flex-row items-center gap-6 rounded-3xl hover:shadow-2xl transition-shadow overflow-hidden p-2 bg-white/70">
                    <img src="{{ asset('images/host.webp') }}" alt="Reserva hotel" class="w-full md:w-2/5 rounded-xl object-cover">
                    <div class="text-left">
                        <h3 class="text-2xl font-bold text-green-800 mb-2">Reserva una estancia</h3>
                        <ol class="list-decimal list-inside text-green-900 space-y-1">
                            <li>Alojamiento de alta calidad para tu mascota con reserva fácil y rápida.</li>
                            <li>Entorno seguro, limpio y cómodo para su estancia.</li>
                            <li>Personal cualificado que cuida a cada huésped como si fuera propio.</li>
                            <li>Proceso de reserva accesible desde cualquier dispositivo.</li>
                        </ol>
                    </div>
                </div>

                {{-- Fila 2 - Texto primero --}}
                <div class="flex flex-col  md:flex-row-reverse items-center gap-6 rounded-3xl hover:shadow-2xl transition-shadow overflow-hidden p-2 bg-white/70">
                    <img src="{{ asset('images/pred.webp') }}" alt="Identifica raza" class="w-full md:w-2/5 rounded-xl object-cover">
                    <div class="text-left">
                        <h3 class="text-2xl font-bold text-blue-900 mb-2">Identifica la raza</h3>
                        <ol class="list-decimal list-inside text-blue-950 space-y-1">
                            <li>Descubre o confirma la raza de tu perro fácilmente.</li>
                            <li>Analiza cualquier imagen con IA.</li>
                            <li>Obtén predicciones precisas en segundos.</li>
                            <li>Entrenado con miles de imágenes reales para mayor fiabilidad.</li>
                        </ol>
                    </div>
                </div>

                {{-- Fila 3 - Imagen primero --}}
                <div class="flex flex-col md:flex-row items-center gap-6 rounded-3xl hover:shadow-2xl transition-shadow overflow-hidden p-2 bg-white/70">
                    <img src="{{ asset('images/shop.webp') }}" alt="E-commerce" class="w-full md:w-2/5 rounded-xl object-cover">
                    <div class="text-left">
                        <h3 class="text-2xl font-bold text-yellow-800 mb-2">Disfruta nuestro e-commerce</h3>
                        <ol class="list-decimal list-inside text-yellow-900 space-y-1">
                            <li>Encuentra productos seleccionados para tu mascota.</li>
                            <li>Disponibles juguetes, camas, higiene y alimentación.</li>
                            <li>Compra segura desde casa con comodidad total.</li>
                            <li>Envíos rápidos y confiables mediante Amazon.</li>
                            <li>Atención especializada para resolver tus dudas.</li>
                        </ol>
                    </div>
                </div>

                {{-- Fila 4 - Texto primero --}}
                <div class="flex flex-col md:flex-row-reverse items-center gap-6 rounded-3xl hover:shadow-2xl transition-shadow overflow-hidden p-2 bg-white/70">
                    <img src="{{ asset('images/feedb.webp') }}" alt="Reseñas" class="w-full md:w-2/5 rounded-xl object-cover">
                    <div class="text-left">
                        <h3 class="text-2xl font-bold text-red-800 mb-2">Reseñas de otros usuarios</h3>
                        <ol class="list-decimal list-inside text-red-900 space-y-1">
                            <li>Lee experiencias reales de otros dueños de mascotas.</li>
                            <li>Conoce la calidad del servicio desde la experiencia del cliente.</li>
                            <li>Evalúa estancias, atención y trato recibido.</li>
                            <li>Comparte tu experiencia y ayuda a otros usuarios.</li>
                        </ol>
                    </div>
                </div>

            </section>



        </div>
    </div>
</x-app-layout>