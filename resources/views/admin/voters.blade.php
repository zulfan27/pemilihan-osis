@extends('layouts.app')
@section('title', 'Data Pemilih')
@section('content')
<div class="heading voters-heading">
    <div>
        <div class="eyebrow">MANAJEMEN PEMILIH</div>
        <h1>Data Pemilih</h1>
        <p class="muted">Kelola profil siswa, token akses, dan status hak pilih.</p>
    </div>
    <span class="election-badge">{{ $voters->count() }} siswa terdaftar</span>
</div>

<form class="card form compact voter-create-form" method="post" action="{{ route('admin.voters.store') }}">
    @csrf
    <div>
        <h2>Tambah siswa</h2>
        <p class="muted">Token pemilih akan dibuat otomatis setelah data disimpan.</p>
    </div>
    <label for="new-voter-name">Nama lengkap</label>
    <input id="new-voter-name" name="nama" value="{{ old('nama') }}" required maxlength="100">
    <label for="new-voter-class">Kelas</label>
    <input id="new-voter-class" name="kelas" value="{{ old('kelas') }}" required maxlength="30">
    <label for="new-voter-rfid">UID RFID <span class="muted">(opsional)</span></label>
    <input id="new-voter-rfid" name="rfid_uid" value="{{ old('rfid_uid') }}" maxlength="100" placeholder="Tempel kartu atau ketik UID">
    <button class="btn" type="submit">Tambah pemilih &amp; buat token</button>
</form>

<section class="card tablewrap voter-table-card">
    <div class="table-card-heading">
        <div>
            <h2>Daftar siswa</h2>
            <p class="muted">Edit nama, kelas, atau UID RFID tanpa mengubah status suara.</p>
        </div>
    </div>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Token</th>
                <th>UID RFID</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($voters as $voter)
                <tr>
                    <td><strong>{{ $voter->nama }}</strong></td>
                    <td>{{ $voter->kelas }}</td>
                    <td><code>{{ $voter->token }}</code></td>
                    <td>{{ $voter->rfid_uid ?: '—' }}</td>
                    <td>
                        <span class="pill {{ $voter->status_memilih ? 'done' : 'wait' }}">
                            {{ $voter->status_memilih ? 'Sudah memilih' : 'Belum memilih' }}
                        </span>
                    </td>
                    <td>
                        <div class="voter-actions">
                            <a class="btn secondary voter-action-button" href="{{ route('admin.voters.edit', $voter) }}">Edit</a>
                            <form method="post" action="{{ route('admin.voters.token', $voter) }}" onsubmit="return confirm('Buat token baru untuk {{ $voter->nama }}? Token lama tidak akan berlaku.')">
                                @csrf
                                <button class="link voter-token-button" type="submit">Buat token baru</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td class="table-empty" colspan="6">Belum ada data pemilih. Tambahkan siswa melalui formulir di atas.</td></tr>
            @endforelse
        </tbody>
    </table>
</section>
@endsection
