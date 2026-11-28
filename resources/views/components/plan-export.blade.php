{{-- Export of a plan as PNG or PDF (resources/js/alpine/planexport.js). It
     sits inside the element marked data-plan and stays out of the picture. --}}
@props(['title', 'customer'])

<div x-data="planExport(@js($title), @js($customer->name))" data-export-ignore class="flex shrink-0 flex-wrap items-center gap-2 self-start">
    @foreach (['png' => 'PNG', 'pdf' => 'PDF'] as $format => $label)
        <button type="button" x-on:click="{{ $format }}()" x-bind:disabled="busy"
            class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-sm text-gray-700 hover:border-cerulean-400 disabled:cursor-wait disabled:opacity-60 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:border-cerulean-500"
            title="{{ __('Plan als :format herunterladen', ['format' => $label]) }}">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v11m0 0l-4-4m4 4l4-4M5 19h14" />
            </svg>
            {{ $label }}
        </button>
    @endforeach
    <span x-show="busy" x-cloak class="text-xs text-gray-500 dark:text-gray-400">{{ __('wird erstellt …') }}</span>
    <span x-show="failed" x-cloak class="text-xs text-red-600 dark:text-red-400">{{ __('Export fehlgeschlagen.') }}</span>
</div>
