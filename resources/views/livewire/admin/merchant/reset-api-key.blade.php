<x-button wire:click="resetConfirm" >
    <x-loading-spinner></x-loading-spinner>
    {{ __('Reset API Key') }}

    <script>
        window.addEventListener('swal:confirm', event => {
            new swal({
                title: 'Generar nueva clave de API?',
                text: event.detail.text,
                showDenyButton: true,
                reverseButtons: true,
                focusConfirm: false,
                icon: 'warning',
                confirmButtonColor: '#d42a3b',
                denyButtonColor: '#4d92d6',

            })
            .then((result) => {
                if (result.isConfirmed) {
                    window.livewire.emit('resetApiKey');
                }
            });
        });
    </script>

</x-button>

