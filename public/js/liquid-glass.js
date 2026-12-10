(() => {
    const header = document.querySelector('.site-header');
    let scrollTicking = false;

    const syncScrollState = () => {
        scrollTicking = false;
        if (header) {
            header.classList.toggle('is-scrolled', window.scrollY > 12);
        }
    };

    window.addEventListener(
        'scroll',
        () => {
            if (!scrollTicking) {
                scrollTicking = true;
                window.requestAnimationFrame(syncScrollState);
            }
        },
        { passive: true },
    );
    syncScrollState();

    // Close open glass menu dropdown when clicking outside
    document.addEventListener('click', (event) => {
        const target = event.target;
        if (!(target instanceof Node)) return;

        document.querySelectorAll('.nav-dropdown[open]').forEach((dropdown) => {
            if (!dropdown.contains(target)) {
                dropdown.removeAttribute('open');
            }
        });
    });

    // Add interactive specular glint to glass cards on fine-pointer devices
    const supportsHover =
        typeof window.matchMedia === 'function' &&
        window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    const glassSelectors = [
        '.hm-hero-copy',
        '.hm-outcome-item',
        '.hm-jobsheet-card',
        '.hm-stat-strip > div',
        '.content-card',
        '.sheet-card',
        '.summary-card',
        '.simulation-card',
        '.learning-panel',
    ].join(',');

    document.querySelectorAll(glassSelectors).forEach((card) => {
        card.classList.add('lg-interactive-glass');

        if (!supportsHover) return;

        card.addEventListener('pointermove', (event) => {
            const rect = card.getBoundingClientRect();
            if (!rect.width || !rect.height) return;
            const x = ((event.clientX - rect.left) / rect.width) * 100;
            const y = ((event.clientY - rect.top) / rect.height) * 100;
            card.style.setProperty('--lg-mx', `${x.toFixed(1)}%`);
            card.style.setProperty('--lg-my', `${y.toFixed(1)}%`);
        });
    });

    // Register lightweight PWA service worker
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js').catch(() => {});
        });
    }
})();
