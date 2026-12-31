<script>
    (() => {
        if (window.__fmTopbarSearchBound) {
            return;
        }

        window.__fmTopbarSearchBound = true;

        const root = document.documentElement;
        const OPEN_CLASS = 'fm-topbar-search-open';
        const isMobile = () => window.innerWidth < 1024;

        const syncTriggerState = (open) => {
            document.querySelectorAll('[data-fm-search-open]').forEach((btn) => {
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        };

        const openSearch = () => {
            if (! isMobile()) {
                return;
            }

            root.classList.add(OPEN_CLASS);
            syncTriggerState(true);

            window.requestAnimationFrame(() => {
                const input = document.querySelector('.fi-topbar .fi-global-search-field input');

                if (input && typeof input.focus === 'function') {
                    input.focus();
                }
            });
        };

        const closeSearch = ({ restoreFocus = false } = {}) => {
            if (! root.classList.contains(OPEN_CLASS)) {
                return;
            }

            root.classList.remove(OPEN_CLASS);
            syncTriggerState(false);

            const input = document.querySelector('.fi-topbar .fi-global-search-field input');

            if (input && document.activeElement === input) {
                input.blur();
            }

            if (restoreFocus) {
                const trigger = document.querySelector('.fi-topbar [data-fm-search-open]');

                if (trigger && typeof trigger.focus === 'function') {
                    trigger.focus();
                }
            }
        };

        document.addEventListener('click', (event) => {
            const target = event.target;

            if (! (target instanceof Element)) {
                return;
            }

            if (target.closest('[data-fm-search-open]')) {
                event.preventDefault();
                openSearch();

                return;
            }

            if (target.closest('[data-fm-search-close]')) {
                event.preventDefault();
                closeSearch({ restoreFocus: true });

                return;
            }

            if (
                root.classList.contains(OPEN_CLASS) &&
                target.isConnected &&
                ! target.closest('.fi-topbar .fi-global-search-ctn')
            ) {
                closeSearch();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && root.classList.contains(OPEN_CLASS)) {
                closeSearch({ restoreFocus: true });
            }
        });

        document.addEventListener('focusin', (event) => {
            const target = event.target;

            if (
                isMobile() &&
                target instanceof Element &&
                target.matches('.fi-topbar .fi-global-search-field input') &&
                ! root.classList.contains(OPEN_CLASS)
            ) {
                root.classList.add(OPEN_CLASS);
                syncTriggerState(true);
            }
        });

        window.addEventListener('resize', () => {
            if (! isMobile()) {
                closeSearch();
            }
        });

        window.addEventListener('livewire:navigating', () => closeSearch());
        window.addEventListener('livewire:navigated', () => closeSearch());
    })();
</script>
