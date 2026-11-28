<?php

/*
 * Only what differs from Livewire's defaults (vendor/livewire/livewire/config/livewire.php);
 * Laravel merges the rest in.
 */
return [

    /*
     * Pages change through Livewire.navigate (resources/js/seitenwechsel.js).
     * No progress bar on top: a slow page shows the placeholder of its own
     * kind instead, a fast one simply appears - two indicators at once would
     * be one too many.
     */
    'navigate' => [
        'show_progress_bar' => false,
        'progress_bar_color' => '#2299dd',
    ],

];
