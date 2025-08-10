@props([
    'variant' => 'default',
    'padding' => 'md',
    'shadow' => 'md',
])

@php
$baseClasses = 'ui-card bg-white rounded-lg border';

$variantClasses = [
    'default' => 'border-gray-200',
    'elevated' => 'border-gray-200 bg-white',
    'outlined' => 'border-2 border-gray-300',
    'ghost' => 'border-transparent bg-gray-50',
];

$paddingClasses = [
    'none' => 'p-0',
    'sm' => 'p-3',
    'md' => 'p-6',
    'lg' => 'p-8',
];

$shadowClasses = [
    'none' => 'shadow-none',
    'sm' => 'shadow-sm',
    'md' => 'shadow-md',
    'lg' => 'shadow-lg',
    'xl' => 'shadow-xl',
];

$classes = $baseClasses . ' ' . 
           ($variantClasses[$variant] ?? $variantClasses['default']) . ' ' . 
           ($paddingClasses[$padding] ?? $paddingClasses['md']) . ' ' . 
           ($shadowClasses[$shadow] ?? $shadowClasses['md']);
@endphp

<div {{ $attributes->merge(['class' => $classes]) }} data-ui-card>
    {{ $slot }}
</div>
