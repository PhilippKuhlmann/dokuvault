{{-- Devices in the plan: linked to the card in their list where the user may
     see that list (see IpPlanController::deviceEntry). Without a link only the
     name. All on one line so no whitespace lands before the separator.
     imPool: a fixed address inside the DHCP range - listed with the range, but
     marked, because it may be a conflict. --}}
@foreach ($geraete as $geraet)@if ($geraet['url'])<a href="{{ $geraet['url'] }}" class="underline decoration-gray-300 underline-offset-2 transition-colors hover:text-cerulean-600 hover:decoration-cerulean-400 dark:decoration-gray-600 dark:hover:text-cerulean-400">{{ $geraet['name'] }}</a>@else{{ $geraet['name'] }}@endif@if ($geraet['imPool'] ?? false)<span class="ml-1 rounded bg-amber-50 px-1 py-0.5 text-[10px] font-semibold text-amber-700 dark:bg-amber-900/30 dark:text-amber-400" title="{{ __('Feste Adresse im DHCP-Bereich. Kam sie per DHCP, an der Adresse „per DHCP“ setzen; sonst droht ein Adresskonflikt.') }}">{{ __('fest im DHCP-Bereich') }}</span>@endif{{ $loop->last ? '' : $trenner }}@endforeach
