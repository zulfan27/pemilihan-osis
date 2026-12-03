<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'E-Voting OSIS')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <script>
        const savedTheme = localStorage.getItem('evoting-theme');
        document.documentElement.dataset.theme = savedTheme === 'dark' ? 'dark' : 'light';
    </script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="top">
    <a href="{{ route('welcome') }}" class="brand">
        <img src="{{ asset('images/logo.svg') }}" alt="Logo E-Voting OSIS" class="brand-logo">
        <span class="brand-text">
            <strong>E-VOTING OSIS</strong>
            <small>PEMILIHAN KETUA OSIS SEKOLAH</small>
        </span>
    </a>

    <div class="top-actions">
        @if(session('role') === 'admin')
            <nav aria-label="Navigasi admin">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('admin.kandidat.index') }}" class="{{ request()->routeIs('admin.kandidat.*') ? 'active' : '' }}">Kandidat</a>
                <a href="{{ route('admin.voters') }}" class="{{ request()->routeIs('admin.voters*') ? 'active' : '' }}">Pemilih</a>
                <a href="{{ route('admin.results') }}" class="{{ request()->routeIs('admin.results') ? 'active' : '' }}">Hasil</a>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button class="link" type="submit">Keluar</button>
                </form>
            </nav>
        @elseif(session('role') === 'voter')
            <nav aria-label="Navigasi pemilih">
                <a href="{{ route('voter.ballot') }}" class="{{ request()->routeIs('voter.ballot') ? 'active' : '' }}">Bilik Suara</a>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button class="link" type="submit">Keluar</button>
                </form>
            </nav>
        @else
            <nav aria-label="Navigasi utama">
                <a href="{{ route('welcome') }}" class="{{ request()->routeIs('welcome') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Login Pemilih</a>
                <a href="{{ route('admin.login') }}" class="{{ request()->routeIs('admin.login') ? 'active' : '' }}">Admin</a>
            </nav>
        @endif
        <button class="theme-toggle" id="theme-toggle" type="button" aria-pressed="false" aria-label="Aktifkan mode gelap">
            <span class="theme-toggle-icon" aria-hidden="true">☾</span>
            <span class="theme-toggle-label">Mode gelap</span>
        </button>
    </div>
</header>

<main class="container">
    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $e)
                <div>{{ $e }}</div>
            @endforeach
        </div>
    @endif
    @yield('content')
</main>

<footer>© {{ date('Y') }} Pemilihan Ketua OSIS · Sistem E-Voting Sekolah</footer>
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
