@extends('layouts.app')
@section('title', 'Selamat Datang · E-Voting OSIS')
@section('content')
<section class="card welcome-hero">
    <div class="welcome-top">
        <div class="welcome-logo-box">
            <img src="{{ asset('images/logo.svg') }}" alt="Logo OSIS E-Voting" class="welcome-logo">
        </div>
        <div class="welcome-copy">
            <div class="welcome-badge-row">
                <span class="eyebrow">PEMILIHAN KETUA OSIS SEKOLAH</span>
                <span class="pill {{ $status === 'dibuka' ? 'done' : 'wait' }}">
                    {{ $status === 'dibuka' ? '● Pemilihan Dibuka' : '○ Pemilihan Ditutup' }}
                </span>
            </div>
            <h1>Selamat Datang di Portal E-Voting OSIS</h1>
            <p class="muted">
                Wujudkan demokrasi sekolah yang jujur, cepat, dan transparan. Kenali profil serta visi misi para kandidat sebelum masuk menggunakan token pemilih atau kartu RFID Anda.
            </p>
            <div class="welcome-actions">
                <a href="{{ route('login') }}" class="btn btn-lg">Masuk ke Halaman Login →</a>
                <a href="{{ route('admin.login') }}" class="btn secondary btn-lg">Login Admin</a>
            </div>
        </div>
    </div>

    <div class="welcome-metrics">
        <div class="metric-pill">
            <span>Kandidat Terdaftar</span>
            <strong>{{ $candidates->count() }} Paslon</strong>
        </div>
        <div class="metric-pill">
            <span>Total Pemilih</span>
            <strong>{{ $totalVoters }} Siswa</strong>
        </div>
        <div class="metric-pill">
            <span>Suara Masuk</span>
            <strong>{{ $votedCount }} Suara</strong>
        </div>
    </div>
</section>

<section class="guide-grid">
    <article class="card guide-card">
        <span class="pill wait">Langkah 1</span>
        <h2>Siapkan Token / Kartu RFID</h2>
        <p class="muted">Gunakan kode token pemilih dari panitia atau tempelkan kartu RFID siswa saat login.</p>
    </article>
    <article class="card guide-card">
        <span class="pill wait">Langkah 2</span>
        <h2>Pelajari Visi &amp; Misi</h2>
        <p class="muted">Bandingkan gagasan, program kerja, dan profil setiap kandidat Ketua OSIS secara saksama.</p>
    </article>
    <article class="card guide-card">
        <span class="pill done">Langkah 3</span>
        <h2>Berikan Satu Suara Anda</h2>
        <p class="muted">Pilih kandidat terbaik di bilik suara digital. Setiap pemilih hanya dapat memilih satu kali.</p>
    </article>
</section>

<section class="welcome-candidates finalist-stage">
    <div class="finalist-stars"></div>
    <div class="heading">
        <div>
            <div class="stage-overline">PEMILIHAN KETUA OSIS · KENALI PARA CALON</div>
            <h2 class="finalist-section-title">PEMILIHAN KETUA OSIS</h2>
            <p class="finalist-section-copy">Kenali para finalis dan baca visi misi mereka sebelum menentukan pilihan.</p>
        </div>
        <a href="{{ route('login') }}" class="btn finalist-login-button">Masuk untuk Memilih <span aria-hidden="true">→</span></a>
    </div>

    @if($candidates->isNotEmpty())
        <div class="finalist-grid">
            @foreach($candidates as $c)
                @include('partials.candidate-poster', ['candidate' => $c])
            @endforeach
        </div>
    @else
        <div class="finalist-empty">
            <span>✦</span>
            <h2>Kandidat segera hadir</h2>
            <p>Panitia belum menambahkan kandidat untuk pemilihan ini.</p>
        </div>
    @endif
</section>
@endsection
