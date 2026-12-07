<?php

namespace App\Support;

use App\Models\Customer;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use DOMElement;
use Dompdf\Canvas;
use Dompdf\FontMetrics;
use Dompdf\Frame;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

/**
 * The customer documentation as a PDF - the sheet with contents, running
 * head and page numbers.
 *
 * One place for it: the PDF job (Kunde › PDF) and the customer export
 * (ADR-0013), which lays the same document into its archive.
 *
 * Expensive: 370 MB and 15 seconds were measured for a large customer. It
 * belongs in a background job or on the console, never in a web request.
 */
final class CustomerPdf
{
    /**
     * @param  User|null  $owner  whose rights decide what the sheet shows -
     *                            every section checks the viewAny right of
     *                            this user (components/pdf/section); without
     *                            one the sections stay empty
     */
    public function render(Customer $customer, ?User $owner): string
    {
        // The rack front views are SVG. DomPDF renders them only from an
        // image file inside its chroot, hence a short-lived folder - which
        // also goes away when rendering fails.
        $svgDir = storage_path('app/pdf-svg/'.Str::uuid());
        File::ensureDirectoryExists($svgDir);

        View::share('pdfOwner', $owner);

        try {
            // Rendered twice. Which page a section begins on is only known
            // once everything before it has been laid out, so the first pass
            // runs without a contents and the second one carries the numbers
            // it found.
            //
            // Those numbers do not count the front matter: page 1 is the one
            // the first section starts on, which is also what makes this
            // work in two passes. The contents pushes cover and sections
            // apart by its own length, but it pushes the front matter along
            // with it - so a section's number does not move. The loop checks
            // that anyway and renders once more if it ever did.
            $toc = [];
            $pdf = '';

            for ($lauf = 0; $lauf < 3; $lauf++) {
                [$pdf, $marken] = $this->sheet($customer, $svgDir, $toc);

                $vorspann = $this->vorspann($marken);
                $neu = [];

                foreach ($marken as $marke) {
                    $neu[] = ['kind' => $marke['kind'], 'title' => $marke['title'], 'page' => $marke['page'] - $vorspann];
                }

                // $pdf was rendered from $toc, and $neu says where the
                // sections really are. Equal means the sheet is telling the
                // truth about itself.
                if ($neu === $toc) {
                    break;
                }

                $toc = $neu;
            }

            return $pdf;
        } finally {
            File::deleteDirectory($svgDir);
            View::share('pdfOwner', null);
        }
    }

    /**
     * Renders the sheet once and says where its chapters and sections ended up.
     *
     * While rendering, DomPDF reports every frame it puts on the page. The
     * headings carry data-toc-chapter and data-toc, so their page number can
     * be read off the canvas - there is no other way round it, a heading's
     * page is only decided once everything before it has been laid out.
     *
     * @param  list<array{kind: string, title: string, page: int}>  $toc
     * @return array{0: string, 1: array<string, array{kind: string, title: string, page: int}>}
     */
    private function sheet(Customer $customer, string $svgDir, array $toc): array
    {
        $marken = [];

        $pdf = Pdf::loadView('pdf.customer', [
            'customer' => $customer,
            'svgDir' => $svgDir,
            'toc' => $toc,
        ]);

        $pdf->getDomPDF()->setCallbacks([
            [
                'event' => 'begin_frame',
                'f' => function (Frame $frame, Canvas $canvas) use (&$marken) {
                    $node = $frame->get_node();

                    if (! $node instanceof DOMElement) {
                        return;
                    }

                    foreach (['chapter' => 'data-toc-chapter', 'section' => 'data-toc'] as $art => $merkmal) {
                        if ($node->hasAttribute($merkmal)) {
                            $titel = $node->getAttribute($merkmal);

                            // The first appearance counts: a heading split
                            // across a page break would otherwise report the
                            // second page. The key keeps the order of the
                            // sheet, which the contents and the running head
                            // both rely on.
                            $marken[$art.'|'.$titel] ??= [
                                'kind' => $art,
                                'title' => $titel,
                                'page' => $canvas->get_page_number(),
                            ];
                        }
                    }
                },
            ],
            [
                'event' => 'end_document',
                'f' => function (int $nr, int $gesamt, Canvas $canvas, FontMetrics $fontMetrics) use (&$marken, $customer) {
                    $this->kopfUndFuss($nr, $gesamt, $canvas, $fontMetrics, $marken, $customer->name, $this->vorspann($marken));
                },
            ],
        ]);

        return [$pdf->output(), $marken];
    }

    /**
     * Pages before the first section: cover and table of contents.
     *
     * They carry neither head nor foot and do not count towards the page
     * number - page 1 is the one the first chapter begins on.
     *
     * @param  array<string, array{kind: string, title: string, page: int}>  $marken
     */
    private function vorspann(array $marken): int
    {
        return $marken === [] ? 1 : min(array_column($marken, 'page')) - 1;
    }

    /**
     * Draws the running head and the foot of one page.
     *
     * Both sit outside the text flow, on the canvas - which is why the body
     * keeps a wider margin at the top and bottom than at the sides. The head
     * names chapter and section: with nine servers over three pages, the
     * heading itself is only on the first of them.
     *
     * @param  array<string, array{kind: string, title: string, page: int}>  $marken  in Reihenfolge des Blattes
     */
    private function kopfUndFuss(int $nr, int $gesamt, Canvas $canvas, FontMetrics $fontMetrics, array $marken, string $kunde, int $vorspann): void
    {
        if ($nr <= $vorspann) {
            return;
        }

        $schrift = $fontMetrics->getFont('Space Grotesk', 'normal') ?: $fontMetrics->getFont('sans-serif');
        $breite = $canvas->get_width();
        $hoehe = $canvas->get_height();
        $rand = 28.35;                  // 10mm, derselbe Seitenrand wie im Blatt
        $grau = [0.61, 0.64, 0.69];     // gray-400
        $linie = [0.90, 0.91, 0.92];    // gray-200
        $groesse = 8.5;

        // What the head names is what stands at the TOP of the page, where
        // the eye lands: the last heading that began before it. A heading
        // halfway down this page does not count - the reader is still looking
        // at what is above it. Only a page whose first heading starts on it
        // takes that one.
        $laufend = [];

        foreach ($marken as $marke) {
            if ($marke['page'] < $nr) {
                $laufend[$marke['kind']] = $marke['title'];
            }
        }

        // Die erste Inhaltsseite hat nichts ueber sich: dort nimmt jede Ebene
        // das, was auf ihr beginnt.
        foreach (['chapter', 'section'] as $art) {
            if (! isset($laufend[$art])) {
                foreach ($marken as $marke) {
                    if ($marke['kind'] === $art && $marke['page'] === $nr) {
                        $laufend[$art] = $marke['title'];
                        break;
                    }
                }
            }
        }

        $kopf = implode(' · ', array_filter([$laufend['chapter'] ?? '', $laufend['section'] ?? '']));

        if ($kopf !== '') {
            $canvas->text($rand, $rand + 2, $kopf, $schrift, $groesse, $grau);
        }

        $canvas->line($rand, $rand + 16, $breite - $rand, $rand + 16, $linie, 0.5);

        $fuss = $hoehe - $rand - 4;
        $canvas->line($rand, $fuss - 8, $breite - $rand, $fuss - 8, $linie, 0.5);
        $canvas->text($rand, $fuss, $kunde.' · '.__('Dokumentation'), $schrift, $groesse, $grau);

        $zahl = __('Seite :nr von :gesamt', ['nr' => $nr - $vorspann, 'gesamt' => $gesamt - $vorspann]);
        $canvas->text($breite - $rand - $fontMetrics->getTextWidth($zahl, $schrift, $groesse), $fuss, $zahl, $schrift, $groesse, $grau);
    }
}
