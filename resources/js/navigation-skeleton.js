/**
 * Route-aware navigation & in-place GET filter skeleton transition controller.
 * - Cross-page navigation swaps to a layout skeleton matching the destination route.
 * - Same-page filtering/searching/pagination swaps only [data-skeleton-results] so headers/KPIs stay put.
 */
const TOP_BAR_ID = 'fc-nav-progress-bar';
const PAGE_SKELETON_ID = 'fc-page-skeleton';
const PAGE_SLOT_ID = 'fc-page-slot';

let showTimer = null;
let fallbackTimer = null;
let isNavigating = false;

function resolveVariantFromUrl(urlString) {
    try {
        const parsed = new URL(urlString || window.location.href, window.location.href);
        const p = parsed.pathname.toLowerCase().replace(/\/+$/, '') || '/';

        // Admin / Owner Desktop
        if (p === '/admin/dashboard') return 'admin-dashboard';
        if (p === '/admin/checkin' || p === '/admin/check-in') return 'admin-checkin';
        if (p.startsWith('/admin/walk-in')) return 'admin-walkin';
        if (p.startsWith('/admin/packages') || p.startsWith('/admin/pt-packages') || p.startsWith('/admin/pt-sessions')) {
            return 'admin-packages';
        }
        if (p.startsWith('/admin/verifikasi-pembayaran')) return 'admin-payments';
        if (p.startsWith('/admin/admin-management')) return 'admin-table-kpi3';
        if (p.startsWith('/admin/settings')) return 'admin-settings';
        if (
            p.startsWith('/admin/member-management') ||
            p.startsWith('/admin/pt-management') ||
            p.startsWith('/admin/activity-logs')
        ) {
            return 'admin-table-kpi';
        }

        // Mobile Trainer
        if (p === '/m/trainer/dashboard') return 'mobile-trainer-dashboard';
        if (p.startsWith('/m/trainer/sessions')) return 'mobile-trainer-sessions';
        if (p.startsWith('/m/trainer/clients')) return 'mobile-trainer-clients';
        if (p.startsWith('/m/trainer/commissions')) return 'mobile-trainer-commissions';
        if (p.startsWith('/m/trainer/card')) return 'mobile-card';
        if (p.startsWith('/m/trainer/profile')) return 'mobile-profile';

        // Mobile Member & Guest
        if (p === '/m/dashboard') return 'mobile-member-dashboard';
        if (p.startsWith('/m/card')) return 'mobile-card';
        if (p === '/m/pt-sessions/booking' || /^\/m\/pt-sessions\/\d+\/edit$/.test(p)) {
            return 'mobile-pt-booking';
        }
        if (p.startsWith('/m/pt-sessions')) return 'mobile-member-sessions';
        if (p.startsWith('/m/riwayat-transaksi')) return 'mobile-member-history';
        if (p.startsWith('/m/profile')) return 'mobile-profile';
        if (
            p === '/m' ||
            p.startsWith('/m/packages') ||
            p.startsWith('/m/pt-packages') ||
            p.startsWith('/m/pt-pricing') ||
            p.startsWith('/m/trainers') ||
            p.startsWith('/m/about')
        ) {
            return 'mobile-cards';
        }

        // Desktop Trainer
        if (p === '/trainer/dashboard') return 'trainer-dashboard';
        if (p.startsWith('/trainer/jadwal-sesi')) return 'trainer-sessions';
        if (p.startsWith('/trainer/klien-saya')) return 'trainer-clients';
        if (p.startsWith('/trainer/pendapatan-komisi')) return 'trainer-commissions';
        if (p.startsWith('/trainer/card')) return 'digital-card';

        // Desktop Member & Public
        if (p === '/member/dashboard') return 'member-dashboard';
        if (p.startsWith('/member/card')) return 'digital-card';
        if (p === '/pt-sessions/create' || /^\/pt-sessions\/\d+\/edit$/.test(p)) {
            return 'pt-booking';
        }
        if (p.startsWith('/pt-sessions')) return 'member-sessions';
        if (p.startsWith('/member/riwayat-transaksi')) return 'member-history';
        if (
            p === '/' ||
            p.startsWith('/membership/packages') ||
            p.startsWith('/member/pt-packages') ||
            p.startsWith('/packages') ||
            p.startsWith('/pt-pricing') ||
            p.startsWith('/trainers') ||
            p.startsWith('/about')
        ) {
            return 'cards-grid';
        }
    } catch {
        // fallback below
    }

    return null;
}

function activatePageVariant(skeletonRoot, targetUrl) {
    if (!skeletonRoot) {
        return;
    }

    const variants = skeletonRoot.querySelectorAll('[data-skeleton-variant]');
    if (!variants.length) {
        return;
    }

    const desired = resolveVariantFromUrl(targetUrl);
    let matched = false;

    variants.forEach((el) => {
        if (desired && el.getAttribute('data-skeleton-variant') === desired) {
            el.classList.remove('hidden');
            matched = true;
        } else {
            el.classList.add('hidden');
        }
    });

    if (!matched) {
        const fallback = skeletonRoot.querySelector('[data-skeleton-default]') || variants[0];
        if (fallback) {
            fallback.classList.remove('hidden');
        }
    }
}

function resetNavigationSkeleton() {
    if (showTimer) {
        clearTimeout(showTimer);
        showTimer = null;
    }
    if (fallbackTimer) {
        clearTimeout(fallbackTimer);
        fallbackTimer = null;
    }

    isNavigating = false;

    const bar = document.getElementById(TOP_BAR_ID);
    if (bar) {
        bar.style.width = '0%';
        bar.classList.add('opacity-0');
        bar.classList.remove('opacity-100');
    }

    const skeleton = document.getElementById(PAGE_SKELETON_ID);
    const slot = document.getElementById(PAGE_SLOT_ID);

    if (skeleton) {
        skeleton.classList.add('hidden');
    }
    if (slot) {
        slot.classList.remove('hidden');
        slot.classList.remove('opacity-60');
    }

    document.querySelectorAll('[data-skeleton-results]').forEach((zone) => {
        const content = zone.querySelector('[data-skeleton-content]');
        const placeholder = zone.querySelector('[data-skeleton-placeholder]');
        if (content) {
            content.classList.remove('hidden', 'opacity-60');
        }
        if (placeholder) {
            placeholder.classList.add('hidden');
        }
    });
}

function startNavigationSkeleton(targetUrl = window.location.href) {
    if (isNavigating) {
        return;
    }

    const bar = document.getElementById(TOP_BAR_ID);
    const skeleton = document.getElementById(PAGE_SKELETON_ID);
    const slot = document.getElementById(PAGE_SLOT_ID);

    let isSamePageResultsFilter = false;
    const resultsZones = document.querySelectorAll('#fc-page-slot [data-skeleton-results]');
    if (resultsZones.length > 0) {
        try {
            const targetPath = new URL(targetUrl, window.location.href).pathname;
            if (targetPath === window.location.pathname) {
                isSamePageResultsFilter = true;
            }
        } catch {
            // ignore URL parse issues
        }
    }

    if (!bar && !skeleton && !isSamePageResultsFilter) {
        return;
    }

    isNavigating = true;

    if (bar) {
        bar.classList.remove('opacity-0');
        bar.classList.add('opacity-100');
        bar.style.width = '28%';
        requestAnimationFrame(() => {
            if (isNavigating) {
                bar.style.width = '78%';
            }
        });
    }

    if (isSamePageResultsFilter) {
        resultsZones.forEach((zone) => {
            const content = zone.querySelector('[data-skeleton-content]');
            if (content) {
                content.classList.add('transition-opacity', 'duration-150', 'opacity-60');
            }
        });
    } else if (slot) {
        slot.classList.add('transition-opacity', 'duration-150', 'opacity-60');
    }

    showTimer = window.setTimeout(() => {
        if (!isNavigating) {
            return;
        }

        if (isSamePageResultsFilter) {
            resultsZones.forEach((zone) => {
                const content = zone.querySelector('[data-skeleton-content]');
                const placeholder = zone.querySelector('[data-skeleton-placeholder]');
                if (content && placeholder) {
                    content.classList.add('hidden');
                    placeholder.classList.remove('hidden');
                }
            });
        } else if (skeleton && slot) {
            activatePageVariant(skeleton, targetUrl);
            slot.classList.add('hidden');
            skeleton.classList.remove('hidden');
        }

        if (bar) {
            bar.style.width = '92%';
        }
    }, 100);

    fallbackTimer = window.setTimeout(() => {
        resetNavigationSkeleton();
    }, 10000);
}

function isDownloadOrNonNavUrl(urlString) {
    if (!urlString) {
        return true;
    }

    if (
        urlString.startsWith('#') ||
        urlString.startsWith('javascript:') ||
        urlString.startsWith('mailto:') ||
        urlString.startsWith('tel:')
    ) {
        return true;
    }

    try {
        const parsed = new URL(urlString, window.location.href);
        if (parsed.origin !== window.location.origin) {
            return true;
        }

        const sameDocumentAnchor =
            parsed.pathname === window.location.pathname &&
            parsed.search === window.location.search &&
            parsed.hash !== '';

        if (sameDocumentAnchor) {
            return true;
        }

        const path = parsed.pathname.toLowerCase();
        if (
            path.endsWith('/export') ||
            path.includes('/invoice') ||
            path.includes('/download')
        ) {
            return true;
        }
    } catch {
        return true;
    }

    return false;
}

export function initNavigationSkeleton() {
    if (typeof window === 'undefined' || window.__fcNavSkeletonInitialized) {
        return;
    }
    window.__fcNavSkeletonInitialized = true;

    document.addEventListener('click', (event) => {
        if (
            event.defaultPrevented ||
            event.button !== 0 ||
            event.ctrlKey ||
            event.metaKey ||
            event.shiftKey ||
            event.altKey
        ) {
            return;
        }

        const link = event.target.closest('a[href]');
        if (!link) {
            return;
        }

        if (
            link.hasAttribute('download') ||
            link.hasAttribute('data-no-skeleton') ||
            link.getAttribute('target') === '_blank'
        ) {
            return;
        }

        const href = link.getAttribute('href');
        if (isDownloadOrNonNavUrl(href)) {
            return;
        }

        queueMicrotask(() => {
            if (!event.defaultPrevented) {
                startNavigationSkeleton(link.href);
            }
        });
    });

    document.addEventListener('submit', (event) => {
        if (event.defaultPrevented) {
            return;
        }

        const form = event.target;
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        if (form.hasAttribute('data-no-skeleton')) {
            return;
        }

        const method = (form.getAttribute('method') || 'GET').toUpperCase();
        if (method !== 'GET') {
            return;
        }

        const action = form.getAttribute('action') || window.location.href;
        if (isDownloadOrNonNavUrl(action)) {
            return;
        }

        queueMicrotask(() => {
            if (!event.defaultPrevented) {
                startNavigationSkeleton(action);
            }
        });
    });

    const nativeSubmit = HTMLFormElement.prototype.submit;
    HTMLFormElement.prototype.submit = function patchedSubmit() {
        try {
            const method = (this.getAttribute('method') || 'GET').toUpperCase();
            const action = this.getAttribute('action') || window.location.href;
            if (method === 'GET' && !this.hasAttribute('data-no-skeleton') && !isDownloadOrNonNavUrl(action)) {
                startNavigationSkeleton(action);
            }
        } catch {
            // Do not interrupt native form submission
        }
        return nativeSubmit.apply(this, arguments);
    };

    window.addEventListener('pageshow', resetNavigationSkeleton);
    document.addEventListener('livewire:navigated', resetNavigationSkeleton);
}
