{{--
    Die Kapitel links neben dem Blatt (ADR-0014): ein Klick springt zum
    Kapitel, das gerade gelesene ist hervorgehoben. Nur am breiten
    Bildschirm - darunter und beim Drucken bleibt das Inhaltsverzeichnis
    im Blatt.

    Steht auch in der heruntergeladenen HTML-Datei - dort ohne Skript (die
    Datei fuehrt nichts aus), die Spruenge gehen auch so. Auf der Seite traegt
    das Skript die Nonce der Content-Security-Policy.

    Erwartet: $chapters (die gewaehlten Kapitel, in der Reihenfolge des Blatts).
--}}
<nav class="web-nav" aria-label="{{ __('Kapitel') }}">
    <div class="web-nav-title">{{ __('Kapitel') }}</div>
    <ol>
        @foreach ($chapters as $schluessel)
            <li><a href="#kapitel-{{ $schluessel }}" data-kapitel="{{ $schluessel }}">{{ __(\App\Support\CustomerPdf::CHAPTERS[$schluessel]) }}</a></li>
        @endforeach
    </ol>
    <a class="web-nav-top" href="#">↑ {{ __('Zum Anfang') }}</a>
</nav>

@if ($page['tools'] ?? false)
<script nonce="{{ $cspNonce ?? '' }}">
    (() => {
        const links = [...document.querySelectorAll('.web-nav a[data-kapitel]')];

        const markieren = () => {
            // The chapter whose heading last passed the upper third of the window.
            let aktiv = null;
            for (const link of links) {
                const ziel = document.getElementById('kapitel-' + link.dataset.kapitel);
                if (ziel && ziel.getBoundingClientRect().top < window.innerHeight / 3) {
                    aktiv = link;
                }
            }
            links.forEach((link) => link.classList.toggle('active', link === aktiv));
        };

        document.addEventListener('scroll', markieren, { passive: true });
        document.addEventListener('DOMContentLoaded', markieren);
    })();
</script>
@endif
