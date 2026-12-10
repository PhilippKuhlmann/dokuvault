<?php

namespace App\Support;

use Illuminate\Support\ViewErrorBag;
use Illuminate\View\ComponentAttributeBag;
use Livewire\Livewire;

/**
 * Ties a validation message to its field: a screen reader then reads the
 * message together with the field, not only once when it appears.
 *
 * The field and x-input.fehler never meet in the code - both build the same id
 * from the same key, so it is made here and nowhere else.
 */
final class FieldError
{
    /**
     * The id of the message for a key. With the Livewire component in it:
     * the form window holds further components, and "name" exists in several.
     */
    public static function id(string $key, string $bag = 'default'): string
    {
        // false, not null, outside of Livewire.
        $component = Livewire::current();
        $parts = ['error', $component ? $component->getId() : null, $bag === 'default' ? null : $bag, $key];

        return preg_replace('/[^A-Za-z0-9_-]+/', '-', implode('-', array_filter($parts)));
    }

    /**
     * What the field gets while its value is refused - empty without an error.
     * A group of checkboxes takes only the reference: ->only('aria-describedby').
     */
    public static function attributes(ViewErrorBag $errors, string|false|null $key, string $bag = 'default'): ComponentAttributeBag
    {
        return new ComponentAttributeBag($key && self::messages($errors, $key, $bag)
            ? ['aria-invalid' => 'true', 'aria-describedby' => self::id($key, $bag)]
            : []);
    }

    /**
     * The messages of a key and of the entries below it ("kinds.0"): a list
     * is one field to the person filling it in.
     *
     * @return list<string>
     */
    public static function messages(ViewErrorBag $errors, string $key, string $bag = 'default'): array
    {
        $messages = $errors->getBag($bag);

        return collect([$messages->get($key), $messages->get($key.'.*')])->flatten()->filter()->unique()->values()->all();
    }
}
