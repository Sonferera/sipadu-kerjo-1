@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center mt-2 py-2 px-4 bg-blue-100 text-blue-700 rounded-lg border-l-4 border-blue-600 shadow-sm transition-colors duration-200'
            : 'flex items-center mt-2 py-2 px-4 text-gray-600 hover:bg-gray-100 hover:text-gray-700 rounded-lg transition-colors duration-200 border-l-4 border-transparent';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>