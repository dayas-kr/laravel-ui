@props([
    'id' => 'switch-' . uniqid(),
    'checked' => false,
    'disabled' => false,
    'size' => 'md',
    'color' => 'blue',
])

@php
$sizeClasses = [
    'sm' => [
        'track' => 'w-8 h-4',
        'thumb' => 'w-3 h-3',
        'translate' => 'translate-x-4',
    ],
    'md' => [
        'track' => 'w-11 h-6',
        'thumb' => 'w-4 h-4',
        'translate' => 'translate-x-5',
    ],
    'lg' => [
        'track' => 'w-14 h-7',
        'thumb' => 'w-5 h-5',
        'translate' => 'translate-x-7',
    ],
];

$colorClasses = [
    'blue' => 'peer-checked:bg-blue-600 peer-focus:ring-blue-300',
    'green' => 'peer-checked:bg-green-600 peer-focus:ring-green-300',
    'red' => 'peer-checked:bg-red-600 peer-focus:ring-red-300',
    'purple' => 'peer-checked:bg-purple-600 peer-focus:ring-purple-300',
    'yellow' => 'peer-checked:bg-yellow-500 peer-focus:ring-yellow-300',
];

$currentSize = $sizeClasses[$size] ?? $sizeClasses['md'];
$currentColor = $colorClasses[$color] ?? $colorClasses['blue'];
@endphp

<div class="ui-switch-wrapper" data-ui-switch>
    <label for="{{ $id }}" class="inline-flex items-center cursor-pointer {{ $disabled ? 'opacity-50 cursor-not-allowed' : '' }}">
        <div class="relative">
            <input 
                type="checkbox" 
                id="{{ $id }}"
                class="sr-only peer ui-switch-input"
                @checked($checked)
                @disabled($disabled)
                {{ $attributes->except(['class', 'size', 'color']) }}
            >
            <div class="ui-switch-track {{ $currentSize['track'] }} bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 {{ $currentColor }} transition-colors duration-200"></div>
            <div class="ui-switch-thumb {{ $currentSize['thumb'] }} bg-white border border-gray-300 rounded-full transition-transform duration-200 absolute top-0.5 start-0.5 peer-checked:{{ $currentSize['translate'] }} peer-checked:border-white"></div>
        </div>
        @if($slot->isNotEmpty())
            <span class="ms-3 text-sm font-medium text-gray-900 dark:text-gray-300">{{ $slot }}</span>
        @endif
    </label>
</div>
