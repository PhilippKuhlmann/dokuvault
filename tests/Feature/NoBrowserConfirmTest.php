<?php

use Symfony\Component\Finder\Finder;

// Questions before deleting are asked in the app's own dialog
// (x-loeschdialog), not in confirm() of the browser: that one is drawn by
// the operating system, carries the domain as its title, knows neither dark
// mode nor the app's font, and shows both buttons alike.

test('keine Rueckfrage ueber den Browser-Dialog', function () {
    $found = [];

    foreach (Finder::create()->files()->in([resource_path('views'), resource_path('js')])->name(['*.blade.php', '*.js']) as $file) {
        // Comments may name it - they explain why it is gone.
        $code = preg_replace(['/\{\{--.*?--\}\}/s', '#//[^\n]*#', '#/\*.*?\*/#s'], '', $file->getContents());

        if (preg_match('/wire:confirm|(?<![\w.])confirm\(|window\.confirm\(/', $code)) {
            $found[] = str_replace('\\', '/', $file->getRelativePathname());
        }
    }

    expect($found)->toBe([], 'Browser confirm() instead of x-loeschdialog: '.implode(', ', $found));
});
