@props([
    'size' => 'h-10 w-10' // Valor por defecto si no se especifica
])

<a href="{{ route('dashboard') }}" {{ $attributes->merge(['class' => 'flex items-center']) }}>
    <img src="{{ asset('images/PetHotel.jpeg') }}" alt="Logo Pet Hotel" class="{{ $size }} rounded-full">
</a>

