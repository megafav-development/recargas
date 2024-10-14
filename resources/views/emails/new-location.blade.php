<x-mail::layout>
{{-- Header --}}
<x-slot:header>
    <tr>
        <td class="header">
            Recargas
        </td>
    </tr>
</x-slot:header>

@if (! empty($greeting))
# {{ $greeting }}
@else
    @lang('Hello!')
@endif

{{-- Intro Lines --}}
@foreach ($introLines as $line)
{{ $line }}

@endforeach

{{-- Outro Lines --}}
@foreach ($outroLines as $line)
{{ $line }}
@endforeach

@lang('Regards'),<br>
    Recargas

{{-- Footer --}}
<x-slot:footer>
<x-mail::footer>
</x-mail::footer>
</x-slot:footer>

</x-mail::layout>


