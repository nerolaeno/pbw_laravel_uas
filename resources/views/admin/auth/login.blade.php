<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Portal Berita SMA Cakrawala Nusantara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f5f7ff;
            --surface: rgba(255, 255, 255, 0.96);
            --line: #d6ddfb;
            --primary: #1737a3;
            --primary-dark: #10297a;
            --text: #111827;
            --muted: #667085;
            --danger: #d92d20;
            --shadow: 0 30px 70px rgba(15, 23, 42, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 28px;
            font-family: "Plus Jakarta Sans", "Segoe UI", sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(23, 55, 163, 0.12), transparent 28%),
                radial-gradient(circle at bottom right, rgba(76, 115, 245, 0.16), transparent 30%),
                linear-gradient(180deg, #fbfbff 0%, #f3f5ff 100%);
        }

        .login-shell {
            width: min(1120px, 100%);
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: var(--surface);
            border: 1px solid rgba(214, 221, 251, 0.95);
            border-radius: 32px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .login-brand,
        .login-panel {
            padding: 48px;
        }

        .login-brand {
            color: #ffffff;
            background:
                linear-gradient(180deg, rgba(8, 17, 48, 0.1), rgba(8, 17, 48, 0.42)),
                linear-gradient(145deg, #1d44c1 0%, #10297a 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-row {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .brand-copy h1 {
            margin: 0 0 16px;
            font-size: clamp(34px, 5vw, 54px);
            line-height: 1.02;
            letter-spacing: -0.06em;
        }

        .brand-copy p,
        .brand-foot {
            margin: 0;
            color: rgba(255, 255, 255, 0.82);
            line-height: 1.8;
            font-size: 15px;
        }

        .login-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .eyebrow {
            font-size: 14px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 12px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .login-panel h2 {
            margin: 0;
            font-size: 40px;
            letter-spacing: -0.05em;
        }

        .login-panel p {
            margin: 14px 0 28px;
            color: var(--muted);
            line-height: 1.7;
        }

        .field-group {
            margin-bottom: 18px;
        }

        .field-group label {
            display: block;
            margin-bottom: 10px;
            font-size: 14px;
            font-weight: 700;
            color: #24324c;
        }

        .field-input {
            width: 100%;
            border: 1px solid rgba(195, 204, 239, 0.95);
            border-radius: 16px;
            padding: 16px 18px;
            font: inherit;
            color: var(--text);
            background: #ffffff;
            outline: none;
        }

        .field-input:focus {
            border-color: rgba(23, 55, 163, 0.55);
            box-shadow: 0 0 0 4px rgba(23, 55, 163, 0.08);
        }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin: 6px 0 24px;
            color: var(--muted);
            font-size: 14px;
        }

        .remember-check {
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .login-button {
            width: 100%;
            border: none;
            border-radius: 16px;
            padding: 16px 20px;
            font: inherit;
            font-weight: 800;
            color: #ffffff;
            cursor: pointer;
            background: linear-gradient(135deg, #2343b5 0%, #14359f 100%);
            box-shadow: 0 20px 34px rgba(20, 53, 159, 0.24);
        }

        .helper-card,
        .error-card {
            margin-top: 18px;
            padding: 16px 18px;
            border-radius: 16px;
            font-size: 14px;
            line-height: 1.7;
        }

        .helper-card {
            background: rgba(23, 55, 163, 0.06);
            color: #304264;
            border: 1px solid rgba(23, 55, 163, 0.12);
        }

        .error-card {
            margin-top: 0;
            margin-bottom: 18px;
            background: rgba(217, 45, 32, 0.08);
            color: #7a271a;
            border: 1px solid rgba(217, 45, 32, 0.16);
        }

        .login-links {
            margin-top: 20px;
            font-size: 14px;
            color: var(--muted);
        }

        .login-links a {
            color: var(--primary);
            font-weight: 700;
        }

        @media (max-width: 900px) {
            .login-shell {
                grid-template-columns: 1fr;
            }

            .login-brand,
            .login-panel {
                padding: 32px 24px;
            }
        }
    </style>
</head>
<body>
    <div class="login-shell">
        <section class="login-brand">
            <div class="brand-row">
                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M3 8.5L12 3l9 5.5-9 5.5L3 8.5Z" stroke="#ffffff" stroke-width="1.8" stroke-linejoin="round"/>
                    <path d="M6 10.5V16l6 3.5 6-3.5v-5.5" stroke="#ffffff" stroke-width="1.8" stroke-linejoin="round"/>
                </svg>
                <span>SMA Cakrawala Nusantara</span>
            </div>

            <div class="brand-copy">
                <h1>Kelola berita sekolah dari satu dashboard yang tertata.</h1>
                <p>Masuk untuk menambahkan, memperbarui, dan menerbitkan informasi resmi SMA Cakrawala Nusantara agar selalu tersaji rapi di halaman publik.</p>
            </div>

            <div class="brand-foot">
                Halaman ini hanya ditujukan untuk admin SMA Cakrawala Nusantara yang memiliki akun aktif.
            </div>
        </section>

        <section class="login-panel">
            <div class="eyebrow">Login Admin</div>
            <h2>Masuk ke Panel Admin</h2>
            <p>Gunakan email dan kata sandi admin untuk mengakses pengelolaan berita SMA Cakrawala Nusantara.</p>

            @if ($errors->any())
                <div class="error-card">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}">
                @csrf

                <div class="field-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" class="field-input" value="{{ old('email') }}" placeholder="admin@smacakrawalanusantara.sch.id" required autofocus>
                </div>

                <div class="field-group">
                    <label for="password">Kata Sandi</label>
                    <input id="password" type="password" name="password" class="field-input" placeholder="Masukkan kata sandi" required>
                </div>

                <div class="remember-row">
                    <label class="remember-check">
                        <input type="checkbox" name="remember" value="1">
                        <span>Ingat saya</span>
                    </label>
                    <span>Sesi aman dan terenkripsi</span>
                </div>

                <button type="submit" class="login-button">Masuk ke Panel Admin</button>
            </form>

            <div class="helper-card">
                Gunakan akun admin yang sudah terdaftar. Untuk pengaturan awal pada project ini, login dapat menggunakan email <strong>admin@smacakrawalanusantara.sch.id</strong> dan kata sandi <strong>admin123</strong>.
            </div>

            <div class="login-links">
                Kembali ke <a href="{{ route('home') }}">halaman utama</a>
            </div>
        </section>
    </div>
</body>
</html>
