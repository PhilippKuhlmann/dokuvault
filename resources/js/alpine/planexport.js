/*
 * Server plan and network map as PNG or PDF, made in the browser.
 *
 * The plans are HTML trees in flex boxes - DomPDF cannot lay those out, and
 * a headless browser on the server would be far too heavy for a small VM.
 * So the page photographs itself (html-to-image) exactly as it looks, in
 * the light theme, and jsPDF puts one site per page. Both libraries are only
 * loaded on the first click.
 *
 * The page marks what is exported:
 *   data-plan                  the whole plan (PNG)
 *   data-plan-site="Hamburg"   one site; each becomes a page of the PDF
 *   data-plan-empty            a site with nothing documented: no page
 *   data-export-ignore         buttons and switches that stay out
 */

const today = () => new Date().toISOString().slice(0, 10);

/** Pixels per screen pixel in the photo: sharp when zoomed in. */
const PIXEL_RATIO = 2;

/**
 * Largest size on paper, in millimetres per photo pixel: 60 % of the screen
 * (96 px per inch), so text comes out at about 6 pt. A wide site shrinks
 * further to fit A4; a narrow one no longer fills the page - at full screen
 * size its text stood two and a half times as big as on the page after it.
 */
const PAPER_MM = (0.6 * 25.4) / 96 / PIXEL_RATIO;

/** Windows and macOS refuse some characters in file names. */
const fileName = (...parts) => parts.filter(Boolean).join(' ').replace(/[\\/:*?"<>|]+/g, '-');

/**
 * A PNG of the element, as wide as its content (the plans scroll sideways on
 * screen) and always light - a plan is printed or sent on, not looked at in
 * the dark.
 */
async function photograph(element) {
    const { toPng } = await import('html-to-image');
    const root = document.documentElement;
    const dark = root.classList.contains('dark');
    const restore = [];
    const set = (el, property, value) => {
        restore.push([el, property, el.style.getPropertyValue(property)]);
        el.style.setProperty(property, value);
    };

    // Colours fade over (transition-colors): photographed mid-fade, the
    // cards came out half dark. Off while the picture is taken.
    const still = document.createElement('style');
    still.textContent = '*, *::before, *::after { transition: none !important; animation: none !important; }';
    document.head.appendChild(still);

    if (dark) {
        root.classList.remove('dark');
    }
    set(element, 'width', 'max-content');
    element.querySelectorAll('.overflow-x-auto').forEach((el) => set(el, 'overflow', 'visible'));

    try {
        // Two frames: the browser lays out the light theme and the new width first.
        await new Promise((resolve) => requestAnimationFrame(() => requestAnimationFrame(resolve)));

        return await toPng(element, {
            pixelRatio: PIXEL_RATIO,
            backgroundColor: '#ffffff',
            filter: (node) => !(node.dataset && 'exportIgnore' in node.dataset),
        });
    } finally {
        restore.reverse().forEach(([el, property, value]) => (value ? el.style.setProperty(property, value) : el.style.removeProperty(property)));
        if (dark) {
            root.classList.add('dark');
        }
        still.remove();
    }
}

function imageSize(dataUrl) {
    return new Promise((resolve, reject) => {
        const image = new Image();
        image.onload = () => resolve({ width: image.naturalWidth, height: image.naturalHeight });
        image.onerror = reject;
        image.src = dataUrl;
    });
}

function download(dataUrl, name) {
    const link = document.createElement('a');
    link.href = dataUrl;
    link.download = name;
    document.body.appendChild(link);
    link.click();
    link.remove();
}

export function planExportRegistrieren(Alpine) {
    // title: "Serverplan"; customer: the customer's name - both for the file name and the PDF heading.
    Alpine.data('planExport', (title, customer) => ({
        busy: false,
        failed: false,

        plan() {
            return this.$root.closest('[data-plan]');
        },

        async run(work) {
            if (this.busy) {
                return;
            }
            this.busy = true;
            this.failed = false;
            try {
                await work();
            } catch (error) {
                console.error(error);
                this.failed = true;
            } finally {
                this.busy = false;
            }
        },

        png() {
            return this.run(async () => {
                download(await photograph(this.plan()), `${fileName(title, customer, today())}.png`);
            });
        },

        pdf() {
            return this.run(async () => {
                const { jsPDF } = await import('jspdf');
                // A site with nothing documented gets no page - unless no site has anything.
                const all = [...this.plan().querySelectorAll('[data-plan-site]')];
                const filled = all.filter((site) => !('planEmpty' in site.dataset));
                const sites = filled.length ? filled : all;
                let doc = null;

                for (const site of sites) {
                    const image = await photograph(site);
                    const { width, height } = await imageSize(image);
                    const orientation = width >= height ? 'landscape' : 'portrait';

                    if (doc) {
                        doc.addPage('a4', orientation);
                    } else {
                        doc = new jsPDF({ orientation, unit: 'mm', format: 'a4' });
                    }

                    const pageWidth = doc.internal.pageSize.getWidth();
                    const pageHeight = doc.internal.pageSize.getHeight();
                    const margin = 10;
                    const top = 18;

                    doc.setFont('helvetica', 'bold');
                    doc.setFontSize(12);
                    doc.text(`${title} – ${customer}`, margin, 12);
                    doc.setFont('helvetica', 'normal');
                    doc.setFontSize(9);
                    doc.text(`${site.dataset.planSite} · ${new Date().toLocaleDateString('de-DE')}`, pageWidth - margin, 12, { align: 'right' });

                    // Shrunk to fit the page, never above PAPER_MM.
                    const scale = Math.min((pageWidth - 2 * margin) / width, (pageHeight - top - margin) / height, PAPER_MM);
                    doc.addImage(image, 'PNG', margin, top, width * scale, height * scale, undefined, 'FAST');
                }

                if (doc) {
                    // Through the same link as the PNG instead of doc.save():
                    // one way to download, and the blob address is let go after.
                    const url = URL.createObjectURL(doc.output('blob'));
                    download(url, `${fileName(title, customer, today())}.pdf`);
                    setTimeout(() => URL.revokeObjectURL(url), 60000);
                }
            });
        },
    }));
}
