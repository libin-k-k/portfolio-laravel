@props([
    'href',
    'variant' => 'accent',
])

<a
    href="{{ $href }}"
    {{ $attributes->class([
        'btn',
        'btn-accent' => $variant === 'accent',
        'btn-light' => $variant === 'light',
        'btn-outline' => $variant === 'outline',
        'btn-ghost' => $variant === 'ghost',
    ]) }}
>
    {{ $slot }}
</a>
