<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Platform pembelajaran untuk mata kuliah Praktik Elektronika Medis, Pendidikan Teknik Elektronika.">
    <meta name="theme-color" content="#0b2a4a">
    <meta property="og:title" content="Praktik Elektronika Medis | PTE UNY">
    <meta property="og:description" content="Platform pembelajaran untuk mata kuliah Praktik Elektronika Medis, Pendidikan Teknik Elektronika UNY.">
    <meta property="og:image" content="/assets/training-kit-hd.png">
    <title>Praktik Elektronika Medis | PTE UNY</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Familjen+Grotesk:wght@500;600&family=IBM+Plex+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <link rel="stylesheet" href="/css/identity.css">
    <link rel="stylesheet" href="/css/hallmark-cobalt.css">
<link rel="stylesheet" href="/css/a11y.css">
    <link rel="stylesheet" href="/css/liquid-glass.css">
</head>
<body><a class="skip-link" href="#main-content">Lewati ke konten utama</a>

    <header class="site-header">
        <div class="identity-bar">
            <a class="uny-seal" href="{{ route('home', [], false) }}" aria-label="Universitas Negeri Yogyakarta">
                <span>
                    <img src="/assets/logo-uny.png" alt="Lambang Universitas Negeri Yogyakarta" width="48" height="49">
                </span>
            </a>
            <div class="institution-name">
                <strong>Universitas Negeri Yogyakarta</strong>
                <span>Fakultas Teknik, Program Studi Pendidikan Teknik Elektronika</span>
            </div>
        </div>

        <div class="platform-bar">
            <details class="nav-dropdown">
                <summary>
                    <span class="menu-icon" aria-hidden="true"><i></i><i></i><i></i></span>
                    <span>Menu</span>
                </summary>

                <nav class="main-nav" aria-label="Navigasi utama">
                    <a class="active" href="{{ route('home', [], false) }}">Beranda</a>
                    <a href="{{ route('materi', [], false) }}">Materi</a>
                    <a href="{{ route('praktikum', [], false) }}">Praktikum</a>
                    <a href="{{ route('monitor-trainer', [], false) }}">Monitor Heart Rate (BLE)</a>
                    <a href="{{ route('evaluasi', [], false) }}">Evaluasi</a>
                    <a href="{{ route('laporan', [], false) }}">Unggah Laporan</a>
                    <a href="{{ route('asisten-ai', [], false) }}">Asisten AI</a>
                    <a href="{{ route('profil-dosen', [], false) }}">Profil Dosen</a>
                    @auth
                        @if(auth()->user()->isLecturer())
                            <a href="{{ route('dosen.dashboard', [], false) }}">Dashboard Dosen</a>
                        @else
                            <a href="{{ route('student.progress', [], false) }}">Progres Saya</a>
                            <a href="{{ route('student.notes', [], false) }}">Catatan Mahasiswa</a>
                        @endif
                    @endauth
                </nav>
            </details>

            @auth
                <form class="logout-form" method="POST" action="{{ route('keluar') }}">
                    @csrf
                    <button type="submit">Keluar</button>
                </form>
            @endauth

            <div class="header-tools">
                <a class="course-brand" href="#beranda"><img class="brand-logo-icon" src="/favicon.svg" alt="" width="24" height="24"><span>Praktik Elektronika Medis</span></a>

                @guest
                    <a class="header-login" href="{{ route('masuk', [], false) }}">Masuk</a>
                @else
                    @if(auth()->user()->isLecturer())
                        <a class="header-login" href="{{ route('dosen.dashboard', [], false) }}">Dashboard Dosen</a>
                    @else
                        <a class="header-login" href="{{ route('student.progress', [], false) }}">Progres Saya</a>
                    @endif
                @endguest

                <button class="theme-control" type="button" aria-label="Ubah mode warna" title="Ubah mode warna">◐</button>
            </div>
        </div>
    </header>

    <main id="main-content" tabindex="-1">
        <!-- HERO (Centered Campus Stage) -->
        <section class="hm-hero" id="beranda">
            <div class="hm-shell hm-hero-grid">
                <div class="hm-hero-copy">
                    <div class="lg-proto-badge">
                        <span class="lg-proto-dot" aria-hidden="true"></span>
                        <span>Prototipe Semester 2 · Materi &amp; Jobsheet dalam tahap penyesuaian</span>
                    </div>
                    <h1>Memahami instrumentasi medis melalui praktik elektronika.</h1>
                    <p class="hm-hero-lede">
                        Ruang belajar digital untuk mempelajari prinsip kerja sensor, pengkondisian sinyal, dan akuisisi data pengukuran secara bertahap.
                    </p>

                    <div class="hm-hero-actions">
                        <a class="key key--primary" href="{{ route('praktikum', [], false) }}">
                            <span>Jelajahi Praktikum</span>
                        </a>
                        <a class="key" href="#training-kit">
                            <span>Lihat trainer kit</span>
                            <span aria-hidden="true">↓</span>
                        </a>
                    </div>

                    <div class="hm-stat-strip">
                        <div>
                            <strong>16</strong>
                            <span>Pertemuan</span>
                        </div>
                        <div>
                            <strong>14</strong>
                            <span>Topik jobsheet</span>
                        </div>
                        <div>
                            <strong>2 SKS</strong>
                            <span>Praktik terstruktur</span>
                        </div>
                    </div>
                </div>

                <aside class="lg-hero-ecg-card" aria-label="Pratinjau telemetri sinyal biomedis">
                    <div class="lg-hero-ecg-head">
                        <span>Telemetri Biomedis · PPG / ECG</span>
                        <span class="lg-hero-ecg-bpm"><span>72</span> <small>BPM</small></span>
                    </div>
                    <svg class="lg-ecg-svg" viewBox="0 0 320 76" preserveAspectRatio="none" aria-hidden="true">
                        <path class="lg-ecg-trace" d="M0 44 H42 L52 38 L60 44 H84 L92 48 L100 10 L108 64 L116 36 L124 44 H168 L178 38 L186 44 H210 L218 48 L226 10 L234 64 L242 36 L250 44 H320"/>
                    </svg>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;font-size:.82rem;color:#c9e4ff">
                        <span>Web Bluetooth (0x180D) &amp; Mode Simulasi</span>
                        <a href="{{ route('monitor-trainer', [], false) }}" style="color:#5df2df;font-weight:700;text-decoration:none">Buka Monitor →</a>
                    </div>
                </aside>
            </div>
        </section>

        <!-- TRAINER KIT (Graphite Band) -->
        <section class="hm-graphite-band" id="training-kit">
            <div class="hm-shell hm-trainer-grid">
                <figure class="hm-trainer-figure cut">
                    <img src="/assets/training-kit-hd.png" alt="Ilustrasi trainer kit elektronika medis dengan monitor dan beberapa sensor" width="1788" height="880" loading="lazy">
                    <figcaption>Ilustrasi sementara, akan diganti dengan foto training kit hasil pengembangan.</figcaption>
                </figure>

                <div>
                    <h2>Trainer kit elektronika medis terintegrasi.</h2>
                    <p>
                        Perangkat ini dirancang sebagai media pembelajaran untuk menghubungkan sensor, rangkaian pengondisi sinyal, dan sistem akuisisi data dalam satu kegiatan praktikum.
                    </p>

                    <div class="hm-notice-box">
                        <strong>Ingin melihat keluaran sinyal?</strong>
                        Buka menu Praktikum, pilih modul, lalu hubungkan perangkat yang tersedia. Untuk sementara, pengujian koneksi menggunakan smartwatch via Bluetooth Low Energy (BLE).
                    </div>

                    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:16px">
                        <a class="key key--primary" href="{{ route('monitor-trainer', [], false) }}">
                            <span>Buka Monitor Heart Rate (BLE)</span>
                        </a>
                        <a class="key" href="{{ route('pilot.heart-rate', [], false) }}">
                            <span>Alur Smartwatch &amp; PPG</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- CAPAIAN PEMBELAJARAN -->
        <section class="hm-section" id="materi" aria-labelledby="outcomes-title">
            <div class="hm-shell">
                <div class="hm-section-head">
                    <div>
                        <h2 id="outcomes-title">Capaian Pembelajaran Praktik Elektronika Medis</h2>
                        <p>Dari konsep rangkaian hingga interpretasi teknis sinyal selama mengikuti praktikum.</p>
                    </div>
                </div>

                <div class="hm-outcomes-grid">
                    <article class="hm-outcome-item">
                        <span class="hm-outcome-code">CPL-1</span>
                        <h3>Etika dan keselamatan profesional</h3>
                        <p>Menunjukkan etika profesional, tanggung jawab sosial, serta norma akademik dalam pelaksanaan praktik instrumentasi medik.</p>
                    </article>
                    <article class="hm-outcome-item">
                        <span class="hm-outcome-code">CPL-3</span>
                        <h3>Sistem instrumentasi medik</h3>
                        <p>Mampu merancang, mengoperasikan, dan mengelola sistem elektronika pada konteks instrumentasi medik dasar.</p>
                    </article>
                    <article class="hm-outcome-item">
                        <span class="hm-outcome-code">CPL-4</span>
                        <h3>Analisis dan pemecahan masalah</h3>
                        <p>Menganalisis hasil pengukuran, gangguan sinyal, dan kinerja rangkaian untuk merumuskan solusi teknis yang tepat.</p>
                    </article>
                    <article class="hm-outcome-item">
                        <span class="hm-outcome-code">CPL-7 / CPL-8</span>
                        <h3>Kinerja dan komunikasi ilmiah</h3>
                        <p>Menunjukkan kinerja mandiri maupun kolaboratif serta menyusun laporan praktikum secara sistematis dan bertanggung jawab.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- 14 JOBSHEET -->
        <section class="hm-section" id="praktikum">
            <div class="hm-shell">
                <div class="hm-section-head">
                    <div>
                        <h2>Empat belas jobsheet, satu alur belajar.</h2>
                        <p>Peta praktikum semester dari penguat instrumentasi hingga akuisisi sinyal biomedis.</p>
                    </div>
                    <a class="key" href="{{ route('praktikum', [], false) }}#jobsheet">
                        <span>Lihat semua jobsheet</span>
                    </a>
                </div>

                @php($homeEdition = $editions[0] ?? null)
                <div class="hm-jobsheet-grid">
                    @if($homeEdition && !empty($homeEdition['modules']))
                        @php($cardSvgs = [
                            '<svg viewBox="0 0 40 24" width="38" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 13h7l3-4 4 11 4-16 3 9h15"/></svg>',
                            '<svg viewBox="0 0 40 24" width="38" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="8,4 28,12 8,20"/><path d="M2 9h6M2 15h6M28 12h10"/></svg>',
                            '<svg viewBox="0 0 40 24" width="38" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 18c6-12 12-12 16 0s10 12 16 0"/><circle cx="20" cy="12" r="2.5"/></svg>',
                            '<svg viewBox="0 0 40 24" width="38" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="10" y="5" width="20" height="14" rx="3"/><path d="M4 9h6M4 15h6M30 9h6M30 15h6M16 12h8"/></svg>',
                        ])
                        @foreach($homeEdition['modules'] as $module)
                            <a class="hm-jobsheet-card cut {{ $loop->first ? 'is-lead' : '' }}" href="{{ route('jobsheet.module', [$homeEdition['id'], $module['slug']], false) }}">
                                <div>
                                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:6px">
                                        <span class="hm-jobsheet-num" style="margin:0">Jobsheet {{ str_pad((string) ($module['number'] ?? $loop->iteration), 2, '0', STR_PAD_LEFT) }}</span>
                                        <span style="color:#0075a8;opacity:.88" aria-hidden="true">{!! $cardSvgs[($loop->iteration - 1) % count($cardSvgs)] !!}</span>
                                    </div>
                                    <h3>{{ $module['title'] }}</h3>
                                </div>
                                <p>{{ $module['summary'] ?? '' }}</p>
                            </a>
                        @endforeach
                    @endif
                </div>
            </div>
        </section>

        <!-- ALUR BELAJAR -->
        <section class="hm-section" id="jobsheet">
            <div class="hm-shell hm-flow-grid">
                <div>
                    <h2>Siapkan, praktikkan, pahami, refleksikan.</h2>
                    <p style="color:var(--color-muted);margin:14px 0 24px">
                        Struktur ini menjadi kerangka setiap jobsheet agar mahasiswa mengetahui langkah yang perlu dilakukan sebelum, selama, dan setelah praktikum.
                    </p>
                    <a class="key" href="{{ route('evaluasi', [], false) }}">
                        <span>Lihat format evaluasi</span>
                    </a>
                </div>

                <ol class="hm-flow-list">
                    <li>
                        <span>01</span>
                        <div>
                            <h3>Pelajari materi</h3>
                            <p>Konsep, diagram rangkaian, dan tujuan praktik.</p>
                        </div>
                    </li>
                    <li>
                        <span>02</span>
                        <div>
                            <h3>Siapkan rangkaian</h3>
                            <p>Pemeriksaan konektivitas, catu daya, dan prosedur keselamatan.</p>
                        </div>
                    </li>
                    <li>
                        <span>03</span>
                        <div>
                            <h3>Praktik dan ukur</h3>
                            <p>Pengamatan sinyal keluaran dan pencatatan data terstruktur.</p>
                        </div>
                    </li>
                    <li>
                        <span>04</span>
                        <div>
                            <h3>Evaluasi</h3>
                            <p>Kuis, refleksi, dan penilaian laporan praktikum dalam satu alur pembelajaran.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </section>

        <!-- CTA -->
        <section class="hm-section">
            <div class="hm-shell">
                <div class="hm-cta-band cut">
                    <h2>Praktikum yang terarah dimulai dari persiapan yang baik.</h2>
                    <a class="key key--primary" href="#praktikum">
                        <span>Pilih Modul Praktikum</span>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="hm-footer" id="tentang">
        <div class="hm-shell">
            <div class="hm-footer-grid">
                <div>
                    <h3>Praktik Elektronika Medis</h3>
                    <p>Program Studi Pendidikan Teknik Elektronika<br>Fakultas Teknik, Universitas Negeri Yogyakarta</p>
                </div>
                <div>
                    <h3>Alamat Kampus</h3>
                    <p>Kampus Karangmalang<br>Yogyakarta 55281</p>
                    <a href="https://ft.uny.ac.id" target="_blank" rel="noopener noreferrer">ft.uny.ac.id</a>
                </div>
                <div>
                    <h3>Pengembang</h3>
                    <p>I Putu Adhi Baswara, S.Pd.<br>NIM 26051640021</p>
                    <a href="https://wa.me/6285800302847" target="_blank" rel="noopener noreferrer">WhatsApp 0858 0030 2847</a>
                </div>
            </div>
            <p class="hm-footer-note">© 2026 Fakultas Teknik UNY. Dibuat untuk pembelajaran, bukan diagnosis medis.</p>
        </div>
    </footer>

    <script src="/js/navigation.js"></script>
    <script src="/js/script.js"></script>
    <script src="/js/liquid-glass.js" defer></script>
</body>
</html>
