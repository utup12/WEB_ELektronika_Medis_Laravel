<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $description ?? 'Platform praktikum Elektronika Medis: materi, jobsheet, evaluasi, dan pelaporan untuk mahasiswa dan dosen UNY.' }}">
    <meta name="theme-color" content="#0b2a4a">
    <meta property="og:title" content="{{ $title ?? 'Praktik Elektronika Medis | UNY' }}">
    <meta property="og:description" content="{{ $description ?? 'Platform praktikum Elektronika Medis: materi, jobsheet, monitor BLE, asisten AI, evaluasi, dan pelaporan UNY.' }}">
    <meta property="og:image" content="/assets/training-kit-hd.png">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png"><title>{{ $title ?? 'Praktik Elektronika Medis' }}</title>
    <link rel="stylesheet" href="/css/styles.css"><link rel="stylesheet" href="/css/identity.css"><link rel="stylesheet" href="/css/pages.css">
<link rel="stylesheet" href="/css/a11y.css">
<link rel="stylesheet" href="/css/liquid-glass.css">
</head>
<body><a class="skip-link" href="#main-content">Lewati ke konten utama</a>
<header class="site-header"><div class="identity-bar"><a class="uny-seal" href="{{ route('home', [], false) }}"><span><img src="/assets/logo-uny-reference.png" alt="Lambang UNY"></span></a><div class="institution-name"><strong>Universitas Negeri Yogyakarta</strong><span>Fakultas Teknik · Program Studi Pendidikan Teknik Elektronika</span></div></div>
<div class="platform-bar"><a class="course-brand" href="{{ route('home', [], false) }}"><img class="brand-logo-icon" src="/favicon.svg" alt="" width="24" height="24"><span>Praktik Elektronika Medis</span></a><button class="menu-toggle" aria-label="Buka menu" aria-expanded="false"><span></span><span></span></button><nav class="main-nav" aria-label="Navigasi utama"><a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home', [], false) }}">Beranda</a><a class="{{ request()->routeIs('materi') ? 'active' : '' }}" href="{{ route('materi', [], false) }}">Materi</a><a class="{{ request()->routeIs('praktikum*', 'jobsheet*') ? 'active' : '' }}" href="{{ route('praktikum', [], false) }}">Praktikum</a><a class="{{ request()->routeIs('monitor-trainer') ? 'active' : '' }}" href="{{ route('monitor-trainer', [], false) }}">Monitor Heart Rate (BLE)</a><a class="{{ request()->routeIs('evaluasi*') ? 'active' : '' }}" href="{{ route('evaluasi', [], false) }}">Evaluasi</a><a class="{{ request()->routeIs('laporan*') ? 'active' : '' }}" href="{{ route('laporan', [], false) }}">Unggah Laporan</a><a class="{{ request()->routeIs('asisten-ai*') ? 'active' : '' }}" href="{{ route('asisten-ai', [], false) }}">Asisten AI</a><a class="{{ request()->routeIs('profil-dosen') ? 'active' : '' }}" href="{{ route('profil-dosen', [], false) }}">Profil Dosen</a>
@auth
    @if(auth()->user()->isLecturer())
        <a class="{{ request()->routeIs('dosen.*') ? 'active' : '' }}" href="{{ route('dosen.dashboard', [], false) }}">Dashboard Dosen</a>
    @else
        <a class="{{ request()->routeIs('student.progress') ? 'active' : '' }}" href="{{ route('student.progress', [], false) }}">Progres Saya</a><a class="{{ request()->routeIs('student.notes') ? 'active' : '' }}" href="{{ route('student.notes', [], false) }}">Catatan</a>
    @endif
@endauth
</nav>
@auth
    <form class="logout-form" method="POST" action="{{ route('keluar', [], false) }}">@csrf<button type="submit">Keluar</button></form>
@else
    <a class="header-login" href="{{ route('masuk', [], false) }}">Masuk</a>
@endauth
</div></header><main id="main-content" tabindex="-1">{{ $slot }}</main><script src="/js/script.js"></script><script src="/js/liquid-glass.js" defer></script></body></html>
