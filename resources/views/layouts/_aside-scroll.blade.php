{{-- The side menu is longer than most screens. Every click loads a new
     page, and the menu stood at the top again - an entry chosen further down
     jumped out of sight. So its scroll position is kept for the tab, and the
     open entry is brought into view when one comes from elsewhere. Inline
     right after the menu: it runs before the first paint, nothing moves. --}}
<script nonce="{{ $cspNonce ?? '' }}">
    (() => {
        const box = document.querySelector('#logo-sidebar [data-aside-scroll]');
        if (!box) {
            return;
        }
        try {
            box.scrollTop = parseInt(sessionStorage.getItem('aside-scroll') || '0', 10) || 0;
        } catch (e) { /* ignore */ }

        const active = box.querySelector('[aria-current="page"]');
        if (active) {
            const entry = active.getBoundingClientRect();
            const view = box.getBoundingClientRect();
            if (entry.top < view.top || entry.bottom > view.bottom) {
                box.scrollTop += entry.top - view.top - (view.height - entry.height) / 2;
            }
        }

        addEventListener('pagehide', () => {
            try { sessionStorage.setItem('aside-scroll', String(box.scrollTop)); } catch (e) { /* ignore */ }
        });
    })();
</script>
