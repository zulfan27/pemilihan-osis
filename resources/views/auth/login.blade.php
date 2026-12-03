@extends('layouts.app')
@section('title', 'Login E-Voting OSIS')
@section('content')
@php
    $metode = old('metode', $defaultMetode ?? 'token');
    if (!in_array($metode, ['token', 'rfid', 'admin'], true)) {
        $metode = 'token';
    }
    $isAdmin = $metode === 'admin';
    $subtitleMap = [
        'token' => 'Masuk ke bilik suara menggunakan token pemilih.',
        'rfid' => 'Masuk ke bilik suara menggunakan kartu RFID.',
        'admin' => 'Masuk ke panel administrator menggunakan username dan password admin.',
    ];
@endphp
<section class="login card">
    <div class="eyebrow">PEMILIHAN OSIS SEKOLAH</div>
    <h1>Suara Anda Menentukan Masa Depan</h1>
    <p class="muted" id="login-subtitle">{{ $subtitleMap[$metode] }}</p>

    <form id="login-form" method="post" action="{{ route('login.process') }}">
        @csrf
        <label for="metode">Metode login</label>
        <select name="metode" id="metode">
            <option value="token" @selected($metode === 'token')>Token pemilih</option>
            <option value="rfid" @selected($metode === 'rfid')>Kartu RFID</option>
            <option value="admin" @selected($metode === 'admin')>Admin</option>
        </select>

        <div id="voter-fields" class="field-group" @if($isAdmin) hidden @endif>
            <label for="identifier" id="identifier-label">{{ $metode === 'rfid' ? 'UID Kartu RFID' : 'Token pemilih' }}</label>
            <input
                name="identifier"
                id="identifier"
                value="{{ old('identifier') }}"
                placeholder="{{ $metode === 'rfid' ? 'Tempel kartu RFID atau ketik UID' : 'Masukkan token pemilih' }}"
                autocomplete="off"
                autocapitalize="off"
                spellcheck="false"
                @disabled($isAdmin)
                @required(!$isAdmin)
                @if(!$isAdmin) autofocus @endif
            >
        </div>

        <div id="admin-fields" class="field-group" @if(!$isAdmin) hidden @endif>
            <label for="username">Username admin</label>
            <input
                name="username"
                id="username"
                value="{{ old('username') }}"
                autocomplete="username"
                placeholder="Masukkan username admin"
                @disabled(!$isAdmin)
                @required($isAdmin)
                @if($isAdmin) autofocus @endif
            >

            <label for="password">Password admin</label>
            <input
                type="password"
                name="password"
                id="password"
                autocomplete="current-password"
                placeholder="Masukkan password admin"
                @disabled(!$isAdmin)
                @required($isAdmin)
            >
        </div>

        <button class="btn full">Masuk ke sistem →</button>
    </form>

    <div class="note" id="rfid-note" @if($metode !== 'rfid') hidden @endif>
        Pilih metode RFID, lalu tempelkan kartu saat kolom UID aktif. Login akan dikirim otomatis setelah UID terbaca.
    </div>
</section>

<script>
(function () {
    const select = document.getElementById('metode');
    const subtitle = document.getElementById('login-subtitle');
    const voterFields = document.getElementById('voter-fields');
    const adminFields = document.getElementById('admin-fields');
    const identifierLabel = document.getElementById('identifier-label');
    const identifierInput = document.getElementById('identifier');
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');
    const rfidNote = document.getElementById('rfid-note');
    const loginForm = document.getElementById('login-form');
    const submitButton = loginForm.querySelector('button[type="submit"], button:not([type])');
    let scanTimeout = null;
    let isSubmitting = false;

    const config = {
        token: {
            subtitle: 'Masuk ke bilik suara menggunakan token pemilih.',
            label: 'Token pemilih',
            placeholder: 'Masukkan token pemilih',
        },
        rfid: {
            subtitle: 'Masuk ke bilik suara menggunakan kartu RFID.',
            label: 'UID Kartu RFID',
            placeholder: 'Tempel kartu RFID atau ketik UID',
        },
        admin: {
            subtitle: 'Masuk ke panel administrator menggunakan username dan password admin.',
        },
    };

    function syncLoginMethod(shouldFocus) {
        const mode = select.value;
        const isAdmin = mode === 'admin';
        const cfg = config[mode] || config.token;

        subtitle.textContent = cfg.subtitle;

        voterFields.hidden = isAdmin;
        identifierInput.disabled = isAdmin;
        identifierInput.required = !isAdmin;

        adminFields.hidden = !isAdmin;
        usernameInput.disabled = !isAdmin;
        usernameInput.required = isAdmin;
        passwordInput.disabled = !isAdmin;
        passwordInput.required = isAdmin;

        if (!isAdmin) {
            identifierLabel.textContent = cfg.label;
            identifierInput.placeholder = cfg.placeholder;
        }

        rfidNote.hidden = mode !== 'rfid';

        if (shouldFocus) {
            (isAdmin ? usernameInput : identifierInput).focus();
        }
    }

    select.addEventListener('change', function () {
        window.clearTimeout(scanTimeout);
        syncLoginMethod(true);
    });

    function submitRfidLogin() {
        if (select.value !== 'rfid' || isSubmitting || !identifierInput.value.trim()) {
            return;
        }

        if (!loginForm.reportValidity()) {
            return;
        }

        loginForm.requestSubmit(submitButton);
    }

    identifierInput.addEventListener('input', function () {
        window.clearTimeout(scanTimeout);

        if (select.value === 'rfid' && identifierInput.value.trim()) {
            scanTimeout = window.setTimeout(submitRfidLogin, 400);
        }
    });

    identifierInput.addEventListener('keydown', function (event) {
        if (event.key !== 'Enter' || select.value !== 'rfid') {
            return;
        }

        event.preventDefault();
        window.clearTimeout(scanTimeout);
        submitRfidLogin();
    });

    loginForm.addEventListener('submit', function () {
        isSubmitting = true;
        submitButton.disabled = true;
        submitButton.textContent = select.value === 'rfid' ? 'Memproses RFID...' : 'Memproses...';
    });

    window.addEventListener('pageshow', function () {
        isSubmitting = false;
        submitButton.disabled = false;
        submitButton.textContent = 'Masuk ke sistem →';
        syncLoginMethod(false);
    });

    syncLoginMethod(false);
})();
</script>
@endsection
