@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand name="RUTAF" {{ $attributes }}>
        <x-slot name="logo">
            <img src="/favicon.png" class="size-8" alt="RUTAF Logo">
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand name="RUTAF" {{ $attributes }}>
        <x-slot name="logo">
            <img src="/favicon.png" class="size-8" alt="RUTAF Logo">
        </x-slot>
    </flux:brand>
@endif
