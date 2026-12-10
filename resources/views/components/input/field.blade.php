{{--
    The plain one-line field. With a validation error it gets a red border and
    tells screen readers so - like x-input.text and x-input.select.

    It finds its error by itself: by the bound property (wire:model), else by
    its name. feld="..." names another key. :feld="false" switches it off where
    the same name stands on the page several times, once per row - the error of
    one row would mark them all.
--}}
@props(['type' => 'text', 'feld' => null])

@php
    $key = $feld ?? ($attributes->wire('model')->value() ?: $attributes->get('name'));
    $error = \App\Support\FieldError::attributes($errors, $key);
@endphp

<input {{ $error }}
    {{ $attributes->merge(['class' => 'rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-300 '.($error->isNotEmpty()
        ? 'border-red-500 dark:border-red-500 focus:border-red-500 dark:focus:border-red-500 focus:ring-red-500 dark:focus:ring-red-500'
        : 'border-gray-300 dark:border-gray-700 focus:border-cerulean-500 dark:focus:border-cerulean-500 focus:ring-cerulean-500 dark:focus:ring-cerulean-600')]) }}
    type="{{ $type }}"
/>
