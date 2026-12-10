{{-- A settings page in the public demo: shown, but nothing can be changed
     (BlockInDemo, LockedInDemo). Outside the demo just the content. --}}
@if (config('app.demo'))
    <x-banner tone="warning" class="max-w-3xl">
        {{ __('In der Demo nur zum Ansehen – diese Einstellungen gelten für alle Besucher.') }}
    </x-banner>
    <fieldset disabled {{ $attributes->merge(['class' => 'min-w-0']) }}>
        {{ $slot }}
    </fieldset>
@else
    {{ $slot }}
@endif
