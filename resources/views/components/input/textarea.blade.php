@props(['rows' => 3, 'feld' => null])

{{-- Mehrzeilig fuer Werte, die keine Zeile sind: ein SSH-Schluessel steht in
     einem einzeiligen Feld als endloser Strich da, den man nicht pruefen kann.
     font-mono, weil ein falsches Zeichen sonst nicht auffaellt.
     Finds its error like x-input.field. --}}
@php ($error = \App\Support\FieldError::attributes($errors, $feld ?? $attributes->wire('model')->value()))

<textarea rows="{{ $rows }}" spellcheck="false" {{ $error }}
    {{ $attributes->merge(['class' => 'w-full min-w-0 resize-y font-mono text-xs leading-relaxed rounded-lg shadow-xs dark:bg-gray-700 dark:text-gray-100 '.($error->isNotEmpty()
        ? 'border-red-500 dark:border-red-500 focus:border-red-500 focus:ring-red-500'
        : 'border-gray-300 dark:border-gray-700 focus:border-cerulean-500 focus:ring-cerulean-500')]) }}></textarea>
