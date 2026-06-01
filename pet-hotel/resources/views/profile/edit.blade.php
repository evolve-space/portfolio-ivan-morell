<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-black leading-tight">
            {{ __('Perfil de Usuario 🐾') }}
        </h2>
    </x-slot>

    <div class="py-12 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-10 text-black">
            
            <!-- Información del perfil -->
            <div class="bg-white border border-yellow-200 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Información de perfil</h3>
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Cambiar contraseña -->
            <div class="bg-white border border-yellow-200 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Cambiar contraseña</h3>
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Eliminar cuenta -->
            <div class="bg-white border border-red-200 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4 text-red-600">Eliminar cuenta</h3>
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
