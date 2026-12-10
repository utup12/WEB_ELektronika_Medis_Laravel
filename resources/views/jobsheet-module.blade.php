<!doctype html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>{{ $module['title'] }} | Jobsheet Elektronika Medis</title><link rel="manifest" href="/manifest.webmanifest"><link rel="icon" href="/favicon.svg" type="image/svg+xml"><link rel="apple-touch-icon" href="/apple-touch-icon.png"><link rel="stylesheet" href="/css/styles.css"><link rel="stylesheet" href="/css/identity.css"><link rel="stylesheet" href="/css/pages.css"><link rel="stylesheet" href="/css/jobsheet-learning.css"><link rel="stylesheet" href="/css/a11y.css"><link rel="stylesheet" href="/css/liquid-glass.css"></head>
<body><a class="skip-link" href="#main-content">Lewati ke konten utama</a><header class="site-header"><div class="identity-bar"><a class="uny-seal" href="{{ route('home', [], false) }}"><span><img src="/assets/logo-uny-reference.png" alt="Lambang UNY"></span></a><div class="institution-name"><strong>Universitas Negeri Yogyakarta</strong><span>Fakultas Teknik · Program Studi Pendidikan Teknik Elektronika</span></div></div><div class="platform-bar"><a class="course-brand" href="{{ route('home', [], false) }}"><img class="brand-logo-icon" src="/favicon.svg" alt="" width="24" height="24"><span>Praktik Elektronika Medis</span></a><button class="menu-toggle" aria-label="Buka menu" aria-expanded="false"><span></span><span></span></button><nav class="main-nav"><a href="{{ route('home', [], false) }}">Beranda</a><a href="{{ route('materi', [], false) }}">Materi</a><a class="active" href="{{ route('praktikum', [], false) }}">Praktikum</a><a href="{{ route('monitor-trainer', [], false) }}">Monitor Heart Rate (BLE)</a><a href="{{ route('evaluasi', [], false) }}">Evaluasi</a><a href="{{ route('laporan', [], false) }}">Unggah Laporan</a><a href="{{ route('asisten-ai', [], false) }}">Asisten AI</a><a href="{{ route('profil-dosen', [], false) }}">Profil Dosen</a>@auth @if(auth()->user()->isLecturer())<a href="{{ route('dosen.dashboard', [], false) }}">Dashboard Dosen</a>@else<a href="{{ route('student.progress', [], false) }}">Progres Saya</a><a href="{{ route('student.notes', [], false) }}">Catatan</a>@endif @endauth</nav>@auth<form class="logout-form" method="POST" action="{{ route('keluar', [], false) }}">@csrf<button type="submit">Keluar</button></form>@else<a class="header-login" href="{{ route('masuk', [], false) }}">Masuk</a>@endauth</div></header>
<main id="main-content" tabindex="-1"><section class="page-hero"><p class="eyebrow">{{ $edition['year'] }} · {{ $module['group'] }} · Jobsheet {{ $module['number'] ?? '—' }}</p><h1>{{ $module['title'] }}</h1><p>{{ $module['summary'] }}</p></section>
<section class="page-content"><p style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between"><a href="{{ route('praktikum') }}#jobsheet">← Kembali ke Praktikum &amp; Jobsheet</a><a class="button outline" href="{{ route('evaluasi') }}?jobsheet={{ $module['slug'] }}#latihan-jobsheet">Latihan 10 Soal Jobsheet Ini →</a></p>
<div class="ai-boundary"><strong>Referensi sumber sementara</strong>
<p>Judul panduan: {{ $edition['title'] }}. Penyusun: {{ $edition['author'] ?? 'Tidak dicantumkan' }}. Mulai halaman PDF: {{ $module['pdf_page'] ?? 'Belum tercatat' }}.</p>
<p>{{ $edition['status'] ?? 'Status belum diverifikasi.' }}</p>
<p>{{ $edition['source_note'] ?? 'Gunakan dokumen sumber untuk membaca teori, K3, alat dan bahan, langkah kerja, tabel pengamatan, serta pertanyaan diskusi secara lengkap.' }}</p>
<p>Ringkasan di website ini belum menggantikan prosedur lengkap pada dokumen asli. Ikuti supervisi dosen untuk penggunaan peralatan medis dan percobaan yang melibatkan tubuh manusia.</p>
</div>
@php
    $pdfRelative = null;
    if (file_exists(public_path('jobsheets/'.$module['slug'].'.pdf'))) {
        $pdfRelative = '/jobsheets/'.$module['slug'].'.pdf';
    } elseif (file_exists(public_path('jobsheets/'.$edition['id'].'.pdf'))) {
        $pdfRelative = '/jobsheets/'.$edition['id'].'.pdf';
    }
    $pdfSrc = $pdfRelative ? $pdfRelative.'#page='.($module['pdf_page'] ?? 1) : null;
@endphp
<section class="lg-pdf-webview" id="pdf-webview-panel" aria-labelledby="pdf-webview-heading">
    <div class="lg-pdf-toolbar no-print">
        <div class="lg-pdf-toolbar-title">
            <strong id="pdf-webview-heading">Pembaca Dokumen Jobsheet (PDF Webview)</strong>
            <small id="pdf-webview-status">
                {{ $pdfSrc ? 'Menampilkan berkas PDF resmi modul.' : 'Mode Dokumen A4 · Klik "Buka File PDF Asli" jika ingin memuat berkas .pdf langsung dari perangkat.' }}
            </small>
        </div>
        <div class="lg-pdf-toolbar-actions">
            <label class="lg-pdf-btn is-primary" style="margin:0">
                <span>Buka File PDF Asli (.pdf)</span>
                <input id="local-pdf-picker" type="file" accept="application/pdf" style="display:none">
            </label>
            <a id="pdf-newtab-link" class="lg-pdf-btn" href="{{ $pdfSrc ?? '#' }}" target="_blank" rel="noopener" @if(!$pdfSrc) hidden @endif>Buka di Tab Baru ↗</a>
            <button type="button" class="lg-pdf-btn" onclick="window.print()">Cetak / Simpan PDF</button>
        </div>
    </div>
    <div class="lg-pdf-frame-wrap" id="pdf-iframe-wrap" @if(!$pdfSrc) hidden @endif>
        <iframe id="pdf-webview-iframe" class="lg-pdf-iframe" title="Pembaca PDF {{ $module['title'] }}" src="{{ $pdfSrc ?? '' }}"></iframe>
    </div>
    @if(!$pdfSrc && count($pages) > 0)
        <div class="lg-pdf-doc-scroll" id="pdf-a4-fallback">
            @foreach($pages as $page)
                <article class="lg-pdf-a4-page" id="halaman-{{ $page['pdf_page'] }}">
                    <header class="lg-pdf-a4-head">
                        <span>{{ $module['title'] }} · Jobsheet {{ $module['number'] ?? '—' }}</span>
                        <span>Halaman PDF {{ $page['pdf_page'] }}</span>
                    </header>
                    <div class="lg-pdf-a4-body">{{ $page['text'] }}</div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@if($edition['id'] === 'panduan-instrumentasi-elektronika-medis-2019' && $module['slug'] === 'penguat-ad620')
<section data-ad620-calculator aria-labelledby="ad620-calculator-heading" style="margin:2rem 0;padding:1.5rem;border:1px solid #cad9e8;border-radius:16px;background:#f7fbff">
<h2 id="ad620-calculator-heading">Kalkulator Interaktif AD620</h2>
<p>Uji persamaan penguatan AD620 berdasarkan Jobsheet 2019 halaman PDF 16. Perhitungan berjalan langsung di browser, tanpa API.</p>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;align-items:end">
<label style="display:grid;gap:.5rem;font-weight:600">Jenis perhitungan
<select name="ad620-mode" style="padding:.75rem;border:1px solid #a9bdd0;border-radius:8px">
<option value="gain-to-resistor">Cari RG dari gain</option>
<option value="resistor-to-gain">Cari gain dari RG</option>
</select></label>
<label style="display:grid;gap:.5rem;font-weight:600"><span data-input-label>Penguatan G (kali)</span>
<input name="ad620-value" type="number" min="1.01" max="10000" step="any" value="100" inputmode="decimal" style="padding:.75rem;border:1px solid #a9bdd0;border-radius:8px"></label>
<label style="display:grid;gap:.5rem;font-weight:600">Satuan RG
<select name="ad620-unit" style="padding:.75rem;border:1px solid #a9bdd0;border-radius:8px" hidden>
<option value="ohm">Ω</option>
<option value="kohm" selected>kΩ</option>
</select></label>
</div>
<div aria-live="polite" style="margin-top:1rem;padding:1rem;background:#fff;border:1px solid #cad9e8;border-radius:12px">
<p style="margin:0;color:#345">Hasil perhitungan ideal</p>
<p data-calculator-output style="font-size:1.6rem;font-weight:750;margin:.3rem 0">498,99 Ω</p>
<p data-calculator-explanation style="margin:.5rem 0">RG = 49.400 Ω / (100 − 1).</p>
</div>
<p style="margin-top:1rem">Hasil teoritis tidak memperhitungkan toleransi komponen, saturasi keluaran, atau keselamatan pasien. Jangan menghubungkan rangkaian ke tubuh tanpa pemeriksaan dan supervisi dosen.</p>
<a href="#halaman-16">Lihat rujukan rumus di halaman PDF 16</a>
</section>
@endif
@if(count($equations ?? []) > 0)
<section aria-labelledby="verified-equations-heading" style="margin-top:2rem">
<h2 id="verified-equations-heading">Persamaan yang sudah diverifikasi</h2>
<p>Persamaan berikut ditranskripsikan dan diperiksa terhadap halaman PDF asli. Gunakan bersama dengan penjelasan dan batasan pada jobsheet.</p>
@foreach($equations as $equation)
<div style="padding:1rem 1.25rem;margin:1rem 0;border:1px solid #d9e3ef;border-radius:12px;background:#f8fbff">
<strong>{{ $equation['label'] }}</strong>
<p style="font-size:1.2rem;font-weight:700;overflow-wrap:anywhere">{{ $equation['expression'] }}</p>
<p>{{ $equation['note'] ?? '' }}</p>
<a href="#halaman-{{ $equation['pdf_page'] }}">Lihat teks halaman PDF {{ $equation['pdf_page'] }}</a>
</div>
@endforeach
</section>
@endif
@if(count($activities['tables'] ?? []) > 0 || count($activities['discussion'] ?? []) > 0)
<section class="jobsheet-workspace" data-jobsheet-workspace data-edition="{{ $edition['id'] }}" data-module="{{ $module['slug'] }}" aria-labelledby="workspace-heading">
<h2 id="workspace-heading">Ruang Kerja Praktikum</h2>
<p>Atur draf pengukuran dan jawaban diskusi pada perangkat Anda sendiri. Tidak ada upload ke server. Penyimpanan hanya dilakukan saat Anda menekan tombol simpan.</p>
<label class="jobsheet-workspace-identity" for="student-label">Nama atau label laporan (opsional)
<input id="student-label" data-student-label type="text" maxlength="100" autocomplete="off" placeholder="Contoh: Kelompok A">
</label>
<section class="jobsheet-readiness" aria-labelledby="readiness-heading" data-readiness-checklist>
<h3 id="readiness-heading">Pemeriksaan Mandiri Sebelum Praktikum</h3>
<p>Daftar bantu untuk mengingat langkah persiapan. Centang setelah Anda melakukan pemeriksaan. <strong>Centang bukan bukti bahwa rangkaian aman atau telah disetujui dosen.</strong> Konfirmasi keselamatan tetap harus dilakukan langsung dengan dosen pendamping.</p>
<div class="jobsheet-readiness-items">
<label><input type="checkbox" data-readiness-item value="panduan"> Saya telah membaca panduan dan memahami tujuan percobaan.</label>
<label><input type="checkbox" data-readiness-item value="komponen"> Saya telah memeriksa kondisi dan posisi kaki komponen serta alat ukur.</label>
<label><input type="checkbox" data-readiness-item value="catu"> Saya telah memeriksa setelan catu daya dan prosedur mematikan catu saat mengubah rangkaian.</label>
<label><input type="checkbox" data-readiness-item value="dosen"> Saya telah meminta pemeriksaan rangkaian kepada dosen pendamping sebelum catu daya dihidupkan.</label>
<label><input type="checkbox" data-readiness-item value="data"> Saya memahami bahwa kolom pengukuran harus diisi dari data eksperimen yang benar-benar diperoleh.</label>
</div>
<p data-readiness-status role="status">Belum ada pemeriksaan mandiri yang ditandai.</p>
<p class="jobsheet-inline-note">Untuk rangkaian dengan elektroda atau subjek manusia, pemeriksaan mandiri ini tidak cukup untuk menyatakan perangkat aman. Gunakan prosedur K3 dan persetujuan resmi institusi.</p>
</section>
<label for="work-progress">Kelengkapan isian (bukan nilai)</label>
<progress id="work-progress" data-work-progress max="1" value="0"></progress>
<p data-work-progress-detail>Belum ada pengukuran atau jawaban.</p>
<div class="jobsheet-workspace-actions">
<button type="button" data-save-draft>Simpan draf di browser</button>
<button type="button" data-load-draft>Muat draf</button>
<button type="button" data-export-json>Ekspor draf JSON</button>
<button type="button" data-import-json>Impor draf JSON</button>
<button type="button" data-print-worksheet>Cetak laporan / PDF</button>
<button type="button" data-delete-draft>Hapus draf tersimpan</button>
</div>
<input class="jobsheet-sr-only" data-import-file type="file" accept=".json,application/json" aria-label="Pilih berkas draf JSON">
<p data-draft-status role="status" aria-live="polite">Draf belum disimpan.</p>
<p class="jobsheet-inline-note">Gunakan komputer tepercaya bila mengisi nama atau data praktikum. Hindari data pasien atau informasi kesehatan pribadi. Draf tersimpan pada browser dapat hilang jika data situs dibersihkan.</p>
</section>
<section class="jobsheet-print-report" data-print-report aria-label="Laporan untuk dicetak"></section>
@endif
@if(count($activities['tables'] ?? []) > 0)
<section class="jobsheet-observations" aria-labelledby="observation-heading">
<h2 id="observation-heading">Tabel Pengamatan Digital</h2>
<p>Format tabel berikut ditranskripsikan dari Jobsheet 2019. Nilai eksperimen sengaja kosong; isi setelah pengukuran yang disetujui dosen. Perhitungan otomatis adalah hasil model ideal, bukan pengukuran atau jaminan keselamatan rangkaian.</p>
@foreach($activities['tables'] as $observationTable)
<div class="jobsheet-observation-card" data-observation-table data-table-id="{{ $observationTable['id'] }}" data-table-kind="{{ $observationTable['kind'] }}" data-export-name="{{ $module['slug'] }}-tabel-{{ $observationTable['number'] }}">
<div class="jobsheet-observation-head">
<div>
<h3>Tabel {{ $observationTable['number'] }}. {{ $observationTable['title'] }}</h3>
<p>{{ $observationTable['note'] }}</p>
</div>
<a href="#halaman-{{ $observationTable['pdf_page'] }}">PDF halaman {{ $observationTable['pdf_page'] }}</a>
</div>
<div class="jobsheet-table-scroll">
<table class="jobsheet-observation-table">
<thead><tr>
@foreach($observationTable['columns'] as $column)
<th scope="col">{{ $column['label'] }}</th>
@endforeach
</tr></thead>
<tbody>
@foreach($observationTable['rows'] as $observationRow)
<tr>
@foreach($observationTable['columns'] as $column)
<td data-col="{{ $column['key'] }}" data-raw="{{ $column['type'] === 'fixed' ? ($observationRow[$column['key']] ?? '') : '' }}">
@if($column['type'] === 'fixed')
{{ str_replace('.', ',', (string) ($observationRow[$column['key']] ?? '')) }}
@elseif($column['type'] === 'input')
<label class="jobsheet-sr-only" for="obs-{{ $observationTable['id'] }}-{{ $loop->parent->iteration }}-{{ $column['key'] }}">{{ $column['label'] }} baris {{ $loop->parent->iteration }}</label>
<input id="obs-{{ $observationTable['id'] }}-{{ $loop->parent->iteration }}-{{ $column['key'] }}" type="number" step="any" data-input-col="{{ $column['key'] }}" inputmode="decimal" aria-label="{{ $column['label'] }} baris {{ $loop->parent->iteration }}" autocomplete="off" placeholder="—">
@else
<span data-result-col="{{ $column['key'] }}">—</span>
@endif
</td>
@endforeach
</tr>
@endforeach
</tbody>
</table>
</div>
@if($observationTable['kind'] === 'lpf')
<section class="jobsheet-frequency-chart" data-frequency-chart data-frequency-table="{{ $observationTable['id'] }}" aria-labelledby="grafik-{{ $observationTable['id'] }}">
<h4 id="grafik-{{ $observationTable['id'] }}">Grafik respons frekuensi · Tabel {{ $observationTable['number'] }}</h4>
<p>Kurva teoritis (bila tersedia dalam tabel asli) dibandingkan dengan penguatan hasil pengukuran. Grafik diperbarui ketika Vin dan Vout diisi. Skala frekuensi menggunakan logaritma.</p>
<div class="jobsheet-chart-legend">
<span><i class="jobsheet-legend-theory" aria-hidden="true"></i> Teoritis dari PDF</span>
<span><i class="jobsheet-legend-measured" aria-hidden="true"></i> Hasil eksperimen</span>
</div>
<div class="jobsheet-chart-scroll">
<svg viewBox="0 0 960 360" role="img" aria-label="Grafik respons frekuensi Low Pass Filter berdasarkan tabel pengamatan" width="960" height="360"></svg>
</div>
<p role="status" aria-live="polite" data-frequency-status>Belum ada pengukuran lengkap.</p>
<button type="button" data-save-chart>Unduh grafik SVG</button>
<p class="jobsheet-inline-note">Kurva teoritis diambil sebagaimana tercetak pada Tabel {{ $observationTable['number'] }}; tidak dianggap sebagai pengukuran. Jika tidak ada kolom teoritis pada tabel sumber, grafik tidak membuat kurva teoritis.</p>
</section>
@endif
<p class="jobsheet-data-quality" data-quality-summary role="status">Pemeriksaan data akan muncul setelah isian diubah.</p>
<div class="jobsheet-observation-actions">
<button type="button" data-export-table>Unduh CSV hasil pengamatan</button>
<button type="button" data-reset-table>Hapus isian tabel</button>
</div>
<p class="jobsheet-observation-note" role="status" data-table-status>Isian hanya tersedia pada halaman ini dan tidak dikirim ke server. Unduh CSV sebelum menutup atau memuat ulang halaman.</p>
</div>
@endforeach
</section>
@endif
@if(count($activities['discussion'] ?? []) > 0)
<section class="jobsheet-discussion" aria-labelledby="discussion-heading" data-discussion data-discussion-title="{{ $module['title'] }}">
<h2 id="discussion-heading">Latihan Diskusi dari Jobsheet</h2>
<p>Pertanyaan berikut mengikuti dokumen sumber; jawaban diisi mandiri, tidak dinilai otomatis dan tidak disimpan ke server.</p>
@foreach($activities['discussion'] as $discussion)
<div class="jobsheet-discussion-item">
<label for="discussion-{{ $loop->iteration }}"><strong>{{ $discussion['number'] }}. {{ $discussion['text'] }}</strong></label>
<p><a href="#halaman-{{ $discussion['pdf_page'] }}">Rujukan halaman PDF {{ $discussion['pdf_page'] }}</a></p>
<textarea id="discussion-{{ $loop->iteration }}" data-discussion-answer rows="4" maxlength="2000" placeholder="Tuliskan penjelasan atau rancangan Anda..."></textarea>
</div>
@endforeach
<button type="button" data-export-discussion>Unduh jawaban diskusi (.txt)</button>
</section>
@endif
@if(count($sections ?? []) > 0)
<section aria-labelledby="structured-heading" class="jobsheet-learning">
<h2 id="structured-heading">Materi Praktikum per Bagian</h2>
<p class="jobsheet-learning-intro">Disusun otomatis dari teks PDF sesuai urutan aslinya. Bagian yang belum dapat dikonversi, seperti tabel pengamatan, persamaan yang belum diverifikasi, dan gambar rangkaian, tetap harus dicek pada PDF sumber.</p>
<nav aria-label="Navigasi bagian jobsheet" class="jobsheet-section-nav">
<strong>Daftar bagian materi</strong>
<ul>
@foreach($sections as $section)
<li><a href="#bagian-{{ $loop->iteration }}">{{ $section['section'] }} <small>hlm. {{ $section['pdf_page'] }}</small></a></li>
@endforeach
</ul>
</nav>
@foreach($sections as $section)
<article id="bagian-{{ $loop->iteration }}" class="jobsheet-learning-card">
<div class="jobsheet-learning-heading">
<div>
<p class="jobsheet-section-overline">Bagian {{ $loop->iteration }} · {{ $module['title'] }}</p>
<h3>{{ $section['section'] }}</h3>
</div>
<a href="#halaman-{{ $section['pdf_page'] }}" class="jobsheet-page-link">Sumber PDF hlm. {{ $section['pdf_page'] }}</a>
</div>
<div class="jobsheet-learning-text">{{ $section['text'] }}</div>
@if(preg_match('/\\b(Tabel|Gambar|Rangkaian)\\s*\\d*\\b/iu', $section['text']) === 1)
<p class="jobsheet-inline-note">Bagian ini merujuk tabel atau gambar. Tata letak dan elemen visual belum diverifikasi; lihat dokumen asli sebelum melakukan praktikum.</p>
@endif
</article>
@endforeach
</section>
@endif
@if(count($pages) > 0)
<details style="margin-top:2rem;border:1px solid #d9e3ef;border-radius:14px;padding:1rem;background:#fff">
<summary style="cursor:pointer;font-weight:700">Arsip Teks PDF per Halaman ({{ count($pages) }} halaman)</summary>
<p style="margin-top:.75rem">Transkripsi lapisan teks PDF tersedia pada Pembaca Dokumen A4 di atas atau dapat dibuka per halaman di bawah ini.</p>
@foreach($pages as $page)
<details style="margin:.75rem 0;border:1px solid #e3ecf5;border-radius:10px;padding:.85rem;background:#fafdff">
<summary style="cursor:pointer;font-weight:700">Halaman PDF {{ $page['pdf_page'] }}</summary>
<div style="white-space:pre-wrap;overflow-wrap:anywhere;line-height:1.75;margin-top:.75rem;font-family:inherit">{{ $page['text'] }}</div>
</details>
@endforeach
</details>
@else
<p>Konten lengkap untuk modul ini belum tersedia dalam folder sumber.</p>
@endif
</section></main><script src="/js/script.js"></script><script src="/js/liquid-glass.js" defer></script>
<script>
(() => {
    const picker = document.getElementById('local-pdf-picker');
    const iframe = document.getElementById('pdf-webview-iframe');
    const iframeWrap = document.getElementById('pdf-iframe-wrap');
    const fallbackDoc = document.getElementById('pdf-a4-fallback');
    const statusEl = document.getElementById('pdf-webview-status');
    const newTabLink = document.getElementById('pdf-newtab-link');
    let currentBlobUrl = null;

    picker?.addEventListener('change', (event) => {
        const file = event.target.files?.[0];
        if (!file) return;
        if (currentBlobUrl) URL.revokeObjectURL(currentBlobUrl);
        currentBlobUrl = URL.createObjectURL(file);
        const pageNum = @json($module['pdf_page'] ?? 1);
        const srcUrl = `${currentBlobUrl}#page=${pageNum}`;
        if (iframe && iframeWrap) {
            iframe.src = srcUrl;
            iframeWrap.hidden = false;
        }
        if (fallbackDoc) fallbackDoc.hidden = true;
        if (newTabLink) {
            newTabLink.href = srcUrl;
            newTabLink.hidden = false;
        }
        if (statusEl) {
            statusEl.textContent = `Menampilkan berkas lokal: ${file.name}`;
        }
    });
})();
</script>
@if(count($activities['tables'] ?? []) > 0 || count($activities['discussion'] ?? []) > 0)<script defer src="/js/jobsheet-observations.js"></script>
@endif
@if(count($activities['tables'] ?? []) > 0 || count($activities['discussion'] ?? []) > 0)
<script defer src="/js/jobsheet-workspace.js"></script>
@endif
@if(count($activities['tables'] ?? []) > 0)
<script defer src="/js/jobsheet-data-quality.js"></script>
@endif
@if($module['slug'] === 'low-pass-orde-pertama')
<script defer src="/js/jobsheet-frequency-chart.js"></script>
@endif
@if($edition['id'] === 'panduan-instrumentasi-elektronika-medis-2019' && $module['slug'] === 'penguat-ad620')<script defer src="/js/ad620-calculator.js"></script>
@endif
</body></html>
