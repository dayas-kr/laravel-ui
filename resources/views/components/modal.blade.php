@props([
    'id' => 'modal-' . uniqid(),
    'size' => 'md',
    'backdrop' => true,
    'keyboard' => true,
])

@php
$sizeClasses = [
    'xs' => 'max-w-xs',
    'sm' => 'max-w-sm',
    'md' => 'max-w-md',
    'lg' => 'max-w-lg',
    'xl' => 'max-w-xl',
    '2xl' => 'max-w-2xl',
    '3xl' => 'max-w-3xl',
    '4xl' => 'max-w-4xl',
    '5xl' => 'max-w-5xl',
    'full' => 'max-w-full',
];

$modalSize = $sizeClasses[$size] ?? $sizeClasses['md'];
@endphp

<div 
    id="{{ $id }}" 
    class="ui-modal fixed inset-0 z-50 hidden overflow-y-auto overflow-x-hidden"
    data-ui-modal
    data-backdrop="{{ $backdrop ? 'true' : 'false' }}"
    data-keyboard="{{ $keyboard ? 'true' : 'false' }}"
    {{ $attributes->except(['size', 'backdrop', 'keyboard']) }}
>
    <!-- Backdrop -->
    <div class="ui-modal-backdrop fixed inset-0 bg-black bg-opacity-50 transition-opacity"></div>
    
    <!-- Modal Container -->
    <div class="flex items-center justify-center min-h-screen px-4 py-6">
        <div class="ui-modal-content bg-white rounded-lg shadow-xl transform transition-all {{ $modalSize }} w-full">
            {{ $slot }}
        </div>
    </div>
</div>
