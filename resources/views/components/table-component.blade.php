@props([
    'striped' => false,
    'hoverable' => false,
    'bordered' => false,
    'sm' => false,
    'responsive' => true,
    'head' => null,
    'body' => null,
])
@php
    $tableClasses = \Illuminate\Support\Arr::toCssClasses([
        'min-w-full divide-y divide-gray-200 dark:divide-gray-700',
        'table-auto' => !$sm,
        'table-sm' => $sm,
        'table-striped' => $striped,
        'table-hoverable' => $hoverable,
        'table-bordered' => $bordered,
    ]);
@endphp
@if ($responsive)
    <div class="overflow-x-auto shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
@endif
<table {{ $attributes->merge(['class' => $tableClasses]) }}>
    @if ($head)
        <thead class="bg-gray-50 dark:bg-gray-900">
            <tr>
                {{ $head }}
            </tr>
        </thead>
    @endif
    @if ($body)
        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
            {{ $body }}
        </tbody>
    @else
        {{ $slot }}
    @endif
</table>
@if ($responsive)
    </div>
@endif
