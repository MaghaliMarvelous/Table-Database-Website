@props(['active' => false])

<a {{ $attributes->merge([
    'class' => $active
        ? 'bg-gray-900 text-white px-3 py-2 rounded-md text-sm font-medium'
        : 'text-gray-300 hover:bg-white/5 hover:text-white px-3 py-2 rounded-md text-sm font-medium'
]) }}>
    {{ $slot }}
</a>
