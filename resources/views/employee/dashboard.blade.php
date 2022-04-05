<x-employee-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                @livewire('employee.live-orders')
            </div>
        </div>
    </div>
</x-employee-layout>
<audio id="audiotag1" src="{{ asset('notification_sound.mp3') }}" preload="auto"></audio>

<script>
    window.addEventListener('notification_sound', event => {
        let audio = document.getElementById('audiotag1');
        audio.volume = 0.2;
        audio.play();

    });
</script>
