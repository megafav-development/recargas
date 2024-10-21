<x-button wire:click="resetApiKey" wire:confirm="¿Estás seguro que quieres regenerar las credenciales para este comercio?">
    <x-loading-spinner></x-loading-spinner>
    {{ __('Reset API Key') }}
</x-button>

