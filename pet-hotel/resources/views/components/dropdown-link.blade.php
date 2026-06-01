<!-- <a {{ $attributes->merge(['class' => 'block w-full px-4 py-2 text-start text-sm leading-5 text-gray-700 dark:text-black hover:bg-gray-100 dark:hover:bg-gray-300 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-800 transition duration-150 ease-in-out']) }}>{{ $slot }}</a> -->
<a {{ $attributes->merge([
    'class' => '
        block w-full px-4 py-2 text-start text-sm font-medium 
        text-black hover:bg-yellow-200 
        focus:outline-none focus:bg-yellow-200 
        rounded-md transition duration-150 ease-in-out
    ']) }}>
    {{ $slot }}
</a>
