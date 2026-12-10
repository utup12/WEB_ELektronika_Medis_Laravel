<x-layouts.platform title="Presensi | Praktik Elektronika Medis">
<section class="page-hero">
    <p class="eyebrow">Kehadiran praktikum</p>
    <h1>Presensi Mahasiswa</h1>
    <p>Masukkan kode yang diberikan dosen saat sesi praktikum aktif.</p>
</section>

<section class="page-content">
    <form class="learning-panel auth-panel" method="POST" action="{{ route('attendance.store', [], false) }}">
        @csrf
        <h2>Isi presensi</h2>
        <input name="code" placeholder="Contoh: AB12CD" aria-label="Kode presensi" autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="12" required>
        @error('code')
            <p class="notice error">{{ $message }}</p>
        @enderror
        @if(session('success'))
            <p class="notice success">{{ session('success') }}</p>
        @endif
        <button class="button primary">Catat kehadiran</button>
    </form>

    <section class="lecturer-section">
        <h2>Pengumuman</h2>
        @forelse($announcements as $a)
            <article class="content-card">
                <h2>{{ $a->title }}</h2>
                <p>{{ $a->body }}</p>
            </article>
        @empty
            <p>Belum ada pengumuman.</p>
        @endforelse
    </section>

    <section class="lecturer-section">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
            <h2 style="margin:0">Riwayat presensi</h2>
            <button type="button" class="button outline no-print" onclick="window.print()">Cetak / Simpan PDF</button>
        </div>
        <table class="review-table">
            <thead>
                <tr><th>Modul</th><th>Waktu</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($history as $h)
                    <tr>
                        <td>{{ $h->module }}</td>
                        <td>{{ $h->checked_in_at }}</td>
                        <td>{{ $h->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3">Belum ada riwayat presensi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</section>
</x-layouts.platform>
