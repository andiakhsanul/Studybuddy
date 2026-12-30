<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:image" content="{{ asset('images/studybuddy-logo.png') }}">
    <title>{{ $title ?? 'Admin' }} — StudyBuddy Admin</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/studybuddy.css') }}?v={{ filemtime(public_path('css/studybuddy.css')) }}">
    @stack('head')
</head>

<body>
    @php
        $authUser = Auth::user();
        $displayName = $namaUser ?? ($authUser->NAMA ?? 'Admin');
        $initials = collect(explode(' ', trim($displayName)))
            ->filter()
            ->take(2)
            ->map(fn($part) => strtoupper(substr($part, 0, 1)))
            ->implode('');
    @endphp

    <div id="sb-toast-region" class="sb-toast-region" aria-live="polite"></div>
    <div id="sb-drawer-backdrop" class="sb-drawer-backdrop"></div>

    <div class="sb-shell">
        <aside id="sb-sidebar" class="sb-sidebar" aria-label="Navigasi admin">
            <div class="sb-sidebar-header">
                <a href="{{ route('adminPage') }}" class="sb-brand">
                    <img src="{{ asset('images/studybuddy-logo.svg') }}" alt="StudyBuddy" width="30" height="30">
                    <span class="sb-brand-text">StudyBuddy</span>
                    <span class="sb-brand-role">Admin</span>
                </a>
                <button type="button" id="sb-sidebar-collapse"
                    class="sb-btn sb-btn-ghost sb-btn-icon-sm sb-desktop-collapse-btn"
                    title="Ciutkan atau lebarkan sidebar" aria-label="Ciutkan sidebar">
                    <x-icon name="chevron-left" :size="16" class="sb-collapse-icon" />
                </button>
                <button type="button" data-sb-drawer-close
                    class="sb-btn sb-btn-ghost sb-btn-icon-sm sb-mobile-menu-btn" aria-label="Tutup menu">
                    <x-icon name="x" :size="18" />
                </button>
            </div>

            <nav class="sb-sidebar-nav">
                <span class="sb-nav-label">Ringkasan</span>
                <a href="{{ route('adminPage') }}"
                    class="sb-nav-item {{ request()->routeIs('adminPage') ? 'is-active' : '' }}">
                    <x-icon name="bar-chart" :size="18" />
                    <span class="sb-nav-text">Analitik</span>
                </a>

                <span class="sb-nav-label" style="margin-top: 8px;">Manajemen Data</span>
                <a href="{{ route('usersadmin') }}"
                    class="sb-nav-item {{ request()->routeIs('usersadmin') ? 'is-active' : '' }}">
                    <x-icon name="users" :size="18" />
                    <span class="sb-nav-text">Pengguna</span>
                </a>
                <a href="{{ route('kategoriadmin') }}"
                    class="sb-nav-item {{ request()->routeIs('kategoriadmin') ? 'is-active' : '' }}">
                    <x-icon name="tag" :size="18" />
                    <span class="sb-nav-text">Kategori</span>
                </a>
                <a href="{{ route('tugasadmin') }}"
                    class="sb-nav-item {{ request()->routeIs('tugasadmin') ? 'is-active' : '' }}">
                    <x-icon name="list-checks" :size="18" />
                    <span class="sb-nav-text">Tugas Siswa</span>
                </a>

                <span class="sb-nav-label" style="margin-top: 8px;">Tampilan Siswa</span>
                <a href="{{ route('home') }}" class="sb-nav-item">
                    <x-icon name="home" :size="18" />
                    <span class="sb-nav-text">Buka Ruang Siswa</span>
                </a>
            </nav>

            <div class="sb-sidebar-footer">
                <div class="sb-user-chip">
                    <span class="sb-avatar">{{ $initials ?: 'AD' }}</span>
                    <div class="sb-user-meta">
                        <div class="sb-user-name">{{ $displayName }}</div>
                        <div class="sb-user-sub">Administrator</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sb-nav-item sb-btn-full" style="width: 100%; border: 1px solid var(--sb-border);">
                        <x-icon name="logout" :size="17" />
                        <span class="sb-nav-text">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="sb-main">
            <header class="sb-topbar">
                <div class="sb-topbar-left">
                    <button type="button" data-sb-drawer-open
                        class="sb-btn sb-btn-ghost sb-btn-icon sb-mobile-menu-btn" aria-label="Buka navigasi">
                        <x-icon name="menu" :size="20" />
                    </button>
                    <h1 class="sb-page-title">@yield('page-title', $title ?? 'Panel Admin')</h1>
                </div>
                <div class="sb-topbar-actions">
                    @yield('topbar-actions')
                </div>
            </header>

            <main class="sb-content">
                <x-flash-alerts />
                @yield('content')
            </main>

            <footer class="sb-footer">
                <span>&copy; {{ date('Y') }} StudyBuddy Admin Console</span>
                <span class="sb-mono">v1.0</span>
            </footer>
        </div>
    </div>

    @include('partials.confirm-modal')
    @stack('modals')

    <script src="{{ asset('js/studybuddy.js') }}?v={{ filemtime(public_path('js/studybuddy.js')) }}" defer></script>
    @stack('scripts')
</body>

</html>
