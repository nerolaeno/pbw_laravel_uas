<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Berita SMA Cakrawala Nusantara')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f6f7ff;
            --surface: #ffffff;
            --surface-soft: #eef2ff;
            --line: #d9def5;
            --primary: #1637a2;
            --primary-dark: #0e2674;
            --text: #0f172a;
            --muted: #5f6b85;
            --danger: #d92d20;
            --shadow: 0 20px 60px rgba(15, 23, 42, 0.08);
            --radius-lg: 28px;
            --radius-md: 20px;
            --radius-sm: 14px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: "Plus Jakarta Sans", "Segoe UI", sans-serif;
            background:
                radial-gradient(circle at top left, rgba(66, 102, 241, 0.08), transparent 30%),
                linear-gradient(180deg, #fbfbff 0%, #f3f5ff 100%);
            color: var(--text);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            display: block;
            max-width: 100%;
        }

        .site-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .public-header {
            position: sticky;
            top: 0;
            z-index: 20;
            background: rgba(251, 251, 255, 0.86);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(217, 222, 245, 0.9);
        }

        .public-header__inner,
        .page-container,
        .public-footer__inner {
            width: min(1280px, calc(100% - 48px));
            margin: 0 auto;
        }

        .public-header__inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            min-height: 82px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            font-weight: 800;
            font-size: 18px;
            letter-spacing: -0.03em;
            color: var(--primary);
        }

        .brand__mark {
            width: 34px;
            height: 34px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, rgba(22, 55, 162, 0.14), rgba(22, 55, 162, 0.02));
        }

        .brand__text {
            display: flex;
            flex-direction: column;
            line-height: 1;
        }

        .brand__title {
            font-size: 17px;
            color: var(--muted);
            font-weight: 700;
        }

        .brand__name {
            font-size: 19px;
            color: var(--primary);
            margin-top: 3px;
        }

        .public-nav {
            display: flex;
            align-items: center;
            gap: 28px;
            color: #2d3a58;
            font-size: 14px;
            font-weight: 600;
        }

        .public-nav a {
            position: relative;
            padding: 8px 0;
        }

        .public-nav a.is-active::after,
        .public-nav a:hover::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: -3px;
            height: 3px;
            border-radius: 999px;
            background: var(--primary);
        }

        .header-tools {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-left: auto;
        }

        .search-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 260px;
            padding: 14px 18px;
            border: 1px solid rgba(217, 222, 245, 0.95);
            border-radius: 18px;
            background: rgba(238, 242, 255, 0.55);
            color: var(--muted);
        }

        .avatar {
            width: 44px;
            height: 44px;
            border-radius: 16px;
            overflow: hidden;
            border: 2px solid rgba(22, 55, 162, 0.12);
            box-shadow: 0 12px 26px rgba(22, 55, 162, 0.16);
            background: linear-gradient(135deg, #c9d5ff, #f6f8ff);
        }

        .admin-entry {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 13px 18px;
            border-radius: 16px;
            background: linear-gradient(135deg, #2343b5 0%, #14359f 100%);
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
            box-shadow: 0 14px 28px rgba(20, 53, 159, 0.18);
        }

        .page-container {
            padding: 24px 0 52px;
            flex: 1;
        }

        .public-footer {
            margin-top: auto;
            background: #1f2a44;
            color: rgba(255, 255, 255, 0.9);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .public-footer__inner {
            padding: 44px 0 24px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1fr;
            gap: 28px;
        }

        .footer-card h4,
        .footer-brand {
            margin: 0 0 16px;
            font-size: 14px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.78);
        }

        .footer-brand-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
            font-size: 24px;
            font-weight: 800;
        }

        .footer-links {
            display: grid;
            gap: 12px;
        }

        .footer-meta {
            margin-top: 34px;
            padding-top: 22px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            color: rgba(255, 255, 255, 0.72);
            font-size: 14px;
        }

        @media (max-width: 1100px) {
            .public-header__inner {
                flex-wrap: wrap;
                padding: 14px 0;
            }

            .public-nav {
                order: 3;
                width: 100%;
                overflow-x: auto;
                padding-bottom: 6px;
            }

            .header-tools {
                margin-left: 0;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 720px) {
            .public-header__inner,
            .page-container,
            .public-footer__inner {
                width: min(100% - 28px, 1280px);
            }

            .search-pill {
                min-width: 0;
                width: 100%;
            }

            .header-tools {
                width: 100%;
            }

            .footer-grid,
            .footer-meta {
                grid-template-columns: 1fr;
                display: grid;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="site-shell">
        <header class="public-header">
            <div class="public-header__inner">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand__mark">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M3 8.5L12 3l9 5.5-9 5.5L3 8.5Z" stroke="#1637A2" stroke-width="1.8" stroke-linejoin="round"/>
                            <path d="M6 10.5V16l6 3.5 6-3.5v-5.5" stroke="#1637A2" stroke-width="1.8" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="brand__text">
                        <span class="brand__title">Portal Berita Resmi</span>
                        <span class="brand__name">SMA Cakrawala Nusantara</span>
                    </span>
                </a>

                <div class="header-tools">
                    <form action="{{ route('home') }}" method="GET" class="search-pill">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="11" cy="11" r="6.5" stroke="#5F6B85" stroke-width="1.8"/>
                            <path d="M16 16L21 21" stroke="#5F6B85" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari berita SMA Cakrawala Nusantara..."
                            aria-label="Cari berita"
                            style="width:100%;border:none;outline:none;background:transparent;font:inherit;color:#0f172a;"
                        >
                    </form>
                    <a href="{{ url('/admin') }}" class="admin-entry">Masuk Admin</a>
                </div>
            </div>
        </header>

        <main class="page-container">
            @yield('content')
        </main>

        <footer id="footer" class="public-footer">
            <div class="public-footer__inner">
                <div class="footer-grid">
                    <div class="footer-card">
                        <div class="footer-brand-row">
                            <span class="brand__mark">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M3 8.5L12 3l9 5.5-9 5.5L3 8.5Z" stroke="#ffffff" stroke-width="1.8" stroke-linejoin="round"/>
                                    <path d="M6 10.5V16l6 3.5 6-3.5v-5.5" stroke="#ffffff" stroke-width="1.8" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span>SMA Cakrawala Nusantara</span>
                        </div>
                        <p style="margin:0; line-height:1.8; color:rgba(255,255,255,0.78);">
                            Portal resmi SMA Cakrawala Nusantara untuk menyajikan berita, prestasi, kegiatan, dan pengumuman penting secara ringkas serta terpercaya.
                        </p>
                    </div>

                    <div class="footer-card">
                        <h4>Navigasi Cepat</h4>
                        <div class="footer-links">
                            <a href="{{ route('home') }}">Beranda</a>
                            <a href="{{ route('home') }}#berita-terbaru">Berita Pilihan</a>
                            <a href="{{ route('home') }}#pengumuman">Pengumuman</a>
                            <a href="{{ url('/admin') }}">Login Admin</a>
                        </div>
                    </div>

                    <div class="footer-card">
                        <h4>Kontak</h4>
                        <div class="footer-links">
                            <span>Jl. Melati Cendekia No. 17, Kota Arunika</span>
                            <span>info@smacakrawalanusantara.sch.id</span>
                            <span>+62 811 2345 6789</span>
                        </div>
                    </div>

                    <div class="footer-card">
                        <h4>Kanal Sekolah</h4>
                        <div class="footer-links">
                            <span>Instagram SMA Cakrawala Nusantara</span>
                            <span>Kanal Belajar Cakrawala</span>
                            <span>Pusat Informasi Wali Murid</span>
                        </div>
                    </div>
                </div>

                <div class="footer-meta">
                    <span>&copy; {{ date('Y') }} SMA Cakrawala Nusantara. Seluruh hak cipta dilindungi.</span>
                    <span>Kebijakan Privasi &nbsp; | &nbsp; Ketentuan Layanan</span>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
