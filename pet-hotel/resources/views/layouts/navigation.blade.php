<nav x-data="{ open: false }" class="border-b border-gray-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <!-- Logo -->
            <div class="shrink-0">
                <a href="{{ route('dashboard') }}">
                    <x-application-logo class="block h-9 w-auto fill-current text-white" />
                </a>
            </div>

            <!-- Navigation Links (Sólo visibles en pantallas grandes) -->
            <div class="hidden sm:flex flex-1 justify-evenly space-x-4 !text-black">
                <x-nav-link class="text-black hover:text-green-800 transition duration-200"
                    :href="route('reservas.index')" :active="request()->routeIs('dashboard')">
                    {{ __('Reservas') }}
                </x-nav-link>
                <x-nav-link class="text-black hover:text-green-800 transition duration-200"
                    :href="route('tienda.index')" :active="request()->routeIs('dashboard')">
                    {{ __('Tienda') }}
                </x-nav-link>
                <x-nav-link class="text-black hover:text-green-800 transition duration-200"
                    :href="route('contacto.form')" :active="request()->routeIs('dashboard')">
                    {{ __('Contacto') }}
                </x-nav-link>
                <x-nav-link class="text-black hover:text-green-800 transition duration-200"
                    :href="route('k9scanner.index')" :active="request()->routeIs('dashboard')">
                    {{ __('K9 Scanner') }}
                </x-nav-link>
                <x-nav-link class="text-black hover:text-green-800 transition duration-200"
                    :href="route('resenas.index')" :active="request()->routeIs('dashboard')">
                    {{ __('Reseñas') }}
                </x-nav-link>

            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center">
                @auth
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex border border-black items-center px-4 py-2 text-sm font-semibold rounded-md bg-yellow-200 text-black hover:bg-yellow-400 shadow-sm transition duration-200 gap-2">
                            <div class="px-2 py-1 rounded-md hover:bg-yellow-400 transition duration-200">
                                {{ Auth::user()->name }}
                            </div>
                            <div>
                                <svg class="fill-current h-4 w-4 text-gray-700" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="bg-[#FFF9ED] text-gray-800 rounded-md shadow-lg py-2">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Perfil') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('mascotas.galeria')">
                                {{ __('Mis Mascotas') }}
                            </x-dropdown-link>
                            @if(Auth::user()->is_admin)
                            <x-dropdown-link :href="url('/dashboard/admin')">
                                {{ __('Panel de Admin') }}
                            </x-dropdown-link>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Cerrar sesión') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
                @endauth

                @guest
                <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold rounded-md bg-yellow-200 text-black hover:bg-yellow-400 shadow-sm transition duration-200">
                    Iniciar sesión
                </a>
                @endguest
            </div>



            <!-- Hamburger (Menú móvil) -->
            <div class="sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-white hover:bg-gray-700 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Menú Responsive -->
    <div :class="{'block': open, 'hidden': ! open}" class="sm:hidden bg-yellow-200 text-black shadow-md">
        <div class="pt-2 pb-3 space-y-1">

            <x-responsive-nav-link :href="route('tienda.index')" :active="request()->routeIs('tienda.index')">
                {{ __('Tienda') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('reservas.index')" :active="request()->routeIs('reservas.index')">
                {{ __('Reservas') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('k9scanner.index')" :active="request()->routeIs('k9scanner.index')">
                {{ __('K9 Scanner') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('resenas.index')" :active="request()->routeIs('resenas.index')">
                {{ __('Reseñas') }}
            </x-responsive-nav-link>
            <x-nav-link class="text-black hover:text-green-800 transition duration-200"
                :href="route('contacto.form')" :active="request()->routeIs('dashboard')">
                {{ __('Contacto') }}
            </x-nav-link>
        </div>

        <div class="pt-4 pb-1 border-t border-gray-400">
            @auth
            <div class="px-4">
                <div class="font-medium text-base">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-black">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Perfil') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mascotas.galeria')">
                    {{ __('Mis Mascotas') }}
                </x-responsive-nav-link>
                @if(Auth::user()->is_admin)
                <x-responsive-nav-link :href="url('/dashboard/admin')">
                    {{ __('Panel de Admin') }}
                </x-responsive-nav-link>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Cerrar Sesión') }}
                    </x-responsive-nav-link>
                </form>
            </div>
            @endauth

            @guest
            <div class="px-4 py-3">
                <a href="{{ route('login') }}" class="block w-full text-center bg-yellow-200 text-black font-semibold rounded-md px-4 py-2 hover:bg-yellow-400 transition">
                    Iniciar sesión
                </a>
            </div>
            @endguest
        </div>
    </div>

</nav>