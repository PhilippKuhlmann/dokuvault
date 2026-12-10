{{--
    feld: Der Name des Feldes in der Validierung. Ist er angegeben und liegt
    dafür ein Fehler vor, umrandet sich das Feld rot und meldet sich als
    fehlerhaft an Vorleseprogramme.

    Ohne das steht der Fehler nur als kleiner Text darunter, und man muss ihn
    lesen, um zu sehen, welches Feld gemeint ist - bei einem Formular mit zwölf
    Feldern ist das Suchen.

    bag: the error bag, for a form that has its own (see x-input.fehler).
--}}
@props(['disabled' => false, 'feld' => null, 'bag' => 'default'])

@php ($error = \App\Support\FieldError::attributes($errors, $feld, $bag))

<input {{ $disabled ? 'disabled' : '' }}
    {{ $error }}
    {{ $attributes->merge(['class' => 'rounded-lg shadow-xs dark:bg-gray-700 dark:text-gray-100 '.($error->isNotEmpty()
        ? 'border-red-500 dark:border-red-500 focus:border-red-500 focus:ring-red-500'
        : 'border-gray-300 dark:border-gray-700 focus:border-cerulean-500 focus:ring-cerulean-500')]) }}>
