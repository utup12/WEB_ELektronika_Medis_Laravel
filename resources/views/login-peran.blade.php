<x-layouts.platform title="Masuk | Praktik Elektronika Medis">
<section class="page-hero">
    <p class="eyebrow">Akses {{ $role === 'lecturer' ? 'dosen' : 'mahasiswa' }}</p>
    <h1>Masuk sebagai {{ $role === 'lecturer' ? 'Dosen' : 'Mahasiswa' }}</h1>
</section>
<section class="page-content">
    <form class="learning-panel auth-panel" method="POST" action="{{ route('masuk.store') }}" id="role-login-form">
        @csrf
        <input type="hidden" name="role" value="{{ $role }}">
        <label>Nama<input name="name" id="login-name-input" value="{{ old('name') }}" autocomplete="username" autocapitalize="none" spellcheck="false" maxlength="120" required></label>
        <label>Kata sandi<input name="password" id="login-pass-input" type="password" autocomplete="current-password" maxlength="255" required></label>
        @if($errors->any())
            <p class="notice error">{{ $errors->first() }}</p>
        @endif
        <div class="lg-demo-box">
            <span>
                <strong>Demo Cepat:</strong>
                {{ $role === 'lecturer' ? 'Fatchul Arifin / admin123' : 'Mahasiswa Demo / mahasiswa123' }}
            </span>
            <button type="button" class="button outline" id="fill-demo-btn" style="padding:6px 12px;font-size:.82rem">
                Isi Akun Demo
            </button>
        </div>
        <button class="button primary">Masuk <span>→</span></button>
        <p><a href="{{ route('masuk') }}">← Pilih jenis akses lain</a></p>
    </form>
</section>
<script>
document.getElementById('fill-demo-btn')?.addEventListener('click', () => {
    const nameEl = document.getElementById('login-name-input');
    const passEl = document.getElementById('login-pass-input');
    if (nameEl && passEl) {
        nameEl.value = @json($role === 'lecturer' ? 'Fatchul Arifin' : 'Mahasiswa Demo');
        passEl.value = @json($role === 'lecturer' ? 'admin123' : 'mahasiswa123');
    }
});
</script>
</x-layouts.platform>

