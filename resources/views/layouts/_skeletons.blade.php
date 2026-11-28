{{--
    Placeholders shown while the next page loads (resources/js/seitenwechsel.js):
    one per kind of page, so what appears already looks like what comes - a
    tree for the plans, rows for the tables, cards for the lists. They stand
    over the content area only; menu and top bar stay.

    Plain <template>s: nothing of this is rendered or read until a click asks
    for it. .skeleton-bone (app.css) draws the shimmering blocks.
--}}
@php
    $kopf = '<div class="mb-6 space-y-2"><div class="skeleton-bone h-8 w-56"></div><div class="skeleton-bone h-3 w-96 max-w-full"></div></div>';
@endphp

{{-- Dashboard: a row of tiles, below two panels with lines. --}}
<template data-skeleton="dashboard">
    {!! $kopf !!}
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @for ($i = 0; $i < 4; $i++)
            <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
                <div class="skeleton-bone h-3 w-24"></div>
                <div class="skeleton-bone mt-3 h-7 w-16"></div>
            </div>
        @endfor
    </div>
    <div class="mt-6 grid gap-4 lg:grid-cols-2">
        @for ($i = 0; $i < 2; $i++)
            <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
                <div class="skeleton-bone mb-4 h-4 w-40"></div>
                @for ($j = 0; $j < 5; $j++)
                    <div class="flex items-center gap-3 py-2">
                        <div class="skeleton-bone size-8 rounded-full"></div>
                        <div class="flex-1 space-y-1.5"><div class="skeleton-bone h-3 w-2/3"></div><div class="skeleton-bone h-2.5 w-1/3"></div></div>
                    </div>
                @endfor
            </div>
        @endfor
    </div>
</template>

{{-- Object lists: a search bar, then the folded device cards. --}}
<template data-skeleton="cards">
    {!! $kopf !!}
    <div class="mb-4 flex gap-3">
        <div class="skeleton-bone h-10 flex-1"></div>
        <div class="skeleton-bone h-10 w-28"></div>
    </div>
    <div class="space-y-3">
        @for ($i = 0; $i < 6; $i++)
            <div class="flex items-center gap-4 rounded-xl border border-gray-200 bg-white px-5 py-4 dark:border-gray-700 dark:bg-gray-800">
                <div class="skeleton-bone size-10"></div>
                <div class="flex-1 space-y-2"><div class="skeleton-bone h-4 w-48"></div><div class="skeleton-bone h-3 w-72 max-w-full"></div></div>
                <div class="hidden gap-2 sm:flex"><div class="skeleton-bone h-6 w-20"></div><div class="skeleton-bone h-6 w-24"></div></div>
            </div>
        @endfor
    </div>
</template>

{{-- Server plan and network map: a box on top, branches to the boxes below. --}}
<template data-skeleton="plan">
    {!! $kopf !!}
    <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
        <div class="skeleton-bone mb-6 h-5 w-40"></div>
        <div class="flex flex-col items-center">
            <div class="skeleton-bone h-16 w-56"></div>
            <div class="h-6 w-px bg-gray-300 dark:bg-gray-600"></div>
            <div class="h-px w-[75%] bg-gray-300 dark:bg-gray-600"></div>
            <div class="grid w-full grid-cols-2 gap-6 lg:grid-cols-4">
                @for ($i = 0; $i < 4; $i++)
                    <div @class(['flex flex-col items-center', 'hidden lg:flex' => $i > 1])>
                        <div class="h-6 w-px bg-gray-300 dark:bg-gray-600"></div>
                        <div class="w-full max-w-60 space-y-2 rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                            <div class="skeleton-bone h-4 w-2/3"></div>
                            <div class="skeleton-bone h-3 w-1/2"></div>
                            @for ($j = 0; $j < 3; $j++)
                                <div class="skeleton-bone h-2.5 w-full"></div>
                            @endfor
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </div>
</template>

{{-- Racks: cabinets with their height units. --}}
<template data-skeleton="rack">
    {!! $kopf !!}
    <div class="flex flex-wrap gap-6">
        @for ($i = 0; $i < 3; $i++)
            <div @class(['w-64 rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800', 'hidden md:block' => $i > 0])>
                <div class="skeleton-bone mb-3 h-4 w-32"></div>
                <div class="space-y-1 rounded border border-gray-300 p-2 dark:border-gray-600">
                    @for ($j = 0; $j < 16; $j++)
                        <div @class(['skeleton-bone h-4', 'opacity-40' => $j % 3 === 2])></div>
                    @endfor
                </div>
            </div>
        @endfor
    </div>
</template>

{{-- Tables: IP plan, admin lists, activity log. --}}
<template data-skeleton="table">
    {!! $kopf !!}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
        <div class="flex gap-6 border-b border-gray-200 bg-gray-50 px-5 py-3 dark:border-gray-700 dark:bg-gray-700/40">
            @foreach (['w-24', 'w-32', 'w-20', 'w-28'] as $breite)
                <div class="skeleton-bone h-3 {{ $breite }}"></div>
            @endforeach
        </div>
        @for ($i = 0; $i < 10; $i++)
            <div class="flex items-center gap-6 border-b border-gray-100 px-5 py-3.5 last:border-0 dark:border-gray-700">
                @foreach (['w-24', 'w-32', 'w-20', 'w-28'] as $breite)
                    <div class="skeleton-bone h-3 {{ $breite }}"></div>
                @endforeach
            </div>
        @endfor
    </div>
</template>

{{-- Settings and forms: labels with their fields. --}}
<template data-skeleton="form">
    {!! $kopf !!}
    <div class="max-w-3xl space-y-5 rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
        <div class="skeleton-bone h-5 w-44"></div>
        @for ($i = 0; $i < 5; $i++)
            <div class="space-y-2"><div class="skeleton-bone h-3 w-32"></div><div class="skeleton-bone h-10 w-full max-w-md"></div></div>
        @endfor
        <div class="skeleton-bone h-10 w-32"></div>
    </div>
</template>

{{-- Statistics: tiles and a chart. --}}
<template data-skeleton="chart">
    {!! $kopf !!}
    <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @for ($i = 0; $i < 4; $i++)
            <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800"><div class="skeleton-bone h-3 w-20"></div><div class="skeleton-bone mt-3 h-6 w-14"></div></div>
        @endfor
    </div>
    <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
        <div class="flex h-56 items-end gap-2">
            @foreach ([40, 55, 35, 70, 60, 80, 50, 65, 90, 75, 85, 60, 70, 95] as $hoehe)
                <div class="skeleton-bone flex-1 rounded-b-none" style="height: {{ $hoehe }}%"></div>
            @endforeach
        </div>
    </div>
</template>

{{-- Searches: the field, then hits. --}}
<template data-skeleton="search">
    {!! $kopf !!}
    <div class="skeleton-bone mb-6 h-12 w-full max-w-2xl"></div>
    <div class="max-w-2xl space-y-3">
        @for ($i = 0; $i < 6; $i++)
            <div class="flex items-center gap-3 rounded-lg border border-gray-200 bg-white px-4 py-3 dark:border-gray-700 dark:bg-gray-800">
                <div class="skeleton-bone size-8"></div>
                <div class="flex-1 space-y-1.5"><div class="skeleton-bone h-3.5 w-1/2"></div><div class="skeleton-bone h-2.5 w-1/3"></div></div>
            </div>
        @endfor
    </div>
</template>

{{-- Everything else: a title and two panels. --}}
<template data-skeleton="page">
    {!! $kopf !!}
    @for ($i = 0; $i < 2; $i++)
        <div class="mb-6 space-y-3 rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
            <div class="skeleton-bone h-5 w-48"></div>
            @for ($j = 0; $j < 4; $j++)
                <div @class(['skeleton-bone h-3', 'w-full' => $j < 3, 'w-2/3' => $j === 3])></div>
            @endfor
        </div>
    @endfor
</template>

<span hidden data-skeleton-label>{{ __('Seite wird geladen …') }}</span>
