@extends('layouts.app')
@section('title', 'Edit Pemilih')
@section('content')
<div class="heading">
    <div>
        <div class="eyebrow">MANAJEMEN PEMILIH</div>
        <h1>Edit Data Pemilih</h1>
        <p class="muted">Perbarui informasi siswa tanpa mengubah riwayat hak pilihnya.</p>
    </div>
    <a class="btn secondary" href="{{ route('admin.voters') }}">Kembali ke daftar</a>
</div>

<form class="card form compact voter-edit-form" method="post" action="{{ route('admin.voters.update', $voter) }}">
    @csrf
    @method('PUT')

    <div class="voter-edit-status">
        <span class="pill {{ $voter->status_memilih ? 'done' : 'wait' }}">
            {{ $voter->status_memilih ? 'Sudah memilih' : 'Belum memilih' }}
        </span>
        <span class="muted">Status suara tidak dapat diubah dari halaman ini.</span>
    </div>

    <label for="voter-name">Nama lengkap</label>
    <input id="voter-name" name="nama" value="{{ old('nama', $voter->nama) }}" required maxlength="100">

    <label for="voter-class">Kelas</label>
    <input id="voter-class" name="kelas" value="{{ old('kelas', $voter->kelas) }}" required maxlength="30">

    <label for="voter-rfid">UID RFID <span class="muted">(opsional)</span></label>
    <input id="voter-rfid" name="rfid_uid" value="{{ old('rfid_uid', $voter->rfid_uid) }}" maxlength="100" placeholder="Kosongkan jika siswa tidak menggunakan RFID">

    <div class="voter-token-note">
        <span>Token pemilih</span>
        <code>{{ $voter->token }}</code>
        <small>Untuk mengganti token, gunakan tombol “Buat token baru” pada daftar pemilih.</small>
    </div>

    <div class="voter-form-actions">
        <a class="btn secondary" href="{{ route('admin.voters') }}">Batal</a>
        <button class="btn" type="submit">Simpan perubahan</button>
    </div>
</form>
@endsection
