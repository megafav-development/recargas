<div>
    <x-loading-spinner></x-loading-spinner>

    <form wire:submit.prevent="loadDate()" class="place-content-center">
        <x-input wire:change="loadDate" wire:model="date" id="date" type="date" class="mt-1 block w-1/2 mx-auto"/>
        <h1 class="text-center mt-5 text-2xl" > {{$orders_count}} {{ __("Recharges performed") }} </h1>
    </form>
</div>
