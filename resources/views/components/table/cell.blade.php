@props([
    'nowrap' => false,
])

@php
    $cellClasses = \Illuminate\Support\Arr::toCssClasses([
        'px-6 py-4 text-sm text-gray-900 dark:text-gray-100',
        'whitespace-nowrap' => $nowrap,
    ]);
@endphp

<td {{ $attributes->merge(['class' => $cellClasses]) }}>
    {{ $slot }}
</td>
