@props([
    'striped' => true,
])

@php
    $rowClasses = \Illuminate\Support\Arr::toCssClasses([
        'bg-white dark:bg-gray-800' => !$striped,
        'odd:bg-white even:bg-gray-50 dark:odd:bg-gray-800 dark:even:bg-gray-700' => $striped,
        'hover:bg-gray-50 dark:hover:bg-gray-700',
    ]);
@endphp

<tr {{ $attributes->merge(['class' => $rowClasses]) }}>
    {{ $slot }}
</tr>
