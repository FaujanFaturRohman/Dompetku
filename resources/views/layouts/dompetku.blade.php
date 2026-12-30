<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0D9488">
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <script>
        if (localStorage.getItem('dompetku_theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>

    <title>{{ $title ?? 'DompetKu' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
            margin: 0;
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        /* === DEFAULT: TAMPILAN HP (MOBILE-FIRST) === */
        .dk-shell {
            display: flex;
            flex-direction: column;
            min-height: 100dvh;
            width: 100%;
            background: #f8fafc;
        }

        .dk-sidebar {
            display: none;
        }

        .dk-main {
            flex: 1;
            width: 100%;
            padding: 20px 18px 112px;
        }

        .dk-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 40;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            border-top: 1px solid #e2e8f0;
        }

        .dk-bottom-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            align-items: center;
            height: 76px;
            padding: 0 8px;
        }

        .dk-bnav-link {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            padding: 6px 4px;
            font-size: 11px;
            font-weight: 600;
            color: #94a3b8;
            text-decoration: none;
            transition: color 0.15s;
        }

        .dk-bnav-link.is-active {
            color: #0d9488;
        }

        .dk-fab-wrap {
            display: flex;
            justify-content: center;
        }

        .dk-fab {
            margin-top: -32px;
            width: 56px;
            height: 56px;
            border-radius: 999px;
            background: #0d9488;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 24px rgba(13, 148, 136, 0.35);
            border: 4px solid #f8fafc;
            text-decoration: none;
        }

        /* === TOMBOL TOGGLE MODE GELAP DI SIDEBAR === */
        .dk-theme-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            margin-top: auto;
            padding: 10px 12px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s;
        }

        .dk-theme-btn:hover {
            background: #f1f5f9;
        }

        /* === TABLET & LAPTOP (LEBAR ≥ 768px) === */
        @media (min-width: 768px) {
            .dk-shell {
                flex-direction: row;
            }

            .dk-bottom-nav {
                display: none;
            }

            .dk-sidebar {
                display: flex;
                flex-direction: column;
                position: sticky;
                top: 0;
                height: 100dvh;
                width: 240px;
                flex-shrink: 0;
                background: #ffffff;
                border-right: 1px solid #e2e8f0;
                padding: 24px 16px;
                gap: 20px;
            }

            .dk-brand {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 0 8px;
                text-decoration: none;
            }

            .dk-brand-icon {
                width: 36px;
                height: 36px;
                border-radius: 12px;
                background: linear-gradient(135deg, #0d9488, #059669);
                color: #fff;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 800;
                font-size: 16px;
            }

            .dk-brand-name {
                font-size: 18px;
                font-weight: 800;
                color: #0f172a;
                letter-spacing: -0.02em;
            }

            .dk-side-cta {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                background: #0d9488;
                color: #fff;
                padding: 12px 14px;
                border-radius: 14px;
                font-size: 13.5px;
                font-weight: 700;
                text-decoration: none;
                box-shadow: 0 6px 16px rgba(13, 148, 136, 0.25);
                transition: background 0.15s;
            }

            .dk-side-cta:hover {
                background: #0f766e;
            }

            .dk-side-nav {
                display: flex;
                flex-direction: column;
                gap: 4px;
            }

            .dk-snav-link {
                display: flex;
                align-items: center;
                gap: 11px;
                padding: 11px 12px;
                border-radius: 12px;
                font-size: 14px;
                font-weight: 600;
                color: #475569;
                text-decoration: none;
                transition: all 0.15s;
            }

            .dk-snav-link:hover {
                background: #f1f5f9;
                color: #0f172a;
            }

            .dk-snav-link.is-active {
                background: #f0fdfa;
                color: #0d9488;
            }

            .dk-main {
                padding: 32px 36px 48px;
                max-width: 920px;
                margin: 0 auto;
            }
        }

        /* === DARK MODE OVERRIDES === */
        html.dark body {
            background: #020617 !important;
            color: #f1f5f9 !important;
        }

        html.dark .dk-shell {
            background: #0b1120 !important;
        }

        html.dark .dk-sidebar,
        html.dark .dk-bottom-nav {
            background: rgba(15, 23, 42, 0.96) !important;
            border-color: #1e293b !important;
        }

        html.dark .dk-brand-name {
            color: #f8fafc !important;
        }

        html.dark .dk-snav-link {
            color: #94a3b8 !important;
        }

        html.dark .dk-snav-link:hover {
            background: #1e293b !important;
            color: #f8fafc !important;
        }

        html.dark .dk-snav-link.is-active {
            background: rgba(13, 148, 136, 0.18) !important;
            color: #2dd4bf !important;
        }

        html.dark .dk-bnav-link.is-active {
            color: #2dd4bf !important;
        }

        html.dark .dk-fab {
            border-color: #0b1120 !important;
        }

        html.dark .dk-theme-btn {
            background: #1e293b !important;
            border-color: #334155 !important;
            color: #e2e8f0 !important;
        }

        html.dark .dk-card,
        html.dark .riw-card,
        html.dark .ch-card,
        html.dark .pf-card,
        html.dark section.mt-7>div.rounded-2xl,
        html.dark section.mt-7 .bg-white {
            background: #0f172a !important;
            border-color: #1e293b !important;
            color: #f1f5f9 !important;
        }

        html.dark .dk-input,
        html.dark .riw-input,
        html.dark .pf-input,
        html.dark .cat-pill {
            background: #1e293b !important;
            border-color: #334155 !important;
            color: #f8fafc !important;
        }

        html.dark .cat-pill.is-selected {
            background: rgba(13, 148, 136, 0.2) !important;
            border-color: #14b8a6 !important;
        }

        html.dark h1,
        html.dark h2,
        html.dark .text-slate-900,
        html.dark .text-slate-800 {
            color: #f8fafc !important;
        }

        html.dark .text-slate-500,
        html.dark .text-slate-600,
        html.dark .text-slate-700 {
            color: #94a3b8 !important;
        }

        html.dark [style*="color:#0f172a"],
        html.dark [style*="color:#1e293b"],
        html.dark [style*="color:#334155"] {
            color: #f1f5f9 !important;
        }

        html.dark [style*="background:#f8fafc"],
        html.dark [style*="background:#fff;"] {
            background: #1e293b !important;
            border-color: #334155 !important;
        }

        html.dark [style*="border-top:1px solid #f1f5f9"],
        html.dark [style*="border-bottom:1px solid #f1f5f9"] {
            border-color: #1e293b !important;
        }
    </style>
</head>

<>

    <div class="dk-shell">

        {{-- Sidebar Kiri (hanya muncul di Tablet & Laptop) --}}
        <aside class="dk-sidebar">
            <a href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}" class="dk-brand">
                <span class="dk-brand-icon">D</span>
                <span class="dk-brand-name">DompetKu</span>
            </a>

            <a href="{{ Route::has('transactions.create') ? route('transactions.create') : '#' }}" class="dk-side-cta">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                </svg>
                Catat Transaksi
            </a>

            <nav class="dk-side-nav">
                <a href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}"
                    class="dk-snav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6.5h-5V21H4a1 1 0 01-1-1v-9.5z" />
                    </svg>
                    Beranda
                </a>

                <a href="{{ Route::has('transactions.index') ? route('transactions.index') : '#' }}"
                    class="dk-snav-link {{ request()->routeIs('transactions.index', 'transactions.edit') ? 'is-active' : '' }}">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 5h11M9 12h11M9 19h11M4 5h.01M4 12h.01M4 19h.01" />
                    </svg>
                    Riwayat
                </a>

                <a href="{{ Route::has('charts.index') ? route('charts.index') : '#' }}"
                    class="dk-snav-link {{ request()->routeIs('charts.*') ? 'is-active' : '' }}">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 20V10m6 10V4m6 16v-7m4 7H2" />
                    </svg>
                    Grafik
                </a>

                <a href="{{ Route::has('profile.index') ? route('profile.index') : '#' }}"
                    class="dk-snav-link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 20a8 8 0 0116 0" />
                    </svg>
                    Profil
                </a>
            </nav>

            <button type="button" class="dk-theme-btn" onclick="toggleDompetkuTheme()">
                <span class="dk-theme-label">Mode Gelap</span>
                <span class="dk-theme-icon">🌙</span>
            </button>
        </aside>

        {{-- Isi Halaman --}}
        <main class="dk-main">
            {{ $slot }}
        </main>

        {{-- Navigasi Bawah (hanya muncul di HP) --}}
        <nav class="dk-bottom-nav">
            <div class="dk-bottom-grid">
                <a href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}"
                    class="dk-bnav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.9"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6.5h-5V21H4a1 1 0 01-1-1v-9.5z" />
                    </svg>
                    <span>Beranda</span>
                </a>

                <a href="{{ Route::has('transactions.index') ? route('transactions.index') : '#' }}"
                    class="dk-bnav-link {{ request()->routeIs('transactions.index', 'transactions.edit') ? 'is-active' : '' }}">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.9"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 5h11M9 12h11M9 19h11M4 5h.01M4 12h.01M4 19h.01" />
                    </svg>
                    <span>Riwayat</span>
                </a>

                <div class="dk-fab-wrap">
                    <a href="{{ Route::has('transactions.create') ? route('transactions.create') : '#' }}"
                        aria-label="Tambah transaksi" class="dk-fab">
                        <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2.4"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                        </svg>
                    </a>
                </div>

                <a href="{{ Route::has('charts.index') ? route('charts.index') : '#' }}"
                    class="dk-bnav-link {{ request()->routeIs('charts.*') ? 'is-active' : '' }}">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.9"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 20V10m6 10V4m6 16v-7m4 7H2" />
                    </svg>
                    <span>Grafik</span>
                </a>

                <a href="{{ Route::has('profile.index') ? route('profile.index') : '#' }}"
                    class="dk-bnav-link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.9"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 20a8 8 0 0116 0" />
                    </svg>
                    <span>Profil</span>
                </a>
            </div>
        </nav>

    </div>

    <script>
        function syncThemeLabels() {
            const isDark = document.documentElement.classList.contains('dark');
            document.querySelectorAll('.dk-theme-label').forEach((el) => {
                el.textContent = isDark ? 'Mode Terang' : 'Mode Gelap';
            });
            document.querySelectorAll('.dk-theme-icon').forEach((el) => {
                el.textContent = isDark ? '☀️' : '🌙';
            });
        }

        function toggleDompetkuTheme() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('dompetku_theme', isDark ? 'dark' : 'light');
            syncThemeLabels();
        }

        syncThemeLabels();
    </script>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js');
            });
        }
    </script>
</body>

</html>