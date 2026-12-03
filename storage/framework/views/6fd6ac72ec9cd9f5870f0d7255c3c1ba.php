<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'E-Voting OSIS'); ?></title>
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('images/logo.svg')); ?>">
    <script>
        const savedTheme = localStorage.getItem('evoting-theme');
        document.documentElement.dataset.theme = savedTheme === 'dark' ? 'dark' : 'light';
    </script>
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
<header class="top">
    <a href="<?php echo e(route('welcome')); ?>" class="brand">
        <img src="<?php echo e(asset('images/logo.svg')); ?>" alt="Logo E-Voting OSIS" class="brand-logo">
        <span class="brand-text">
            <strong>E-VOTING OSIS</strong>
            <small>PEMILIHAN KETUA OSIS SEKOLAH</small>
        </span>
    </a>

    <div class="top-actions">
        <?php if(session('role') === 'admin'): ?>
            <nav aria-label="Navigasi admin">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">Dashboard</a>
                <a href="<?php echo e(route('admin.kandidat.index')); ?>" class="<?php echo e(request()->routeIs('admin.kandidat.*') ? 'active' : ''); ?>">Kandidat</a>
                <a href="<?php echo e(route('admin.voters')); ?>" class="<?php echo e(request()->routeIs('admin.voters*') ? 'active' : ''); ?>">Pemilih</a>
                <a href="<?php echo e(route('admin.results')); ?>" class="<?php echo e(request()->routeIs('admin.results') ? 'active' : ''); ?>">Hasil</a>
                <form method="post" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="link" type="submit">Keluar</button>
                </form>
            </nav>
        <?php elseif(session('role') === 'voter'): ?>
            <nav aria-label="Navigasi pemilih">
                <a href="<?php echo e(route('voter.ballot')); ?>" class="<?php echo e(request()->routeIs('voter.ballot') ? 'active' : ''); ?>">Bilik Suara</a>
                <form method="post" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="link" type="submit">Keluar</button>
                </form>
            </nav>
        <?php else: ?>
            <nav aria-label="Navigasi utama">
                <a href="<?php echo e(route('welcome')); ?>" class="<?php echo e(request()->routeIs('welcome') ? 'active' : ''); ?>">Beranda</a>
                <a href="<?php echo e(route('login')); ?>" class="<?php echo e(request()->routeIs('login') ? 'active' : ''); ?>">Login Pemilih</a>
                <a href="<?php echo e(route('admin.login')); ?>" class="<?php echo e(request()->routeIs('admin.login') ? 'active' : ''); ?>">Admin</a>
            </nav>
        <?php endif; ?>
        <button class="theme-toggle" id="theme-toggle" type="button" aria-pressed="false" aria-label="Aktifkan mode gelap">
            <span class="theme-toggle-icon" aria-hidden="true">☾</span>
            <span class="theme-toggle-label">Mode gelap</span>
        </button>
    </div>
</header>

<main class="container">
    <?php if(session('success')): ?>
        <div class="alert success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert error"><?php echo e(session('error')); ?></div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="alert error">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div><?php echo e($e); ?></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
    <?php echo $__env->yieldContent('content'); ?>
</main>

<footer>© <?php echo e(date('Y')); ?> Pemilihan Ketua OSIS · Sistem E-Voting Sekolah</footer>
<script>
(function () {
    const root = document.documentElement;
    const toggle = document.getElementById('theme-toggle');
    const icon = toggle.querySelector('.theme-toggle-icon');
    const label = toggle.querySelector('.theme-toggle-label');

    function syncThemeButton() {
        const isDark = root.dataset.theme === 'dark';
        toggle.setAttribute('aria-pressed', String(isDark));
        toggle.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
        icon.textContent = isDark ? '☀' : '☾';
        label.textContent = isDark ? 'Mode terang' : 'Mode gelap';
    }

    toggle.addEventListener('click', function () {
        const nextTheme = root.dataset.theme === 'dark' ? 'light' : 'dark';
        root.dataset.theme = nextTheme;
        localStorage.setItem('evoting-theme', nextTheme);
        syncThemeButton();
    });

    window.addEventListener('storage', function (event) {
        if (event.key !== 'evoting-theme') return;
        root.dataset.theme = event.newValue === 'dark' ? 'dark' : 'light';
        syncThemeButton();
    });

    syncThemeButton();
})();
</script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\evoting-osis\resources\views\layouts\app.blade.php ENDPATH**/ ?>