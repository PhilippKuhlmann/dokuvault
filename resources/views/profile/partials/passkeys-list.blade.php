{{-- The own passkeys, always visible in their card. Removing takes a way in away - no question asked. --}}
@if ($user->passwordAloneRefused())
    <p class="mb-3 rounded-md bg-amber-50 px-3 py-2 text-sm text-amber-900 dark:bg-amber-900/20 dark:text-amber-200" role="status">
        {{ __('Ihr Administrator verlangt die zweite Stufe, und Ihr Passkey erfüllt sie. Mit dem Kennwort allein kommen Sie deshalb nicht mehr herein – auch nicht in der App. Für die App richten Sie zusätzlich den Einmalcode ein.') }}
    </p>
@endif

<ul class="divide-y divide-chathams-blue-100 dark:divide-gray-700">
    @foreach ($passkeys as $passkey)
        <li class="flex items-center gap-3 py-2.5">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-md bg-cerulean-50 text-cerulean-700 dark:bg-cerulean-900/40 dark:text-cerulean-300" aria-hidden="true">
                <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 11v4M8 12a4 4 0 0 1 8 0v2a8 8 0 0 1-1 4M5 10a7 7 0 0 1 14 0v3M9 20c1-1.5 1.5-3 1.5-5" /></svg>
            </span>
            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-medium text-gray-900 dark:text-gray-100">{{ $passkey->name }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    {{ $passkey->last_used_at
                        ? __('Zuletzt benutzt :zeit', ['zeit' => $passkey->last_used_at->translatedFormat('d.m.Y, H:i')])
                        : __('Angelegt :zeit, noch nie benutzt', ['zeit' => $passkey->created_at->translatedFormat('d.m.Y')]) }}
                </p>
            </div>
            <form method="post" action="{{ route('passkeys.destroy', $passkey) }}" class="shrink-0">
                @csrf
                @method('delete')
                <button type="submit" aria-label="{{ __('Passkey „:name“ entfernen', ['name' => $passkey->name]) }}" title="{{ __('Entfernen') }}"
                    class="grid h-8 w-8 place-items-center rounded-md text-gray-400 transition-colors hover:bg-red-50 hover:text-red-600
                           focus-visible:outline-2 focus-visible:outline-cerulean-500 dark:text-gray-500 dark:hover:bg-red-900/30 dark:hover:text-red-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" /></svg>
                </button>
            </form>
        </li>
    @endforeach
</ul>
