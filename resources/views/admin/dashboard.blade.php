@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="admin-dashboard">
    <div class="heading dashboard-heading">
        <div>
            <div class="eyebrow">PANEL ADMINISTRATOR</div>
            <h1>Dashboard Pemilihan</h1>
            <p class="muted">Ringkasan dan pengaturan pemilihan Ketua OSIS.</p>
        </div>
        <span class="election-badge {{ $setting->status_pemilihan === 'dibuka' ? 'is-open' : 'is-closed' }}">
            <i></i>{{ $setting->status_pemilihan === 'dibuka' ? 'Pemilihan dibuka' : 'Pemilihan ditutup' }}
        </span>
    </div>

    <div class="stats dashboard-stats">
        <div class="stat"><span>Total pemilih</span><strong>{{ $total }}</strong><small>Siswa terdaftar</small></div>
        <div class="stat"><span>Sudah memilih</span><strong>{{ $sudah }}</strong><small>Suara telah masuk</small></div>
        <div class="stat"><span>Belum memilih</span><strong>{{ $total - $sudah }}</strong><small>Masih memiliki hak pilih</small></div>
        <div class="stat"><span>Partisipasi</span><strong>{{ $total ? round($sudah / $total * 100, 1) : 0 }}%</strong><small>{{ $candidateCount }} kandidat terdaftar</small></div>
    </div>

    <div class="grid two dashboard-panels">
        <section class="card election-control">
            <div class="panel-heading">
                <div>
                    <span class="panel-icon">◉</span>
                    <h2>Kontrol pemilihan</h2>
                </div>
                <span class="election-badge {{ $setting->status_pemilihan === 'dibuka' ? 'is-open' : 'is-closed' }}">
                    {{ strtoupper($setting->status_pemilihan) }}
                </span>
            </div>
            <p class="muted">Atur apakah siswa sudah dapat masuk ke bilik suara.</p>
            <form method="post" action="{{ route('admin.settings') }}" class="election-form">
                @csrf
                <label for="status-pemilihan">Status pemilihan</label>
                <select id="status-pemilihan" name="status_pemilihan" required>
                    <option value="dibuka" @selected($setting->status_pemilihan === 'dibuka')>Dibuka — siswa dapat memilih</option>
                    <option value="ditutup" @selected($setting->status_pemilihan === 'ditutup')>Ditutup — suara tidak dapat dikirim</option>
                </select>
                <button class="btn btn-lg" type="submit">Simpan status pemilihan</button>
            </form>
            <p class="control-hint">Status saat ini tersimpan: <strong>{{ $setting->status_pemilihan === 'dibuka' ? 'Dibuka' : 'Ditutup' }}</strong></p>
        </section>

        <section class="card admin-shortcuts">
            <div class="panel-heading">
                <div>
                    <span class="panel-icon">✦</span>
                    <h2>Kelola pemilihan</h2>
                </div>
            </div>
            <a href="{{ route('admin.kandidat.index') }}" class="shortcut-link">
                <span class="shortcut-icon">01</span>
                <span><strong>Data kandidat</strong><small>Tambah foto, visi, dan misi kandidat</small></span>
                <b>→</b>
            </a>
            <a href="{{ route('admin.voters') }}" class="shortcut-link">
                <span class="shortcut-icon">02</span>
                <span><strong>Data pemilih</strong><small>Kelola siswa dan token akses</small></span>
                <b>→</b>
            </a>
            <a href="{{ route('admin.results') }}" class="shortcut-link">
                <span class="shortcut-icon">03</span>
                <span><strong>Hasil pemilihan</strong><small>Lihat hasil setelah pemilihan ditutup</small></span>
                <b>→</b>
            </a>
        </section>
    </div>
</div>
@endsection
