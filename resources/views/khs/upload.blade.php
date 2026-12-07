@extends('layouts.app')

@section('title', 'Pemrosesan Dokumen KHS | SPK Kompetensi Mahasiswa')
@section('nav-khs', 'active')

@section('content')
    <style>
        /* =========================================================
           Variabel lokal (selaras dashboard)
           ========================================================= */
        :root {
            --blue-900:#0b1f45;
            --blue-700:#1e4bb8;
            --blue-600:#3269ed;
            --blue-500:#4f83ff;
            --blue-100:#e8f2ff;
            --blue-50:#f4f8ff;
            --indigo-600:#4f46e5;
            --indigo-100:#eef0ff;
            --orange-600:#e8770f;
            --orange-500:#f58a1f;
            --orange-100:#fff1e0;
            --green-700:#15803d;
            --green-600:#16a34a;
            --green-100:#dcfce7;
            --ink:#0f1e3d;
            --muted:#6b7a94;
            --border:#e2e8f0;
            --soft:#f6f8fc;
            --radius:16px;
            --radius-lg:20px;
            --shadow-sm:0 1px 2px rgba(15,30,61,.06);
            --shadow-md:0 10px 30px -12px rgba(15,30,61,.18);
            --shadow-lg:0 30px 80px -40px rgba(15,30,61,.35);
        }

        /* =========================================================
           HERO BANNER
           ========================================================= */
        .hero {
            position: relative;
            overflow: hidden;
            border-radius: var(--radius-lg);
            padding: 28px 30px;
            margin-bottom: 22px;
            color: #fff;
            background:
                radial-gradient(600px 400px at 90% 10%, rgba(245,138,31,.55), transparent 60%),
                radial-gradient(500px 400px at 10% 90%, rgba(79,131,255,.6), transparent 60%),
                linear-gradient(160deg, #0b1f45 0%, #1e4bb8 55%, #3269ed 100%);
            box-shadow: var(--shadow-lg);
        }
        .hero-bg { position: absolute; inset: 0; pointer-events: none; }
        .blob { position: absolute; border-radius: 50%; filter: blur(60px); opacity: .6; }
        .blob-blue {
            width: 320px; height: 320px;
            background: linear-gradient(135deg, #4f83ff, #3269ed);
            top: -110px; right: 25%;
            animation: float 14s ease-in-out infinite;
        }
        .blob-orange {
            width: 280px; height: 280px;
            background: linear-gradient(135deg, #f58a1f, #e8770f);
            bottom: -130px; left: 30%;
            animation: float 14s ease-in-out infinite;
            animation-delay: -7s;
        }
        .grid-pattern {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.06) 1px, transparent 1px);
            background-size: 32px 32px;
            mask-image: radial-gradient(circle at 50% 50%, #000 40%, transparent 80%);
        }
        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50%      { transform: translate(20px, -20px) scale(1.05); }
        }

        .hero-content {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: wrap;
        }
        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(255,255,255,.14);
            border: 1px solid rgba(255,255,255,.22);
            backdrop-filter: blur(8px);
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: .6px;
            text-transform: uppercase;
            margin-bottom: 14px;
        }
        .hero-eyebrow .dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--orange-500);
            box-shadow: 0 0 0 4px rgba(245,138,31,.28);
        }
        .hero h1 {
            margin: 0 0 8px;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -.8px;
            line-height: 1.15;
        }
        .hero p {
            margin: 0;
            font-size: 14px;
            line-height: 1.65;
            opacity: .88;
            max-width: 560px;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 14px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.2);
            backdrop-filter: blur(10px);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .3px;
        }
        .hero-badge svg { width: 16px; height: 16px; }

        /* =========================================================
           ALERT
           ========================================================= */
        .alert-success, .alert-error {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 14px 16px;
            margin-bottom: 18px;
            border-radius: 14px;
            font-size: 13px;
            line-height: 1.6;
            animation: fadeUp .4s ease both;
        }
        .alert-success {
            background: linear-gradient(135deg, #effaf3, #dcfce7);
            border: 1px solid #b7e4c7;
            color: #14532d;
        }
        .alert-error {
            background: linear-gradient(135deg, #fff5f5, #ffe4e4);
            border: 1px solid #ffd0cc;
            color: #b42318;
            animation: shake .35s ease;
        }
        .alert-success svg, .alert-error svg { width: 18px; height: 18px; flex-shrink: 0; margin-top: 2px; }
        .alert-error ul { margin: 6px 0 0 18px; padding: 0; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes shake {
            0%,100% { transform: translateX(0); }
            25%     { transform: translateX(-4px); }
            75%     { transform: translateX(4px); }
        }

        /* =========================================================
           DOCUMENT CARD (ringkasan)
           ========================================================= */
        .document-card {
            position: relative;
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 22px 24px;
            margin-bottom: 20px;
            border-radius: var(--radius-lg);
            background: linear-gradient(135deg, #ffffff 0%, #f6faff 100%);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }
        .document-card::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--blue-600), var(--orange-500));
        }
        .document-icon {
            display: grid;
            place-items: center;
            flex: 0 0 56px;
            height: 56px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--blue-600), var(--blue-700));
            color: #fff;
            box-shadow: 0 10px 22px -10px rgba(50,105,237,.65);
        }
        .document-icon svg { width: 26px; height: 26px; }
        .document-info { flex: 1; min-width: 0; }
        .document-name {
            color: var(--blue-900);
            font-size: 16px;
            font-weight: 800;
            letter-spacing: -.2px;
        }
        .document-meta {
            margin-top: 6px;
            color: var(--muted);
            font-size: 12.5px;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .2px;
            white-space: nowrap;
        }
        .status-pill::before {
            content: "";
            width: 8px; height: 8px;
            border-radius: 50%;
            box-shadow: 0 0 0 4px rgba(22,163,74,.22);
            background: var(--green-600);
        }
        .status-pill {
            background: linear-gradient(135deg, #ecfdf5, var(--green-100));
            color: var(--green-700);
            border: 1px solid #b7e4c7;
        }
        .status-pill.invalid {
            background: linear-gradient(135deg, #fff5f5, #ffe4e4);
            color: #b42318;
            border: 1px solid #ffd0cc;
        }
        .status-pill.invalid::before {
            background: #ef4444;
            box-shadow: 0 0 0 4px rgba(239,68,68,.22);
        }

        /* =========================================================
           RESULT CARD (hasil pemeriksaan)
           ========================================================= */
        .result-card {
            padding: 26px;
            border-radius: var(--radius-lg);
            background: #fff;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
        }
        .result-card h2 {
            margin: 0 0 18px;
            color: var(--blue-900);
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -.3px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .result-card h2::before {
            content: "";
            width: 4px; height: 18px;
            border-radius: 4px;
            background: linear-gradient(180deg, var(--blue-600), var(--orange-500));
        }

        .result-row {
            display: grid;
            grid-template-columns: 32% 1fr;
            gap: 16px;
            padding: 14px 6px;
            border-bottom: 1px solid var(--border);
            font-size: 13.5px;
            align-items: center;
        }
        .result-row:last-of-type { border-bottom: 0; }
        .result-label {
            color: var(--muted);
            font-weight: 500;
            font-size: 13px;
        }
        .result-value {
            color: var(--ink);
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .result-note {
            margin: 22px 0 0;
            padding: 14px 16px;
            border-radius: 12px;
            background: var(--soft);
            color: var(--muted);
            font-size: 13px;
            line-height: 1.65;
            border-left: 4px solid var(--blue-600);
        }

        .result-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin-top: 22px;
        }

        .button-secondary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 18px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #fff;
            color: var(--muted);
            cursor: pointer;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            transition: color .2s, border-color .2s, background .2s, transform .15s;
        }
        .button-secondary:hover {
            color: var(--orange-600);
            border-color: var(--orange-500);
            background: var(--orange-100);
            transform: translateY(-1px);
        }
        .button-secondary svg { width: 15px; height: 15px; }

        /* =========================================================
           UPLOAD PANEL
           ========================================================= */
        .upload-panel {
            padding: 26px;
            border-radius: var(--radius-lg);
            background: #fff;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
        }

        .upload-intro {
            margin: 0 0 18px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.65;
        }

        .dropzone {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 260px;
            padding: 32px 24px;
            border: 2px dashed #b8c9e6;
            border-radius: 18px;
            background:
                radial-gradient(400px 200px at 50% 0%, rgba(50,105,237,.06), transparent 70%),
                linear-gradient(135deg, #f8fbff, #f4f8ff);
            text-align: center;
            transition: border-color .2s, background .2s, transform .2s;
            cursor: pointer;
        }
        .dropzone:hover {
            border-color: var(--blue-600);
            background:
                radial-gradient(400px 200px at 50% 0%, rgba(50,105,237,.10), transparent 70%),
                linear-gradient(135deg, #f2f8ff, #eaf3ff);
        }
        .dropzone.is-dragging {
            border-color: var(--orange-500);
            background:
                radial-gradient(400px 200px at 50% 0%, rgba(245,138,31,.12), transparent 70%),
                linear-gradient(135deg, #fff7ec, #fff1e0);
            transform: scale(1.005);
        }

        .dropzone-icon {
            display: grid;
            place-items: center;
            width: 68px; height: 68px;
            margin-bottom: 16px;
            border-radius: 18px;
            background: linear-gradient(135deg, var(--blue-600), var(--orange-500));
            color: #fff;
            box-shadow: 0 14px 30px -10px rgba(50,105,237,.55);
        }
        .dropzone-icon svg { width: 30px; height: 30px; }
        .dropzone h2 {
            margin: 0 0 8px;
            font-size: 19px;
            font-weight: 800;
            color: var(--blue-900);
            letter-spacing: -.3px;
        }
        .dropzone p {
            max-width: 520px;
            margin: 0 0 18px;
            color: var(--muted);
            font-size: 13.5px;
            line-height: 1.65;
        }

        .file-guidance {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
            margin-top: 16px;
            color: var(--muted);
            font-size: 12px;
        }
        .file-guidance span {
            padding: 6px 11px;
            border-radius: 999px;
            background: rgba(50,105,237,.08);
            border: 1px solid rgba(50,105,237,.12);
            font-weight: 600;
        }

        /* Daftar file */
        .file-list {
            display: grid;
            gap: 10px;
            margin: 18px 0;
            padding: 0;
            list-style: none;
        }
        .file-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: #fff;
            box-shadow: var(--shadow-sm);
            transition: border-color .2s, box-shadow .2s;
        }
        .file-item:hover {
            border-color: #cbd5e1;
            box-shadow: var(--shadow-md);
        }
        .file-icon {
            display: grid;
            place-items: center;
            flex: 0 0 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--blue-100), #fff);
            color: var(--blue-700);
            font-weight: 800;
            font-size: 11px;
            letter-spacing: .5px;
            border: 1px solid rgba(50,105,237,.2);
        }
        .file-info { flex: 1; min-width: 0; }
        .file-name {
            overflow-wrap: anywhere;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--blue-900);
        }
        .file-meta {
            margin-top: 4px;
            color: var(--muted);
            font-size: 12px;
        }
        .file-remove {
            border: 1px solid transparent;
            border-radius: 9px;
            padding: 8px 12px;
            background: #fff5f5;
            color: #b42318;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            transition: background .2s, border-color .2s;
        }
        .file-remove:hover {
            background: #ffe4e4;
            border-color: #ffd0cc;
        }

        .upload-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin-top: 20px;
            padding-top: 18px;
            border-top: 1px dashed var(--border);
        }
        .upload-status {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.5;
        }
        .upload-status.is-ready {
            color: var(--green-700);
            font-weight: 700;
        }

        /* Tombol primary (override lokal agar sama dengan dashboard) */
        .button-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            border: 0;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--blue-600), var(--blue-700));
            color: #fff;
            font-family: inherit;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: .2px;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 12px 24px -12px rgba(50,105,237,.7);
            transition: transform .15s ease, box-shadow .25s ease, background .25s ease;
        }
        .button-primary:hover:not(:disabled) {
            transform: translateY(-1px);
            background: linear-gradient(135deg, var(--orange-500), var(--orange-600));
            box-shadow: 0 16px 30px -12px rgba(232,119,15,.6);
        }
        .button-primary:disabled {
            cursor: not-allowed;
            opacity: .55;
            box-shadow: none;
        }

        /* =========================================================
           RESPONSIVE
           ========================================================= */
        @media (max-width: 700px) {
            .hero { padding: 22px 20px; }
            .hero h1 { font-size: 24px; }
            .document-card {
                align-items: flex-start;
                flex-wrap: wrap;
            }
            .status-pill { margin-left: 74px; }
            .result-card, .upload-panel { padding: 20px; }
            .result-row { grid-template-columns: 1fr; gap: 6px; }
            .dropzone { min-height: 220px; padding: 24px 18px; }
        }

        /* =========================================================
           DARK MODE
           ========================================================= */
        @media (prefers-color-scheme: dark) {
            :root {
                --ink: #e6ecf6;
                --muted: #94a3b8;
                --border: rgba(255,255,255,.08);
                --soft: #0e1730;
                --blue-100: rgba(50,105,237,.18);
                --indigo-100: rgba(79,70,229,.18);
                --orange-100: rgba(245,138,31,.18);
                --green-100: rgba(22,163,74,.15);
            }
            .document-card {
                background: linear-gradient(135deg, #121a2e, #0f1730);
            }
            .result-card, .upload-panel, .file-item {
                background: #121a2e;
                border-color: rgba(255,255,255,.08);
            }
            .document-name, .result-card h2, .dropzone h2,
            .result-value, .file-name { color: #f1f5fb; }
            .result-note { background: #0e1730; border-color: rgba(50,105,237,.4); }
            .button-secondary {
                background: #121a2e;
                border-color: rgba(255,255,255,.1);
                color: #94a3b8;
            }
            .button-secondary:hover {
                background: rgba(245,138,31,.15);
                color: #ffb066;
                border-color: rgba(245,138,31,.5);
            }
            .dropzone {
                background:
                    radial-gradient(400px 200px at 50% 0%, rgba(50,105,237,.15), transparent 70%),
                    linear-gradient(135deg, #121a2e, #0f1730);
                border-color: rgba(255,255,255,.15);
            }
            .dropzone:hover {
                background:
                    radial-gradient(400px 200px at 50% 0%, rgba(50,105,237,.22), transparent 70%),
                    linear-gradient(135deg, #131d35, #0f1730);
            }
            .dropzone.is-dragging {
                background:
                    radial-gradient(400px 200px at 50% 0%, rgba(245,138,31,.2), transparent 70%),
                    linear-gradient(135deg, #1a1620, #1a1320);
                border-color: rgba(245,138,31,.6);
            }
            .file-guidance span {
                background: rgba(50,105,237,.15);
                border-color: rgba(50,105,237,.2);
                color: #94a3b8;
            }
            .file-icon {
                background: rgba(50,105,237,.18);
                border-color: rgba(50,105,237,.3);
                color: #8fb1ff;
            }
            .file-remove {
                background: rgba(239,68,68,.12);
                color: #fca5a5;
            }
            .file-remove:hover { background: rgba(239,68,68,.2); }
            .upload-actions { border-color: rgba(255,255,255,.08); }
            .alert-success {
                background: linear-gradient(135deg, rgba(22,163,74,.15), rgba(22,163,74,.2));
                border-color: rgba(22,163,74,.3);
                color: #86efac;
            }
            .alert-error {
                background: linear-gradient(135deg, rgba(239,68,68,.12), rgba(239,68,68,.18));
                border-color: rgba(239,68,68,.3);
                color: #fca5a5;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; animation: none !important; }
        }
    </style>

    {{-- ============================================================
         MODE: DOKUMEN SUDAH ADA
         ============================================================ --}}
    @if (isset($documents) && $documents->count() > 0)
        @php
            $isValid = $documents->count() === 6 && $documents->every(fn ($document) => $document->status === 'processed');
        @endphp

        {{-- HERO --}}
        <section class="hero">
            <div class="hero-bg" aria-hidden="true">
                <span class="blob blob-blue"></span>
                <span class="blob blob-orange"></span>
                <span class="grid-pattern"></span>
            </div>
            <div class="hero-content">
                <div>
                    <span class="hero-eyebrow">
                        <span class="dot"></span> Pemeriksaan KHS
                    </span>
                    <h1>Pemrosesan Dokumen KHS</h1>
                    <p>Pemeriksaan kesesuaian dokumen sebelum diproses lebih lanjut.</p>
                </div>
                <span class="hero-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5"/>
                    </svg>
                    {{ $documents->count() }} / 6 Dokumen
                </span>
            </div>
        </section>

        @if (session('success'))
            <div class="alert-success">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="alert-error">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m15 9-6 6"/>
                    <path d="m9 9 6 6"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- HASIL PEMERIKSAAN --}}
        <section class="result-card">
            <h2>Hasil Pemeriksaan Dokumen</h2>

            <div class="result-row">
                <span class="result-label">Format file</span>
                <span class="result-value">PDF</span>
            </div>
            <div class="result-row">
                <span class="result-label">Cakupan semester</span>
                <span class="result-value">Semester 1–6</span>
            </div>
            <div class="result-row">
                <span class="result-label">Nama mahasiswa</span>
                <span class="result-value">{{ $documents->first()?->student_name ?: 'Belum tersedia' }}</span>
            </div>
            <div class="result-row">
                <span class="result-label">Jenis dokumen</span>
                <span class="result-value">KHS D4 Manajemen Informatika</span>
            </div>
            <div class="result-row">
                <span class="result-label">Status pemeriksaan</span>
                <span class="result-value">{{ $isValid ? 'Sesuai' : 'Tidak sesuai' }}</span>
            </div>

            <p class="result-note">
                {{ $isValid
                    ? 'Dokumen berhasil divalidasi dan data akademik telah diproses. Kamu dapat melanjutkan untuk melihat hasil rekomendasi.'
                    : 'Dokumen belum memenuhi seluruh ketentuan. Periksa kembali dokumen yang diunggah.' }}
            </p>

            <div class="result-actions">
                @if ($isValid)
                    <a href="{{ route('recommendations.index') }}" class="button-primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px;">
                            <path d="M12 2 15 9l7 .5-5.5 4.5L18 21l-6-3.5L6 21l1.5-7L2 9.5 9 9z"/>
                        </svg>
                        Lihat Hasil Rekomendasi
                    </a>
                @endif
                <form action="{{ route('khs.destroy') }}" method="POST"
                    onsubmit="return confirm('Hapus seluruh unggahan KHS, data akademik, dan hasil rekomendasi milik akunmu? Tindakan ini tidak dapat dibatalkan.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="button-secondary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                            <path d="M3 3v5h5"/>
                            <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/>
                            <path d="M21 21v-5h-5"/>
                        </svg>
                        Unggah Ulang Dokumen
                    </button>
                </form>
            </div>
        </section>

    {{-- ============================================================
         MODE: BELUM ADA DOKUMEN
         ============================================================ --}}
    @else

        {{-- HERO --}}
        <section class="hero">
            <div class="hero-bg" aria-hidden="true">
                <span class="blob blob-blue"></span>
                <span class="blob blob-orange"></span>
                <span class="grid-pattern"></span>
            </div>
            <div class="hero-content">
                <div>
                    <span class="hero-eyebrow">
                        <span class="dot"></span> Unggah KHS
                    </span>
                    <h1>Unggah Dokumen KHS</h1>
                    <p>Unggah enam dokumen KHS semester 1 sampai 6 sekaligus. Urutan file bebas karena semester dibaca dari isi PDF.</p>
                </div>
                <span class="hero-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v6"/>
                        <path d="M5 9a7 7 0 0 0 14 0"/>
                    </svg>
                    6 PDF
                </span>
            </div>
        </section>

        @if (session('success'))
            <div class="alert-success">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="alert-error">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m15 9-6 6"/>
                    <path d="m9 9 6 6"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert-error">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 8v4"/>
                    <path d="M12 16h.01"/>
                </svg>
                <div>
                    <strong>Unggahan belum dapat diproses:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <section class="panel upload-panel">
            <p class="upload-intro">
                Pilih atau seret tepat enam PDF KHS. Sistem akan memeriksa semester 1–6, file duplikat, dan cakupan 26 mata kuliah target sebelum menyimpan data.
            </p>
            <form id="khs-upload-form" action="{{ route('khs.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input id="khs-files" type="file" name="documents[]" accept=".pdf,application/pdf" multiple hidden>
                <div id="khs-dropzone" class="dropzone" role="button" tabindex="0" aria-label="Pilih atau seret file PDF KHS">
                    <div class="dropzone-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <path d="m7 10 5-5 5 5"/>
                            <path d="M12 5v12"/>
                        </svg>
                    </div>
                    <h2>Seret dan lepaskan file PDF KHS di sini</h2>
                    <p>Atau pilih file dari komputer. Kamu bisa memilih keenam file sekaligus, tanpa perlu mengurutkannya berdasarkan semester.</p>
                    <span class="button-primary" aria-hidden="true">Pilih file PDF</span>
                    <div class="file-guidance">
                        <span>PDF saja</span>
                        <span>Maks. 10 MB / file</span>
                        <span>Tepat 6 file</span>
                    </div>
                </div>
                <div id="khs-file-summary" class="upload-status" style="margin-top:16px;" aria-live="polite">Belum ada file yang dipilih.</div>
                <ul id="khs-file-list" class="file-list" aria-label="Daftar file yang dipilih"></ul>
                <div class="upload-actions">
                    <button id="khs-submit" type="submit" class="button-primary" disabled>Validasi dan proses 6 KHS</button>
                    <span id="khs-submit-help" class="upload-status">Pilih tepat enam PDF untuk melanjutkan.</span>
                </div>
            </form>
        </section>
    @endif

    {{-- ============================================================
         SCRIPT DROPZONE (TIDAK DIUBAH SAMA SEKALI)
         ============================================================ --}}
    @if (!isset($documents) || $documents->count() === 0)
        <script>
            (() => {
                const input = document.getElementById('khs-files');
                const dropzone = document.getElementById('khs-dropzone');
                const list = document.getElementById('khs-file-list');
                const summary = document.getElementById('khs-file-summary');
                const submit = document.getElementById('khs-submit');
                const help = document.getElementById('khs-submit-help');
                const form = document.getElementById('khs-upload-form');
                if (!input || !dropzone || !list || !summary || !submit || !help || !form) return;

                let selectedFiles = [];
                const maxBytes = 10 * 1024 * 1024;
                const formatSize = (bytes) => bytes < 1024 * 1024
                    ? `${Math.max(1, Math.round(bytes / 1024))} KB`
                    : `${(bytes / (1024 * 1024)).toFixed(2)} MB`;

                function fileKey(file) {
                    return `${file.name}:${file.size}:${file.lastModified}`;
                }

                function syncInput() {
                    const transfer = new DataTransfer();
                    selectedFiles.forEach(file => transfer.items.add(file));
                    input.files = transfer.files;
                }

                function render() {
                    list.replaceChildren();
                    const count = selectedFiles.length;
                    const invalid = selectedFiles.filter(file => !/\.pdf$/i.test(file.name) || file.size > maxBytes);
                    summary.textContent = count === 0
                        ? 'Belum ada file yang dipilih.'
                        : `${count} dari 6 file dipilih${invalid.length ? ` · ${invalid.length} file tidak memenuhi ketentuan` : count < 6 ? ' · Pilih atau tambahkan file lagi untuk melengkapi enam dokumen.' : '.'}`;
                    summary.classList.toggle('is-ready', count === 6 && invalid.length === 0);
                    selectedFiles.forEach((file, index) => {
                        const item = document.createElement('li');
                        item.className = 'file-item';
                        const icon = document.createElement('div');
                        icon.className = 'file-icon';
                        icon.textContent = 'PDF';
                        const info = document.createElement('div');
                        info.className = 'file-info';
                        const name = document.createElement('div');
                        name.className = 'file-name';
                        name.textContent = file.name;
                        const meta = document.createElement('div');
                        meta.className = 'file-meta';
                        const issues = [];
                        if (!/\.pdf$/i.test(file.name)) issues.push('bukan PDF');
                        if (file.size > maxBytes) issues.push('lebih dari 10 MB');
                        meta.textContent = `${formatSize(file.size)}${issues.length ? ` · ${issues.join(', ')}` : ''}`;
                        info.append(name, meta);
                        const remove = document.createElement('button');
                        remove.type = 'button';
                        remove.className = 'file-remove';
                        remove.textContent = 'Hapus';
                        remove.setAttribute('aria-label', `Hapus ${file.name}`);
                        remove.addEventListener('click', () => {
                            selectedFiles.splice(index, 1);
                            syncInput();
                            render();
                        });
                        item.append(icon, info, remove);
                        list.append(item);
                    });
                    const ready = count === 6 && invalid.length === 0;
                    submit.disabled = !ready;
                    help.textContent = ready
                        ? 'Siap diunggah. Nama mahasiswa dan semester akan diperiksa dari isi setiap PDF.'
                        : 'Pilih tepat enam PDF, masing-masing maksimal 10 MB.';
                }

                function addFiles(fileList) {
                    const incoming = Array.from(fileList || []);
                    const merged = [...selectedFiles];
                    incoming.forEach(file => {
                        if (!merged.some(existing => fileKey(existing) === fileKey(file))) merged.push(file);
                    });
                    selectedFiles = merged;
                    if (selectedFiles.length > 6) {
                        summary.textContent = 'Terlalu banyak file. Pilih tepat enam PDF.';
                    }
                    syncInput();
                    render();
                }

                dropzone.addEventListener('click', () => input.click());
                dropzone.addEventListener('keydown', event => {
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        input.click();
                    }
                });
                input.addEventListener('change', () => {
                    addFiles(input.files);
                });
                ['dragenter', 'dragover'].forEach(type => dropzone.addEventListener(type, event => {
                    event.preventDefault();
                    dropzone.classList.add('is-dragging');
                }));
                ['dragleave', 'drop'].forEach(type => dropzone.addEventListener(type, event => {
                    event.preventDefault();
                    dropzone.classList.remove('is-dragging');
                }));
                dropzone.addEventListener('drop', event => addFiles(event.dataTransfer.files));
                form.addEventListener('submit', event => {
                    if (selectedFiles.length !== 6 || selectedFiles.some(file => !/\.pdf$/i.test(file.name) || file.size > maxBytes)) {
                        event.preventDefault();
                        render();
                        return;
                    }
                    submit.disabled = true;
                    submit.textContent = 'Memvalidasi dokumen…';
                });
                render();
            })();
        </script>
    @endif
@endsection