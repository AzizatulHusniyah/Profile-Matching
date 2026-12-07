<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | SPK Kompetensi Mahasiswa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --blue-900: #0b1f45;
            --blue-700: #1e4bb8;
            --blue-600: #3269ed;
            --blue-500: #4f83ff;
            --blue-100: #e8f2ff;
            --blue-50:  #f4f8ff;

            --orange-600: #e8770f;
            --orange-500: #f58a1f;
            --orange-100: #fff1e0;

            --ink:      #0f1e3d;
            --muted:    #6b7a94;
            --border:   #e2e8f0;
            --danger:   #b42318;
            --danger-bg:#fff0f0;
            --danger-bd:#ffd0cc;

            --radius:   14px;
            --radius-lg:24px;
            --shadow-md: 0 10px 30px -12px rgba(15,30,61,.18);
            --shadow-lg: 0 40px 100px -40px rgba(15,30,61,.45);
        }

        * { box-sizing: border-box; }
        html, body { height: 100%; }

        body {
            margin: 0;
            font-family: "Plus Jakarta Sans", "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background: #f6f8fc;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* ================= Latar belakang dekoratif ================= */
        .auth-bg {
            position: fixed;
            inset: 0;
            z-index: -1;
            overflow: hidden;
            background:
                radial-gradient(1200px 600px at 10% -10%, rgba(50,105,237,.15), transparent 60%),
                radial-gradient(900px 500px at 110% 110%, rgba(245,138,31,.15), transparent 60%),
                linear-gradient(180deg, #f6f8fc 0%, #eef3fb 100%);
        }
        .auth-bg::before,
        .auth-bg::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            filter: blur(70px);
            opacity: .5;
            animation: float 14s ease-in-out infinite;
        }
        .auth-bg::before {
            width: 420px; height: 420px;
            background: linear-gradient(135deg, #4f83ff, #3269ed);
            top: -120px; left: -120px;
        }
        .auth-bg::after {
            width: 360px; height: 360px;
            background: linear-gradient(135deg, #f58a1f, #e8770f);
            bottom: -100px; right: -100px;
            animation-delay: -7s;
        }
        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50%      { transform: translate(20px, -20px) scale(1.05); }
        }

        /* ================= Kartu utama (kiri+kanan menyatu) ================= */
        .login-page {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
            max-width: 1180px;
            margin: 0 auto;
            padding: 24px;
            align-items: center;
        }

        .login-card {
            grid-column: 1 / -1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 620px;
            border-radius: var(--radius-lg);
            overflow: hidden;
            background: #fff;
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(15,30,61,.06);
            animation: fadeUp .6s cubic-bezier(.2,.7,.2,1) both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ================= Panel Kiri (Brand) ================= */
        .login-brand {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;   /* konten tengah */
            text-align: center;
            padding: 56px 44px;
            color: #fff;
            overflow: hidden;
            background:
                radial-gradient(600px 400px at 90% 10%, rgba(245,138,31,.55), transparent 60%),
                radial-gradient(500px 400px at 10% 90%, rgba(79,131,255,.6), transparent 60%),
                linear-gradient(160deg, #0b1f45 0%, #1e4bb8 55%, #3269ed 100%);
        }

        .login-brand::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.06) 1px, transparent 1px);
            background-size: 32px 32px;
            mask-image: radial-gradient(circle at 50% 50%, #000 40%, transparent 80%);
            pointer-events: none;
        }

        .brand-inner {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 26px;
            max-width: 400px;
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 68px; height: 68px;
            border-radius: 18px;
            background: linear-gradient(135deg, var(--orange-500), var(--orange-600));
            box-shadow: 0 14px 30px -10px rgba(245,138,31,.75);
        }
        .brand-logo svg { width: 34px; height: 34px; color: #fff; }

        .brand-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .8px;
            text-transform: uppercase;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.18);
            backdrop-filter: blur(8px);
        }
        .brand-eyebrow::before {
            content: "";
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--orange-500);
            box-shadow: 0 0 0 4px rgba(245,138,31,.25);
        }

        .login-brand h2 {
            font-size: 38px;
            line-height: 1.1;
            font-weight: 800;
            letter-spacing: -1px;
            margin: 0;
        }
        .login-brand h2 em {
            font-style: normal;
            background: linear-gradient(135deg, #ffb066, #f58a1f);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .login-brand p {
            font-size: 15px;
            line-height: 1.7;
            opacity: .85;
            margin: 0;
        }

        /* Tulisan SPK Mahasiswa / D4 MI di bawah tengah */
        .brand-footer {
            position: relative;
            z-index: 1;
            margin-top: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
        }
        .brand-footer .brand-name {
            font-weight: 800;
            letter-spacing: -.3px;
            font-size: 17px;
        }
        .brand-footer .brand-sub {
            font-weight: 500;
            opacity: .8;
            font-size: 13px;
            letter-spacing: .4px;
        }
        .brand-footer .brand-line {
            width: 36px;
            height: 3px;
            border-radius: 3px;
            margin-bottom: 6px;
            background: linear-gradient(90deg, var(--orange-500), var(--blue-500));
        }

        /* ================= Panel Kanan (Form) ================= */
        .login-content {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 56px 48px;
            background: #fff;
        }

        .login-form {
            width: 100%;
            max-width: 400px;
        }

        .login-form h1 {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -.5px;
            margin: 0 0 8px;
            color: var(--blue-900);
        }
        .subtitle {
            color: var(--muted);
            margin: 0 0 32px;
            font-size: 14px;
        }

        .form-group { margin-bottom: 18px; }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #25334b;
        }

        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-wrap .icon {
            position: absolute;
            left: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9aa7bd;
            pointer-events: none;
            transition: color .2s;
        }
        .input-wrap .icon svg { width: 18px; height: 18px; }

        input {
            width: 100%;
            height: 52px;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 0 16px 0 46px;
            font-size: 14px;
            font-family: inherit;
            color: var(--ink);
            outline: none;
            background: #fff;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }
        input:hover { border-color: #cbd5e1; }
        input:focus {
            border-color: var(--orange-500);
            box-shadow: 0 0 0 4px rgba(245,138,31,.15);
        }
        .input-wrap:focus-within .icon { color: var(--orange-500); }
        input::placeholder { color: #9aa7bd; }

        .login-button {
            position: relative;
            width: 100%;
            height: 52px;
            border: 0;
            border-radius: var(--radius);
            color: #fff;
            font-family: inherit;
            font-weight: 700;
            font-size: 15px;
            letter-spacing: .2px;
            cursor: pointer;
            margin-top: 6px;
            overflow: hidden;
            background: linear-gradient(135deg, var(--blue-600), var(--blue-700));
            box-shadow: 0 12px 24px -10px rgba(50,105,237,.7);
            transition: transform .15s ease, box-shadow .25s ease;
        }
        .login-button::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--orange-500), var(--orange-600));
            opacity: 0;
            transition: opacity .3s ease;
            z-index: -1;
        }
        .login-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 30px -12px rgba(30,75,184,.75);
        }
        .login-button:hover::after { opacity: 1; }
        .login-button:active { transform: translateY(0); }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 26px 0 18px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: .8px;
        }
        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .login-note {
            color: var(--muted);
            font-size: 13px;
            margin: 0 0 12px;
            text-align: center;
        }

        .register-button {
            display: flex;
            width: 100%;
            height: 52px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1.5px solid var(--orange-500);
            border-radius: var(--radius);
            background: transparent;
            color: var(--orange-600);
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: background .2s ease, color .2s ease, border-color .2s ease, transform .15s ease;
        }
        .register-button:hover {
            background: var(--orange-100);
            border-color: var(--orange-600);
            transform: translateY(-1px);
        }
        .register-button:active { transform: translateY(0); }

        .error-message {
            background: var(--danger-bg);
            color: var(--danger);
            border: 1px solid var(--danger-bd);
            border-radius: var(--radius);
            padding: 12px 14px;
            font-size: 13px;
            margin-bottom: 20px;
            animation: shake .35s ease;
        }
        .error-message div + div { margin-top: 4px; }

        @keyframes shake {
            0%,100% { transform: translateX(0); }
            25%     { transform: translateX(-4px); }
            75%     { transform: translateX(4px); }
        }

        /* ================= Responsive ================= */
        @media (max-width: 960px) {
            .login-page { padding: 16px; }
            .login-card {
                grid-template-columns: 1fr;
                min-height: auto;
            }
            .login-brand { padding: 40px 28px; }
            .login-brand h2 { font-size: 30px; }
            .login-content { padding: 36px 24px 44px; }
        }

        @media (max-width: 480px) {
            .login-brand h2 { font-size: 26px; }
            .login-form h1 { font-size: 24px; }
        }

        /* ================= Dark Mode ================= */
        @media (prefers-color-scheme: dark) {
            body { background: #0b1220; color: #e6ecf6; }
            .auth-bg {
                background:
                    radial-gradient(1200px 600px at 10% -10%, rgba(50,105,237,.25), transparent 60%),
                    radial-gradient(900px 500px at 110% 110%, rgba(245,138,31,.2), transparent 60%),
                    linear-gradient(180deg, #0b1220 0%, #0e1730 100%);
            }
            .login-card {
                background: #121a2e;
                border-color: rgba(255,255,255,.06);
                box-shadow: 0 40px 100px -40px rgba(0,0,0,.8);
            }
            .login-content { background: #121a2e; }
            .login-form h1 { color: #f1f5fb; }
            label { color: #cbd5e1; }
            input {
                background: rgba(255,255,255,.04);
                border-color: rgba(255,255,255,.1);
                color: #e6ecf6;
            }
            input:hover { border-color: rgba(255,255,255,.2); }
            input::placeholder { color: #64748b; }
            .divider { color: #94a3b8; }
            .divider::before,
            .divider::after { background: rgba(255,255,255,.1); }
            .login-note { color: #94a3b8; }
            .register-button { background: transparent; }
            .register-button:hover { background: rgba(245,138,31,.12); }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
    </style>
</head>
<body>
    <div class="auth-bg" aria-hidden="true"></div>

    <main class="login-page">
        <!-- ================= KARTU UTAMA (menyatu) ================= -->
        <div class="login-card">

            <!-- ================= Panel Kiri (Brand) ================= -->
            <section class="login-brand">
                <div class="brand-inner">
                    <div class="brand-logo" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10 12 5 2 10l10 5 10-5Z"/>
                            <path d="M6 12v5c0 1.5 2.7 3 6 3s6-1.5 6-3v-5"/>
                        </svg>
                    </div>

                    <span class="brand-eyebrow">Sistem Pendukung Keputusan</span>

                    <h2>Temukan jalur <em>karier</em> terbaikmu.</h2>

                    <p>
                        Rekomendasi bidang kerja berdasarkan capaian akademik
                        mahasiswa, dirancang untuk membantu keputusan yang lebih tepat.
                    </p>

                    {{-- Tulisan identitas dipindah ke bawah tengah --}}
                    <div class="brand-footer">
                        <div class="brand-line"></div>
                        <span class="brand-name">SPK Mahasiswa</span>
                        <span class="brand-sub">D4 Manajemen Informatika</span>
                    </div>
                </div>
            </section>

            <!-- ================= Panel Kanan (Form) ================= -->
            <section class="login-content">
                <div class="login-form">
                    <h1>Selamat Datang</h1>
                    <p class="subtitle">Masuk untuk melanjutkan ke aplikasi</p>

                    @if ($errors->any())
                        <div class="error-message" role="alert">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ url('/login') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="email">Email</label>
                            <div class="input-wrap">
                                <span class="icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                                        <path d="m3 7 9 6 9-6"/>
                                    </svg>
                                </span>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="Masukkan email"
                                    autocomplete="username"
                                    required
                                    autofocus
                                >
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <div class="input-wrap">
                                <span class="icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="4" y="11" width="16" height="10" rx="2"/>
                                        <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                                    </svg>
                                </span>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Masukkan password"
                                    autocomplete="current-password"
                                    required
                                >
                            </div>
                        </div>

                        <button type="submit" class="login-button">
                            Login
                        </button>
                    </form>

                    <div class="divider">atau</div>

                    <p class="login-note">Belum memiliki akun?</p>

                    <a href="{{ route('register') }}" class="register-button">
                        Register
                    </a>
                </div>
            </section>

        </div>
    </main>
</body>
</html>