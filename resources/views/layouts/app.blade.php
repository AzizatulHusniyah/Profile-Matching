<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'SPK Kompetensi Mahasiswa')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --blue-900:#0b1f45;
            --blue-700:#1e4bb8;
            --blue-600:#3269ed;
            --blue-500:#4f83ff;
            --blue-100:#e8f2ff;
            --blue-50:#f4f8ff;

            --orange-600:#e8770f;
            --orange-500:#f58a1f;
            --orange-100:#fff1e0;

            --ink:#0f1e3d;
            --muted:#6b7a94;
            --border:#e6ecf4;
            --bg:#f6f8fc;

            --radius:12px;
            --radius-lg:18px;
            --radius-xl:22px;
            --shadow-sm:0 1px 2px rgba(15,30,61,.06);
            --shadow-md:0 10px 30px -12px rgba(15,30,61,.18);
            --shadow-lg:0 30px 80px -40px rgba(15,30,61,.35);

            --sidebar-w:260px;
            --topbar-h:68px;
        }

        * { box-sizing: border-box; }
        html, body { height: 100%; }

        body {
            margin: 0;
            font-family: "Plus Jakarta Sans", "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(1200px 600px at 100% -10%, rgba(50,105,237,.06), transparent 60%),
                radial-gradient(900px 500px at -10% 110%, rgba(245,138,31,.06), transparent 60%),
                var(--bg);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        a { text-decoration: none; }

        /* =========================================================
           TOPBAR
           ========================================================= */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 60;
            height: var(--topbar-h);
            padding: 0 26px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255,255,255,.75);
            backdrop-filter: saturate(180%) blur(18px);
            -webkit-backdrop-filter: saturate(180%) blur(18px);
            border-bottom: 1px solid rgba(230,236,244,.9);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: var(--blue-900);
            font-size: 15px;
            font-weight: 800;
            letter-spacing: -.2px;
        }

        .brand-logo {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px; height: 36px;
            border-radius: 10px;
            color: #fff;
            background: linear-gradient(135deg, var(--blue-600), var(--orange-500));
            box-shadow: 0 8px 18px -8px rgba(50,105,237,.6);
            flex-shrink: 0;
            overflow: hidden;
        }
        .brand-logo::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent 40%, rgba(255,255,255,.25) 100%);
        }
        .brand-logo svg { width: 19px; height: 19px; position: relative; z-index: 1; }

        .brand-text { display: flex; flex-direction: column; line-height: 1.15; }
        .brand-text small {
            font-size: 11px;
            font-weight: 500;
            color: var(--muted);
            letter-spacing: .2px;
        }

        /* =========================================================
           USER MENU
           ========================================================= */
        .user-menu {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
        }

        .user-chip {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 5px 12px 5px 5px;
            border-radius: 999px;
            background: #fff;
            border: 1px solid var(--border);
            font-weight: 600;
            color: var(--ink);
            box-shadow: var(--shadow-sm);
            transition: border-color .2s, box-shadow .2s;
        }
        .user-chip:hover {
            border-color: #cbd5e1;
            box-shadow: var(--shadow-md);
        }

        .user-avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px; height: 30px;
            border-radius: 50%;
            color: #fff;
            font-weight: 800;
            font-size: 12px;
            background: linear-gradient(135deg, var(--blue-600), var(--orange-500));
            box-shadow: inset 0 0 0 2px rgba(255,255,255,.35);
        }

        .logout-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--muted);
            cursor: pointer;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            padding: 9px 14px;
            border-radius: 10px;
            transition: color .2s, border-color .2s, background .2s, transform .15s;
        }
        .logout-button:hover {
            color: var(--orange-600);
            border-color: var(--orange-500);
            background: var(--orange-100);
            transform: translateY(-1px);
        }
        .logout-button svg { width: 15px; height: 15px; }

        /* =========================================================
           LAYOUT
           ========================================================= */
        .layout {
            display: flex;
            min-height: calc(100vh - var(--topbar-h));
        }

        /* =========================================================
           SIDEBAR
           ========================================================= */
        .sidebar {
            position: sticky;
            top: var(--topbar-h);
            height: calc(100vh - var(--topbar-h));
            width: var(--sidebar-w);
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            padding: 22px 14px;
            background: rgba(255,255,255,.75);
            backdrop-filter: saturate(180%) blur(18px);
            -webkit-backdrop-filter: saturate(180%) blur(18px);
            border-right: 1px solid rgba(230,236,244,.9);
            overflow-y: auto;
            scrollbar-width: thin;
        }
        .sidebar::-webkit-scrollbar { width: 6px; }
        .sidebar::-webkit-scrollbar-thumb { background: #d7e0ec; border-radius: 6px; }

        .sidebar-label {
            margin: 4px 10px 12px;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: #94a3b8;
        }

        .nav-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            margin-bottom: 4px;
            border-radius: 12px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
            transition: color .2s, background .2s, transform .15s;
        }

        .nav-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px; height: 30px;
            border-radius: 9px;
            background: #f1f5fa;
            color: #94a3b8;
            flex-shrink: 0;
            transition: background .25s, color .25s, transform .25s;
        }
        .nav-icon svg { width: 16px; height: 16px; }

        .nav-link:hover {
            color: var(--blue-700);
            background: var(--blue-50);
            transform: translateX(2px);
        }
        .nav-link:hover .nav-icon {
            background: var(--blue-100);
            color: var(--blue-600);
        }

        .nav-link.active {
            color: var(--blue-700);
            background: linear-gradient(135deg, rgba(50,105,237,.1), rgba(245,138,31,.08));
            font-weight: 700;
        }
        .nav-link.active .nav-icon {
            background: linear-gradient(135deg, var(--blue-600), var(--orange-500));
            color: #fff;
            box-shadow: 0 6px 14px -6px rgba(50,105,237,.6);
        }
        .nav-link.active::before {
            content: "";
            position: absolute;
            left: -14px;
            top: 10px;
            bottom: 10px;
            width: 3px;
            border-radius: 0 3px 3px 0;
            background: linear-gradient(180deg, var(--blue-600), var(--orange-500));
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px solid var(--border);
        }
        .sidebar-bottom .logout-button {
            width: 100%;
            justify-content: center;
        }

        /* =========================================================
           MAIN CONTENT
           ========================================================= */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 30px 34px 40px;
            animation: fadeUp .5s cubic-bezier(.2,.7,.2,1) both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Heading default (bisa ditimpa oleh halaman) */
        .page-heading { margin-bottom: 24px; }
        .page-heading h1 {
            margin: 0 0 8px;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -.6px;
            color: var(--blue-900);
        }
        .page-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        /* =========================================================
           PANEL & KOMPONEN UMUM
           ========================================================= */
        .panel {
            padding: 24px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
        }

        .button-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            border: 0;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--blue-600), var(--blue-700));
            color: #fff;
            cursor: pointer;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: .2px;
            box-shadow: 0 12px 24px -12px rgba(50,105,237,.7);
            transition: transform .15s ease, box-shadow .25s ease, background .25s ease;
        }
        .button-primary:hover {
            transform: translateY(-1px);
            background: linear-gradient(135deg, var(--orange-500), var(--orange-600));
            box-shadow: 0 16px 30px -12px rgba(232,119,15,.6);
        }
        .button-primary:active { transform: translateY(0); }

        .form-control {
            width: 100%;
            min-height: 46px;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: 12px;
            font-family: inherit;
            font-size: 14px;
            color: var(--ink);
            background: #fff;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus {
            border-color: var(--orange-500);
            box-shadow: 0 0 0 4px rgba(245,138,31,.15);
        }

        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            margin-bottom: 9px;
            font-size: 13px;
            font-weight: 600;
            color: #25334b;
        }

        .alert-error {
            padding: 12px 14px;
            margin-bottom: 16px;
            border: 1px solid #ffd0cc;
            border-radius: 12px;
            background: #fff0f0;
            color: #b42318;
            font-size: 13px;
            animation: shake .35s ease;
        }
        .alert-success {
            padding: 12px 14px;
            margin-bottom: 16px;
            border: 1px solid #b7e4c7;
            border-radius: 12px;
            background: #effaf3;
            color: #216e39;
            font-size: 13px;
        }

        @keyframes shake {
            0%,100% { transform: translateX(0); }
            25%     { transform: translateX(-4px); }
            75%     { transform: translateX(4px); }
        }

        /* =========================================================
           RESPONSIVE
           ========================================================= */
        @media (max-width: 1100px) {
            :root { --sidebar-w: 230px; }
            .main-content { padding: 24px 22px 32px; }
        }

        @media (max-width: 860px) {
            :root { --topbar-h: 62px; }
            .topbar { padding: 0 16px; }
            .brand-text small { display: none; }
            .user-chip { display: none; }

            .layout { flex-direction: column; }

            .sidebar {
                position: static;
                height: auto;
                width: 100%;
                flex-direction: row;
                padding: 10px 12px;
                overflow-x: auto;
                overflow-y: hidden;
                border-right: 0;
                border-bottom: 1px solid var(--border);
                gap: 6px;
            }
            .sidebar-label { display: none; }

            .nav-link {
                flex-shrink: 0;
                margin-bottom: 0;
                padding: 8px 12px;
                font-size: 12px;
                gap: 8px;
            }
            .nav-icon { width: 26px; height: 26px; border-radius: 8px; }
            .nav-icon svg { width: 14px; height: 14px; }
            .nav-link:hover { transform: none; }
            .nav-link.active::before { display: none; }
            .sidebar-bottom { display: none; }

            .main-content { padding: 20px 16px 32px; }
            .panel { padding: 18px; }
            .page-heading h1 { font-size: 21px; }
        }

        /* =========================================================
           DARK MODE (otomatis)
           ========================================================= */
        @media (prefers-color-scheme: dark) {
            :root {
                --ink:#e6ecf6;
                --muted:#94a3b8;
                --border:rgba(255,255,255,.08);
                --bg:#0b1220;
                --blue-100:rgba(50,105,237,.18);
                --blue-50:rgba(50,105,237,.10);
                --orange-100:rgba(245,138,31,.15);
            }
            body {
                background:
                    radial-gradient(1200px 600px at 100% -10%, rgba(50,105,237,.12), transparent 60%),
                    radial-gradient(900px 500px at -10% 110%, rgba(245,138,31,.1), transparent 60%),
                    var(--bg);
            }
            .topbar {
                background: rgba(15,22,38,.75);
                border-bottom-color: rgba(255,255,255,.06);
            }
            .brand { color: #f1f5fb; }
            .sidebar {
                background: rgba(15,22,38,.7);
                border-right-color: rgba(255,255,255,.06);
            }
            .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.12); }
            .user-chip { background: #121a2e; border-color: rgba(255,255,255,.08); color: #e6ecf6; }
            .logout-button { background: #121a2e; border-color: rgba(255,255,255,.1); }
            .nav-icon { background: rgba(255,255,255,.04); color: #64748b; }
            .nav-link:hover { background: rgba(50,105,237,.14); }
            .nav-link.active {
                background: linear-gradient(135deg, rgba(50,105,237,.22), rgba(245,138,31,.14));
                color: #b9ccff;
            }
            .panel { background: #121a2e; border-color: rgba(255,255,255,.08); }
            .form-control { background: rgba(255,255,255,.04); border-color: rgba(255,255,255,.1); color: #e6ecf6; }
            .form-control::placeholder { color: #64748b; }
            .form-group label { color: #cbd5e1; }
            .page-heading h1 { color: #f1f5fb; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; animation: none !important; }
        }
    </style>
</head>

<body>
    {{-- =====================================================
         TOPBAR
         ===================================================== --}}
    <header class="topbar">
        <a href="{{ url('/dashboard') }}" class="brand">
            <span class="brand-logo" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10 12 5 2 10l10 5 10-5Z"/>
                    <path d="M6 12v5c0 1.5 2.7 3 6 3s6-1.5 6-3v-5"/>
                </svg>
            </span>
            <span class="brand-text">
                SPK Kompetensi
                <small>D4 Manajemen Informatika</small>
            </span>
        </a>

        <div class="user-menu">
            @auth
                <span class="user-chip">
                    <span class="user-avatar" aria-hidden="true">
                        {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    {{ auth()->user()->name }}
                </span>

                <form action="{{ url('/logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-button">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <path d="m16 17 5-5-5-5"/>
                            <path d="M21 12H9"/>
                        </svg>
                        Logout
                    </button>
                </form>
            @endauth
        </div>
    </header>

    <div class="layout">
        {{-- =====================================================
             SIDEBAR
             ===================================================== --}}
        <aside class="sidebar">
            <nav>
                <div class="sidebar-label">Menu Utama</div>

                <a href="{{ url('/dashboard') }}"
                   class="nav-link @yield('nav-dashboard')">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="9" rx="1.5"/>
                            <rect x="14" y="3" width="7" height="5" rx="1.5"/>
                            <rect x="14" y="12" width="7" height="9" rx="1.5"/>
                            <rect x="3" y="16" width="7" height="5" rx="1.5"/>
                        </svg>
                    </span>
                    Dashboard
                </a>

                <a href="{{ url('/khs') }}"
                   class="nav-link @yield('nav-khs')">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <path d="m7 10 5-5 5 5"/>
                            <path d="M12 5v12"/>
                        </svg>
                    </span>
                    Unggah Dokumen
                </a>

                <a href="{{ url('/academic') }}"
                   class="nav-link @yield('nav-academic')">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                        </svg>
                    </span>
                    Data Akademik
                </a>

                <a href="{{ url('/recommendations') }}"
                   class="nav-link @yield('nav-recommendations')">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 2 15 9l7 .5-5.5 4.5L18 21l-6-3.5L6 21l1.5-7L2 9.5 9 9z"/>
                        </svg>
                    </span>
                    Hasil Rekomendasi
                </a>
            </nav>
        </aside>

        {{-- =====================================================
             MAIN CONTENT
             ===================================================== --}}
        <main class="main-content">
            @yield('content')
        </main>
    </div>
</body>
</html>