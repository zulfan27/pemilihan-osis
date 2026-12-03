<?php $__env->startSection('title', 'Login E-Voting OSIS'); ?>
<?php $__env->startSection('content'); ?>
<?php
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
?>
<section class="login card">
    <div class="eyebrow">PEMILIHAN OSIS SEKOLAH</div>
    <h1>Suara Anda Menentukan Masa Depan</h1>
    <p class="muted" id="login-subtitle"><?php echo e($subtitleMap[$metode]); ?></p>

    <form id="login-form" method="post" action="<?php echo e(route('login.process')); ?>">
        <?php echo csrf_field(); ?>
        <label for="metode">Metode login</label>
        <select name="metode" id="metode">
            <option value="token" <?php if($metode === 'token'): echo 'selected'; endif; ?>>Token pemilih</option>
            <option value="rfid" <?php if($metode === 'rfid'): echo 'selected'; endif; ?>>Kartu RFID</option>
            <option value="admin" <?php if($metode === 'admin'): echo 'selected'; endif; ?>>Admin</option>
        </select>

        <div id="voter-fields" class="field-group" <?php if($isAdmin): ?> hidden <?php endif; ?>>
            <label for="identifier" id="identifier-label"><?php echo e($metode === 'rfid' ? 'UID Kartu RFID' : 'Token pemilih'); ?></label>
            <input
                name="identifier"
                id="identifier"
                value="<?php echo e(old('identifier')); ?>"
                placeholder="<?php echo e($metode === 'rfid' ? 'Tempel kartu RFID atau ketik UID' : 'Masukkan token pemilih'); ?>"
                autocomplete="off"
                autocapitalize="off"
                spellcheck="false"
                <?php if($isAdmin): echo 'disabled'; endif; ?>
                <?php if(!$isAdmin): echo 'required'; endif; ?>
                <?php if(!$isAdmin): ?> autofocus <?php endif; ?>
            >
        </div>

        <div id="admin-fields" class="field-group" <?php if(!$isAdmin): ?> hidden <?php endif; ?>>
            <label for="username">Username admin</label>
            <input
                name="username"
                id="username"
                value="<?php echo e(old('username')); ?>"
                autocomplete="username"
                placeholder="Masukkan username admin"
                <?php if(!$isAdmin): echo 'disabled'; endif; ?>
                <?php if($isAdmin): echo 'required'; endif; ?>
                <?php if($isAdmin): ?> autofocus <?php endif; ?>
            >

            <label for="password">Password admin</label>
            <input
                type="password"
                name="password"
                id="password"
                autocomplete="current-password"
                placeholder="Masukkan password admin"
                <?php if(!$isAdmin): echo 'disabled'; endif; ?>
                <?php if($isAdmin): echo 'required'; endif; ?>
            >
        </div>

        <button class="btn full">Masuk ke sistem →</button>
    </form>

    <div class="note" id="rfid-note" <?php if($metode !== 'rfid'): ?> hidden <?php endif; ?>>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\evoting-osis\resources\views/auth/login.blade.php ENDPATH**/ ?>