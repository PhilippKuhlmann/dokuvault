{{--
    Das Dateifeld. Der Knopf darin ("Dateien auswählen") traegt die
    Akzentfarbe: grau auf grauem Feld war er im Dunkelmodus kaum zu sehen,
    und er ist das, worauf man klicken soll. file: setzt die Klassen auf den
    Knopf (::file-selector-button), m-0 hebt den negativen Rand auf, den das
    Formular-Plugin ihm mitgibt.

    Finds its error like x-input.field.
--}}
@props(['feld' => null])

@php ($error = \App\Support\FieldError::attributes($errors, $feld ?? ($attributes->wire('model')->value() ?: $attributes->get('name'))))

<input type="file" {{ $error }} {{ $attributes->merge([
    'class' => "block text-sm text-gray-900 border rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-hidden dark:bg-gray-700 dark:placeholder-gray-400 "
        .($error->isNotEmpty() ? 'border-red-500 dark:border-red-500' : 'border-gray-300 dark:border-gray-600')
        ." file:m-0 file:mr-3 file:cursor-pointer file:border-0 file:rounded-l-lg file:bg-cerulean-600 file:px-4 file:py-2.5 file:text-sm file:font-DINPro-bold file:text-white hover:file:bg-cerulean-700 dark:file:bg-cerulean-600 dark:hover:file:bg-cerulean-500"
]) }}>
