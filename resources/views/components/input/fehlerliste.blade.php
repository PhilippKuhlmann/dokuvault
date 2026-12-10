{{--
    Above a form that was refused. Without it a form that does not close looks
    like a button that hangs.

    Normally one sentence: what is wrong stands at the fields themselves.
    list: the messages themselves, for forms whose fields show none. Each then
    carries the id its field names (App\Support\FieldError).
--}}
@props(['list' => false])

@if ($errors->any())
    <x-banner {{ $attributes->class(['mb-4' => ! $attributes->has('class')]) }}>
        @if ($list)
            <ul class="space-y-1">
                @foreach ($errors->getBag('default')->messages() as $key => $messages)
                    <li id="{{ \App\Support\FieldError::id($key) }}">{{ implode(' ', $messages) }}</li>
                @endforeach
            </ul>
        @else
            {{ __('Bitte die rot markierten Felder prüfen.') }}
        @endif
    </x-banner>
@endif
