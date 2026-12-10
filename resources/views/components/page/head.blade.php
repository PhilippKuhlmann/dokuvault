{{--
    The top of a page: title, below it one or two sentences on what the page is
    for. The slot stands on the right: a count, a period, buttons.

    back + back-label: the way to the page above, over the title.
    title and description also work as slots, when they are more than text.
--}}
@props(['title', 'description' => null, 'back' => null, 'backLabel' => null])

<div {{ $attributes->merge(['class' => 'flex flex-wrap items-end justify-between gap-3']) }}>
    <div class="min-w-0">
        @if ($back)
            <a href="{{ $back }}" class="mb-1 inline-block text-sm text-cerulean-600 hover:underline dark:text-cerulean-400">← {{ $backLabel }}</a>
        @endif

        <x-page.title>{{ $title }}</x-page.title>

        @if ($description)
            <p class="mt-1 max-w-3xl text-sm text-gray-500 dark:text-gray-400">{{ $description }}</p>
        @endif
    </div>

    {{ $slot }}
</div>
