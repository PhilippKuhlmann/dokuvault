<?php

namespace App\Support;

/**
 * What a model class is called on the screen - for the log and the
 * statistics, which know their entries only by class.
 */
class ObjectTypeLabel
{
    public static function for(?string $class): string
    {
        $label = collect(config('custom.trashables'))->first(fn (array $entry) => $entry[0] === $class)[1]
            ?? config('custom.activity_types')[$class]
            ?? class_basename((string) $class);

        return __($label);
    }
}
