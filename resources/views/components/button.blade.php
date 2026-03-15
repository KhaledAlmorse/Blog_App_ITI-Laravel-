@props(['type' => 'primary', 'mode' => 'button'])

@php
$classes = match($type) {
    'primary'   => 'inline-block px-4 py-1 text-xs font-medium text-white bg-blue-400 rounded hover:bg-blue-500',
    'secondary' => 'inline-block px-4 py-1 text-xs font-medium text-white bg-blue-600 rounded hover:bg-blue-700',
    'danger'    => 'inline-block px-4 py-1 text-xs font-medium text-white bg-red-600 rounded hover:bg-red-700',
    default     => 'inline-block px-4 py-1 text-xs font-medium text-white bg-gray-600 rounded hover:bg-gray-700',
};
@endphp

<button type="{{ $mode }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</button>
