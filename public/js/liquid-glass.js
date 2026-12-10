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

    // OS-Style Command Palette (Ctrl+K / Cmd+K)
    const commands = [
        { title: 'Beranda', path: '/', hint: 'Halaman utama & ringkasan' },
        {
            title: 'Materi Elektronika Medis',
            path: '/materi',
            hint: 'Konsep & teori dasar',
        },
        {
            title: 'Praktikum & Katalog Jobsheet',
            path: '/praktikum',
            hint: '14 jobsheet & panduan',
        },
        {
            title: 'Monitor Heart Rate (BLE)',
            path: '/monitor-trainer',
            hint: 'Smartwatch BLE & simulasi',
        },
        {
            title: 'Simulasi Smartwatch & PPG',
            path: '/pilot/heart-rate',
            hint: 'Lembar praktikum PPG',
        },
        {
            title: 'Asisten AI Elektronika Medis',
            path: '/asisten-ai',
            hint: 'Tanya rumus & troubleshooting',
        },
        {
            title: 'Evaluasi & Latihan Soal',
            path: '/evaluasi',
            hint: '10 soal/modul & pre-lab',
        },
        {
            title: 'Presensi Mahasiswa',
            path: '/presensi',
            hint: 'Kode kehadiran & pengumuman',
        },
        {
            title: 'Unggah Laporan Praktikum',
            path: '/laporan',
            hint: 'Upload PDF & riwayat nilai',
        },
        {
            title: 'Profil Dosen Pengampu',
            path: '/profil-dosen',
            hint: 'Info dosen & mata kuliah',
        },
        {
            title: 'Dashboard Dosen',
            path: '/dosen',
            hint: 'Koreksi laporan & manajemen',
        },
        {
            title: 'Masuk / Login Akun',
            path: '/masuk',
            hint: 'Login mahasiswa & dosen',
        },
    ];

    const headerTools =
        document.querySelector('.platform-bar .header-tools') ||
        document.querySelector('.platform-bar');

    let triggerBtn = null;
    if (headerTools && !document.querySelector('.lg-cmd-trigger')) {
        triggerBtn = document.createElement('button');
        triggerBtn.type = 'button';
        triggerBtn.className = 'lg-cmd-trigger no-print';
        triggerBtn.setAttribute('aria-label', 'Buka pencarian cepat (Ctrl+K)');
        triggerBtn.innerHTML =
            '<span aria-hidden="true">⌕</span><span class="lg-cmd-label">Cari Menu</span><kbd>Ctrl+K</kbd>';
        const loginOrTheme =
            headerTools.querySelector('.theme-control, .theme-toggle') ||
            headerTools.querySelector('.header-login, .logout-form');
        if (loginOrTheme) {
            headerTools.insertBefore(triggerBtn, loginOrTheme);
        } else {
            headerTools.appendChild(triggerBtn);
        }
    }

    const backdrop = document.createElement('div');
    backdrop.className = 'lg-cmd-backdrop no-print';
    backdrop.setAttribute('role', 'dialog');
    backdrop.setAttribute('aria-modal', 'true');
    backdrop.setAttribute('aria-label', 'Navigasi cepat');
    backdrop.innerHTML = `
        <div class="lg-cmd-dialog">
            <div class="lg-cmd-head">
                <span aria-hidden="true">⌕</span>
                <input class="lg-cmd-input" type="search" placeholder="Ketik halaman tujuan (mis. Jobsheet, BLE, AI, Evaluasi)..." autocomplete="off">
            </div>
            <div class="lg-cmd-list"></div>
        </div>
    `;
    document.body.appendChild(backdrop);

    const cmdInput = backdrop.querySelector('.lg-cmd-input');
    const cmdList = backdrop.querySelector('.lg-cmd-list');
    let activeIdx = 0;

    const renderCommands = (query = '') => {
        const q = query.trim().toLowerCase();
        const filtered = commands.filter(
            (c) =>
                !q ||
                c.title.toLowerCase().includes(q) ||
                c.hint.toLowerCase().includes(q) ||
                c.path.toLowerCase().includes(q),
        );
        activeIdx = 0;
        if (!filtered.length) {
            cmdList.innerHTML =
                '<div class="lg-cmd-item" style="opacity:.7">Tidak ada menu yang cocok.</div>';
            return;
        }
        cmdList.innerHTML = filtered
            .map(
                (item, idx) =>
                    `<a class="lg-cmd-item${idx === 0 ? ' is-active' : ''}" href="${item.path}"><span>${item.title}</span><small>${item.hint}</small></a>`,
            )
            .join('');
    };

    const openPalette = () => {
        renderCommands('');
        backdrop.classList.add('is-open');
        window.setTimeout(() => cmdInput.focus(), 40);
    };

    const closePalette = () => {
        backdrop.classList.remove('is-open');
        cmdInput.value = '';
    };

    if (triggerBtn) {
        triggerBtn.addEventListener('click', openPalette);
    }

    backdrop.addEventListener('click', (event) => {
        if (event.target === backdrop) closePalette();
    });

    cmdInput.addEventListener('input', () => renderCommands(cmdInput.value));

    cmdInput.addEventListener('keydown', (event) => {
        const items = Array.from(cmdList.querySelectorAll('a.lg-cmd-item'));
        if (!items.length) return;
        if (event.key === 'ArrowDown') {
            event.preventDefault();
            items[activeIdx]?.classList.remove('is-active');
            activeIdx = (activeIdx + 1) % items.length;
            items[activeIdx]?.classList.add('is-active');
            items[activeIdx]?.scrollIntoView({ block: 'nearest' });
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            items[activeIdx]?.classList.remove('is-active');
            activeIdx = (activeIdx - 1 + items.length) % items.length;
            items[activeIdx]?.classList.add('is-active');
            items[activeIdx]?.scrollIntoView({ block: 'nearest' });
        } else if (event.key === 'Enter') {
            event.preventDefault();
            items[activeIdx]?.click();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (
            (event.ctrlKey || event.metaKey) &&
            event.key.toLowerCase() === 'k'
        ) {
            event.preventDefault();
            if (backdrop.classList.contains('is-open')) {
                closePalette();
            } else {
                openPalette();
            }
        } else if (
            event.key === 'Escape' &&
            backdrop.classList.contains('is-open')
        ) {
            closePalette();
        }
    });
})();
