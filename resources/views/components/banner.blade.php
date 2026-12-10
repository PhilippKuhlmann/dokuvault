{{--
    A message across the page or above a form: something failed, worked, or
    needs attention. The sign in front carries the difference as well, not the
    colour alone.

    Not for the question before deleting (x-loeschdialog) and not for the
    message at one field (x-input.fehler).
--}}
@props(['tone' => 'error'])

@php
    $tones = [
        'error' => 'border-red-200 bg-red-50 text-red-700 dark:border-red-900 dark:bg-red-950 dark:text-red-300',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-900 dark:bg-amber-950 dark:text-amber-200',
        'success' => 'border-green-200 bg-green-50 text-green-800 dark:border-green-900 dark:bg-green-950 dark:text-green-300',
    ];
@endphp

{{-- alert interrupts the screen reader, status waits its turn. --}}
<div {{ $attributes->merge(['role' => $tone === 'error' ? 'alert' : 'status', 'class' => 'flex items-start gap-2 rounded-lg border px-3 py-2 text-sm '.$tones[$tone]]) }}>
    <svg class="mt-0.5 h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
        @if ($tone === 'success')
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.7-9.3a1 1 0 00-1.4-1.4L9 10.58 7.7 9.3a1 1 0 00-1.4 1.4l2 2a1 1 0 001.4 0l4-4z" clip-rule="evenodd" />
        @else
            <path fill-rule="evenodd" d="M18 10A8 8 0 11 2 10a8 8 0 0116 0zm-9-4a1 1 0 012 0v5a1 1 0 01-2 0V6zm1 9a1.25 1.25 0 110-2.5 1.25 1.25 0 010 2.5z" clip-rule="evenodd" />
        @endif
    </svg>
    <div class="min-w-0 flex-1">{{ $slot }}</div>
</div>
