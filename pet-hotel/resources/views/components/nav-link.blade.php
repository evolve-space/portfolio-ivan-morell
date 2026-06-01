<!-- @props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 -b-2 -indigo-400 dark:-indigo-600 text-md font-medium leading-5 text-black focus:outline-none focus:-indigo-700 transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 -b-2 -transparent text-md font-medium leading-5 text-white hover:text-black hover:-black focus:outline-none focus:text-gray-300 focus:-gray-300 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a> -->

@props(['active'])

@php
$classes = ($active ?? false)
    ? 'inline-flex items-center px-3 py-2 text-md font-semibold text-black transition duration-150 ease-in-out'
    : 'inline-flex items-center px-3 py-2 text-md font-medium text-black hover:text-gray-800 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>

