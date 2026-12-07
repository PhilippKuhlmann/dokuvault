{{--
    Die Dokumentation als Webseite (ADR-0014): dasselbe Blatt wie im PDF,
    am Bildschirm als Seite auf grauem Grund, beim Drucken ohne Werkzeugleiste.

    Die Regeln darueber sind fuer DomPDF geschrieben: Der body-Rand ist dort
    der Seitenrand jeder Seite. Im Browser uebernimmt das @page, der body
    bekommt beim Drucken keinen eigenen Rand mehr.
--}}
<style>
    @media screen {
        html { background: #e5e7eb; }
        body { max-width: 210mm; margin: 0 auto 32px; padding: 14mm 14mm 18mm; background: #fff; box-shadow: 0 1px 4px rgba(17, 24, 39, .12); }
        /* Das Deckblatt fuellt im PDF eine Seite - am Bildschirm genuegt weniger Luft. */
        .cover { padding-bottom: 10mm; border-bottom: 1px solid #e5e7eb; margin-bottom: 10mm; }
        .cover-eyebrow { margin-top: 120px; }
        .cover-note { margin-top: 90px; }
        .toc { margin-bottom: 10mm; }
        .mono { font-family: ui-monospace, Menlo, Consolas, 'DejaVu Sans Mono', monospace; font-size: 10.5px; }
    }

    /* Kapitel links: fest neben dem Blatt. Ist links neben dem mittig
       stehenden Blatt zu wenig Platz, rueckt das Blatt nach rechts. Unter
       1100 px bleibt nur das Inhaltsverzeichnis im Blatt. */
    .web-nav { display: none; }
    @media screen and (min-width: 1100px) {
        body { margin-left: max(260px, calc(50% - 105mm)); }
        .web-nav {
            display: block; position: fixed; top: 24px; left: max(16px, calc(50% - 105mm - 244px)); width: 220px;
            max-height: calc(100vh - 48px); overflow-y: auto;
            font-family: 'Space Grotesk', system-ui, sans-serif;
        }
        .web-nav-title { font-size: 10px; font-weight: 600; letter-spacing: .9px; text-transform: uppercase; color: #6b7280; margin: 0 0 8px 12px; }
        .web-nav ol { list-style: none; margin: 0; padding: 0; }
        .web-nav a {
            display: block; padding: 6px 12px; border-radius: 8px; border-left: 3px solid transparent;
            font-size: 13px; color: #374151; text-decoration: none;
        }
        .web-nav a:hover { background: #f3f4f6; color: #111827; }
        .web-nav a.active { background: #fff; border-left-color: #1d74d6; color: #1f3d6e; font-weight: 600; box-shadow: 0 1px 2px rgba(17, 24, 39, .08); }
        .web-nav .web-nav-top { margin-top: 10px; font-size: 12px; color: #6b7280; }
    }
    /* Die Sprungmarken landen unter der Werkzeugleiste statt dahinter. */
    @media screen { .chapter { scroll-margin-top: 70px; } }

    @media print {
        @page { size: A4; margin: 15mm 12mm; }
        body { margin: 0; }
        .web-tools, .web-nav { display: none !important; }
        .web-toc { page-break-after: always; }
    }

    .web-toc ol { margin: 0; padding-left: 18px; columns: 2; column-gap: 24px; }
    .web-toc li { padding: 3px 0; font-size: 12px; }
    .web-toc a { color: #1f3d6e; text-decoration: none; }
    .web-toc a:hover { text-decoration: underline; }

    /* Die Werkzeugleiste steht ueber dem Blatt und bleibt beim Rollen oben. */
    .web-tools {
        position: sticky; top: 0; z-index: 10;
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px 16px;
        margin: -14mm -14mm 10mm; padding: 10px 14mm;
        background: #f9fafb; border-bottom: 1px solid #e5e7eb;
        font-family: 'Space Grotesk', system-ui, sans-serif;
    }
    .web-tools .info { font-size: 12px; color: #6b7280; }
    .web-tools .info b { color: #111827; }
    .web-tools .actions { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    .web-tools form { margin: 0; }
    .web-tools a, .web-tools button {
        display: inline-flex; align-items: center; gap: 6px;
        font: 600 13px 'Space Grotesk', system-ui, sans-serif; padding: 7px 14px; border-radius: 8px;
        border: 1px solid #d1d5db; background: #fff; color: #374151; text-decoration: none; cursor: pointer;
    }
    .web-tools a:hover, .web-tools button:hover { background: #f3f4f6; }
    .web-tools .primary { background: #1d74d6; border-color: #1d74d6; color: #fff; }
    .web-tools .primary:hover { background: #185fb0; }
    .web-tools .status {
        display: inline-flex; align-items: center; gap: 8px;
        font: 600 13px 'Space Grotesk', system-ui, sans-serif; padding: 7px 14px; border-radius: 8px;
        background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;
    }
    /* Der Kreis dreht sich, solange der Server am PDF arbeitet. */
    .web-tools .spinner {
        width: 14px; height: 14px; flex: none; border-radius: 50%;
        border: 2px solid #bfdbfe; border-top-color: #1d74d6;
        animation: web-spin .8s linear infinite;
    }
    @keyframes web-spin { to { transform: rotate(360deg); } }
    @media (prefers-reduced-motion: reduce) {
        .web-tools .spinner { animation-duration: 2.4s; }
    }
    .web-tools .error { font-size: 12px; color: #b91c1c; }
</style>
