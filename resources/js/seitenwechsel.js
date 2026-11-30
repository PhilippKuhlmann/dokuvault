/*
 * Changing pages: without a reload, and with a placeholder for a slow one.
 *
 * A link to a page of the app goes through Livewire.navigate: Livewire fetches
 * the page and swaps the body - no white flash, no new start of scripts and
 * styles. If the next page takes longer than a moment, the content area shows
 * a shimmering outline of it - a tree for the plans, rows for a table, cards
 * for a list (resources/views/layouts/_skeletons.blade.php). A fast page just
 * appears.
 *
 * The kind of page comes from the address (kindFor), or from
 * data-skeleton="…" on the link. data-no-skeleton leaves a link alone -
 * it loads the classic way. So does everything kindFor knows as no page:
 * downloads, files, the remote-access hand-over.
 */

/**
 * Below this the page is there before a placeholder would be worth it. At
 * 150 ms it flashed up on a fast line for the blink before the page came.
 */
const DELAY_MS = 400;

/** A download or a link to another program never unloads the page: the placeholder goes again. */
const GIVE_UP_MS = 20000;

/** Settings pages of the admin area: a form, not a list. */
const ADMIN_FORMS = ['general', 'security', 'mail', 'directory', 'setting', 'retention', 'notifications', 'agents', 'backup', 'log-retention', 'protokoll-historie'];

/**
 * Which placeholder fits an address - null for anything that is no page:
 * downloads, files, images, the remote-access hand-over to another program.
 */
export function kindFor(path) {
    const p = path.replace(/\/+$/, '') || '/';
    const seg = p.split('/').filter(Boolean);
    const last = seg[seg.length - 1];

    if (/\/(download|pdf)(\/|$)|\.(exe|sh|zip|pdf|png)$|\/ad-script$|^\/(remote|logo)\/|-image\//.test(p)) {
        return null;
    }
    if (seg.length === 0) {
        return 'dashboard';
    }
    if (seg[0] === 'admin') {
        if (seg.length === 1) return 'dashboard';
        if (seg[1] === 'stats' || seg[1] === 'api-load') return 'chart';
        if (last === 'create' || last === 'edit' || ADMIN_FORMS.includes(seg[1])) return 'form';
        return 'table';
    }
    if (['search', 'remotesearch'].includes(seg[0]) || p === '/customer/search') return 'search';
    if (seg[0] === 'profile') return 'form';
    if (['changelog', 'login', 'setup'].includes(seg[0])) return 'page';

    // A customer: /{customer}/...
    if (seg.length === 1) return 'dashboard';
    const area = seg[1];
    if (area === 'file' && seg.length > 2) return null;
    if (area === 'server-map' || area === 'network-map') return 'plan';
    if (area === 'rack' && seg.length === 2) return 'rack';
    if (last === 'create' || last === 'edit' || last === 'settings' || ['wizard', 'assistent'].includes(area)) return 'form';
    if (['ip-plan', 'file', 'trash', 'checklists', 'agent'].includes(area)) return 'table';
    if (seg.length === 2) return 'cards';

    return 'page';
}

let timer = null;
let overlay = null;

function clear() {
    clearTimeout(timer);
    timer = null;
    overlay?.remove();
    overlay = null;
    document.querySelector('main')?.removeAttribute('aria-busy');
}

function show(kind) {
    const template = document.querySelector(`template[data-skeleton="${kind}"]`) || document.querySelector('template[data-skeleton="page"]');
    const main = document.querySelector('main');
    if (!template || !main) {
        return;
    }

    // Exactly over the content area: right of the menu (folded or not), below the top bar.
    const top = document.querySelector('body > nav')?.getBoundingClientRect().bottom ?? 0;
    const left = Math.max(0, main.getBoundingClientRect().left);

    overlay = document.createElement('div');
    overlay.className = 'skeleton-overlay fixed right-0 bottom-0 z-30 overflow-hidden bg-gray-100 p-3 sm:p-5 dark:bg-gray-900';
    overlay.style.top = `${top}px`;
    overlay.style.left = `${left}px`;
    overlay.setAttribute('role', 'status');
    overlay.setAttribute('aria-live', 'polite');

    const label = document.createElement('span');
    label.className = 'sr-only';
    label.textContent = document.querySelector('[data-skeleton-label]')?.textContent ?? '';
    overlay.append(label, template.content.cloneNode(true));

    document.body.appendChild(overlay);
    main.setAttribute('aria-busy', 'true');

    timer = setTimeout(clear, GIVE_UP_MS);
}

document.addEventListener('click', (event) => {
    // Something else took the click (Alpine, Livewire, a menu), or the
    // link opens elsewhere: a new tab, a download.
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
        return;
    }
    const link = event.target.closest('a[href]');
    if (!link || link.hasAttribute('download') || 'noSkeleton' in link.dataset || (link.target && link.target !== '_self')) {
        return;
    }

    const url = new URL(link.href, location.href);
    if (url.origin !== location.origin || !['http:', 'https:'].includes(url.protocol)) {
        return;
    }
    // A jump within the page (#anchor) loads nothing.
    if (url.pathname === location.pathname && url.search === location.search) {
        return;
    }

    // Decoded as the server reads it: "/kunde/fil%65/1" is the file "/kunde/file/1",
    // and a file swapped in as a page would run its scripts.
    let path;
    try {
        path = decodeURIComponent(url.pathname);
    } catch {
        return;
    }
    const kind = link.dataset.skeleton || kindFor(path);
    if (!kind) {
        return;
    }

    clear();
    timer = setTimeout(() => show(kind), DELAY_MS);

    if (window.Livewire?.navigate) {
        event.preventDefault();
        window.Livewire.navigate(url.href);
    }
});

// The new page is there: its body replaced the placeholder; the timer goes too.
document.addEventListener('livewire:navigated', () => clear());

// Back to a page from the browser's cache: it comes as it was left, placeholder and all.
addEventListener('pageshow', (event) => {
    if (event.persisted) {
        clear();
    }
});

// Esc stops loading in most browsers - the placeholder goes with it.
addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && overlay) {
        clear();
    }
});
