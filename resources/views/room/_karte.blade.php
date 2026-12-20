{{-- A room in the list: what stands in it. Assigned at the device, not here -
     otherwise there were two ways for the same statement. --}}
@php
    // Only kinds the user may list: the names link to those lists.
    $contents = $eintrag->contents()->filter(fn ($entries, $slug) => \Illuminate\Support\Facades\Gate::allows($slug.'_viewAny'));
@endphp
<x-card>
    <x-slot:head>
        <x-show.header can="room_update" editAction="$dispatch('object-edit', { typ: 'room', id: {{ $eintrag->id }} })">
            {{ $eintrag->name }}

            @if (filled($eintrag->floor))
                <span class="text-sm font-normal text-gray-500 dark:text-gray-400">{{ $eintrag->floor }}</span>
            @endif

            <x-slot:kernwerte>
                <x-kernwert :label="__('Standort')" width="w-36" :title="$eintrag->site?->name">{{ $eintrag->site?->name }}</x-kernwert>
                <x-kernwert :label="__('Inhalt')" width="w-36">{{ $contents->flatten(1)->count() ?: '' }}</x-kernwert>
            </x-slot>
        </x-show.header>
    </x-slot>

    <x-slot:body>
        <div class="w-full mb-5 [column-span:all]">
            <div class="mb-1.5 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                {{ __('Steht in diesem Raum') }}
            </div>

            @if ($contents->isEmpty())
                <div class="text-sm text-gray-500 dark:text-gray-400">
                    {{ __('Noch nichts zugeordnet. Der Raum lässt sich am Gerät auswählen.') }}
                </div>
            @else
                <table class="w-full text-sm dark:text-gray-100">
                    @foreach ($contents as $slug => $entries)
                        <tr class="border-b border-gray-100 last:border-0 dark:border-gray-700/50">
                            <td class="w-36 py-1 pr-6 align-top text-gray-500 dark:text-gray-400">
                                {{ __(config('custom.list_titles')[$slug] ?? config('custom.trashables')[$slug][1]) }}
                            </td>
                            <td class="py-1 wrap-anywhere">
                                @foreach ($entries as $entry)
                                    <a href="{{ route($slug.'.index', [$customer, 'highlight' => $entry->id]) }}"
                                        class="text-cerulean-600 hover:text-cerulean-700 hover:underline dark:text-cerulean-400">{{ $entry->activityName() ?: '#'.$entry->id }}</a>{{ $loop->last ? '' : ',' }}
                                @endforeach
                            </td>
                        </tr>
                    @endforeach
                </table>
            @endif
        </div>

        @if (filled($eintrag->note))
            <x-minitextcard :title="__('Notiz')">{{ $eintrag->note }}</x-minitextcard>
        @endif
    </x-slot>

    <x-slot:footer>
        <x-card-footer :entry="$eintrag" />
    </x-slot>
</x-card>
