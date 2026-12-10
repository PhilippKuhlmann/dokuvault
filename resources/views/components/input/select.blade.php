{{--
    Ein Auswahlfeld. Das native <select> bleibt bestehen und traegt weiterhin
    Name, Wert, Bindung und Fehlerzustand - es wird nur versteckt. Sichtbar ist
    ein Ausloeser mit eigener Liste darunter.

    Warum ueberhaupt: Ab einer gewissen Laenge findet man in einem <select>
    nichts mehr. Das Type-Ahead des Browsers greift nur vom Wortanfang -
    "Windows Server 2022 Standard" war nur ueber "Windows" erreichbar, nicht
    ueber "2022". Ab SCHWELLE Eintraegen erscheint deshalb ein Suchfeld, das an
    beliebiger Stelle sucht. Darunter bleibt es bei der blossen Liste: Bei drei
    Rollen waere ein Suchfeld ein Umweg.

    Das Aussehen ist in beiden Faellen dasselbe - ein Feld mit Suche und eines
    ohne duerfen sich nicht unterscheiden, sonst sieht ein Formular aus zwei
    Bauteilen zusammengesetzt aus.

    Ohne JavaScript bleibt das native <select> uebrig und damit benutzbar.

    Die Liste haengt am Viewport, nicht am Feld: Karten, Modale und Tabellen
    haben eigene Scrollrahmen, und die schneiden ein absolut positioniertes
    Fenster an ihrer Kante ab (overflow-x: auto macht auch overflow-y zu auto).
    position: fixed entkommt jedem Rahmen - dieselbe Loesung wie bei
    x-hovertext.
--}}
@props(['name', 'feld' => null])

@php
    // Der gebundene Eigenschaftsname, etwa 'form.operating_system_id' - leer
    // bei den klassischen Formularen (Adminbereich, Profil, Seitenleiste).
    // Danach richtet sich, woher der angezeigte Wert kommt: bei Livewire aus
    // $wire, sonst aus dem <select> selbst. Aus $wire zu lesen ist dort
    // notwendig, weil ein Modal fuer "Neu" und "Bearbeiten" wiederverwendet
    // wird - Livewire tauscht nur den Inhalt, Alpines init() liefe kein
    // zweites Mal, und der Ausloeser zeigte "bitte waehlen", waehrend laengst
    // ein Wert geladen war.
    $modell = $attributes->wire('model')->value();

    // Finds its error like x-input.field: by the bound property, else by name.
    $error = \App\Support\FieldError::attributes($errors, $feld ?? ($modell ?: $name));
    $fehler = $error->isNotEmpty();

    // Die Klassen der Aufrufstelle mussten bisher nur an eine Stelle, das
    // <select>. Jetzt gibt es zwei, und sie wollen Verschiedenes: Abstand und
    // Breite gehoeren an den Rahmen, damit das Feld im Layout sitzt wie vorher
    // - Schrift und Innenabstand an den Ausloeser, denn der ist das, was man
    // sieht. Ein 'mt-1' am Ausloeser wuerde ihn im Rahmen nach unten schieben,
    // ein 'py-1' am Rahmen die Zeile hoeher machen als gewollt.
    $klassen = preg_split('/\s+/', trim($attributes->get('class') ?? ''), -1, PREG_SPLIT_NO_EMPTY);

    [$rahmenklassen, $ausloeserklassen] = collect($klassen)->partition(
        fn ($k) => (bool) preg_match('/^(sm:|md:|lg:)?(m[trblxy]?-|w-|col-span-|self-|grow|shrink|order-)/', $k)
    );

    // What names the field goes to the trigger: it is what people see and
    // operate, and the <select> is aria-hidden - a label[for], an aria-label
    // or an error there reaches nobody.
    $durchgereicht = $attributes->except(['class', 'id', 'aria-label']);

    // Ohne eigene Masse die bisherigen des <select>.
    $eigeneMasse = $ausloeserklassen->contains(fn ($k) => (bool) preg_match('/^(sm:|md:|lg:)?(p[trblxy]?-|text-(xs|sm|base|lg))/', $k));

    // Ab wie vielen Eintraegen ein Suchfeld erscheint. Zwoelf, weil bis dahin
    // die Liste ohne Scrollen sichtbar bleibt - darunter waere die Suche ein
    // zusaetzlicher Schritt zu nichts.
    //
    // Gezaehlt wird hier und nicht in Alpine, damit es im gerenderten HTML
    // steht: Sonst laesst sich nicht pruefen, welches Feld eine Suche bekommt,
    // und kurze Listen schleppten ein Suchfeld mit, das nie zu sehen ist.
    $mitSuche = substr_count((string) $slot, '<option') > 12;

    // The label as the native select would show it - the selected option,
    // else the first. In the HTML already: the trigger was empty until Alpine
    // filled it in, a line lower, and grew on every page load; the site
    // picker at the top of the side menu pushed the whole menu down with it.
    preg_match_all('/<option\b([^>]*)>(.*?)<\/option>/si', (string) $slot, $optionen, PREG_SET_ORDER);
    $startoption = collect($optionen)->first(fn ($o) => preg_match('/\sselected\b/i', $o[1])) ?? ($optionen[0] ?? null);
    $starttext = $startoption ? trim(html_entity_decode(strip_tags($startoption[2]), ENT_QUOTES | ENT_HTML5)) : '';
@endphp

<div @class(['relative', $rahmenklassen->implode(' ') => $rahmenklassen->isNotEmpty()])
    x-data="auswahlfeld(@js($mitSuche), @js($modell ?: null))"
    x-on:keydown.escape="escapeTaste($event)"
    x-on:click.outside="offen = false"
    x-on:scroll.window.capture="neuPlatzieren()"
    x-on:resize.window="neuPlatzieren()">

    {{-- aria-hidden and tabindex=-1: the trigger is what people operate. The
         focus can still land here - the browser puts it on a required field
         that is empty. Then the list opens instead of the focus going nowhere. --}}
    <select
        x-ref="select"
        name="{{ $name }}"
        aria-hidden="true"
        tabindex="-1"
        x-on:focus="oeffnen()"
        {{ $durchgereicht->merge(['class' => 'sr-only']) }}
    >
        {{ $slot }}
    </select>

    <button type="button"
        {{ $attributes->only(['id', 'aria-label']) }}
        {{ $error }}
        x-ref="ausloeser"
        x-on:click="offen ? schliessen() : oeffnen()"
        x-on:keydown.down.prevent="offen ? bewegen(1) : oeffnen()"
        x-on:keydown.up.prevent="offen ? bewegen(-1) : oeffnen()"
        x-on:keydown.enter.prevent="enterTaste()"
        role="combobox"
        aria-haspopup="listbox"
        x-bind:aria-expanded="offen"
        @class([
            'flex w-full items-center justify-between gap-2 rounded-lg border bg-white text-left shadow-xs dark:bg-gray-800',
            'px-3 py-2 text-base' => ! $eigeneMasse,
            $ausloeserklassen->implode(' ') => $ausloeserklassen->isNotEmpty(),
            'border-red-500 dark:border-red-500 focus:border-red-500 dark:focus:border-red-500 focus:ring-red-500' => $fehler,
            'border-gray-300 dark:border-gray-700 focus:border-cerulean-500 dark:focus:border-cerulean-500 focus:ring-cerulean-500' => ! $fehler,
        ])>
        <span class="truncate" x-text="beschriftung"
            x-bind:class="beschriftung ? 'text-gray-900 dark:text-gray-300' : 'text-gray-500 dark:text-gray-400'">{{ $starttext !== '' ? $starttext : "\u{00A0}" }}</span>
        <svg class="size-4 shrink-0 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
        </svg>
    </button>

    <div x-show="offen" x-cloak
        {{-- Mindestens so breit wie das Feld, aber mitwachsend: In schmalen
             Tabellenspalten braechen lange Namen sonst auf drei Zeilen um.
             Ein natives Select-Popup wird auch breiter als sein Feld. --}}
        x-bind:style="listenStil()"
        {{-- Einen Ton neben der Flaeche darunter: Karten und Modale stehen auf
             bg-white bzw. dark:bg-gray-800. Waere die Liste dieselbe Flaeche,
             trennte sie nur der Schatten. Im Hellen also etwas gedeckter, im
             Dunklen etwas heller - aufgehellt liest sich dort als "darueber". --}}
        class="fixed z-50 w-max max-w-[min(24rem,calc(100vw-2rem))] rounded-lg border border-gray-200 bg-gray-50 shadow-lg dark:border-gray-600 dark:bg-gray-700">

        @if ($mitSuche)
        <input type="search"
            x-ref="suchfeld"
            x-model="suche"
            x-on:input="markiert = gefiltert.length ? 0 : -1"
            x-on:keydown.down.prevent="bewegen(1)"
            x-on:keydown.up.prevent="bewegen(-1)"
            x-on:keydown.enter.prevent="enterImSuchfeld()"
            x-on:keydown.tab="offen = false"
            placeholder="{{ __('Suchen') }}" aria-label="{{ __('Suchen') }}"
            class="w-full rounded-t-lg border-0 border-b border-gray-200 bg-transparent px-3 py-2 text-sm text-gray-900 focus:ring-0 dark:border-gray-600 dark:text-gray-300" />
        @endif

        <ul x-ref="liste" role="listbox" class="max-h-60 overflow-y-auto py-1 text-sm">
            <template x-for="(option, i) in gefiltert" x-bind:key="option.wert">
                <li role="option"
                    x-bind:aria-selected="option.wert === wert"
                    x-bind:data-markiert="i === markiert ? '' : null"
                    x-on:click="waehle(option.wert)"
                    x-on:mouseenter="markiert = i"
                    {{-- gray-600, nicht gray-700: Die Liste steht im Dunklen
                         selbst auf gray-700, die Markierung waere darauf
                         unsichtbar. --}}
                    x-bind:class="i === markiert
                        ? 'bg-cerulean-50 text-cerulean-700 dark:bg-gray-600 dark:text-cerulean-400'
                        : 'text-gray-700 dark:text-gray-300'"
                    class="cursor-pointer px-3 py-1.5"
                    x-text="option.text"></li>
            </template>
            <li x-show="! gefiltert.length" class="px-3 py-2 text-gray-500 dark:text-gray-400">
                {{ __('Nichts gefunden.') }}
            </li>
        </ul>
    </div>
</div>
