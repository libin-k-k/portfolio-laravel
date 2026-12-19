@props(['name'])

<svg
    data-lucide="{{ $name }}"
    stroke="currentColor"
    aria-hidden="true"
    {{ $attributes->merge(['class' => 'icon']) }}
></svg>
