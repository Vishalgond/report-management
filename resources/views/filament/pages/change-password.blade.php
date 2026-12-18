<x-filament-panels::page.simple>
    {{ $this->form }}
    <x-filament::button wire:click="submit">
        {{__('Update Password')}}
    </x-filament::button> 
</x-filament-panels::page.simple>