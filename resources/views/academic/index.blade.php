@extends('layouts.app')

@section('title', 'Data Akademik | SPK Kompetensi Mahasiswa')
@section('nav-academic', 'active')

@section('content')
    <style>
        /* =========================================================
           Variabel lokal (selaras dashboard & upload)
           ========================================================= */
        :root {
            --blue-900:#0b1f45;
            --blue-700:#1e4bb8;
            --blue-600:#3269ed;
            --blue-500:#4f83ff;
            --blue-100:#e8f2ff;
            --blue-50:#f4f8ff;
            --indigo-600:#4f46e5;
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
           HERO BANNER (konsisten dengan upload)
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

        .hero-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-top: 16px;
            font-size: 12.5px;
        }
        .hero-meta-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.22);
            backdrop-filter: blur(8px);
            color: #fff;
            font-weight: 600;
            letter-spacing: .2px;
        }
        .hero-meta-item svg { width: 14px; height: 14px; opacity: .85; }
        .hero-meta-sep {
            width: 4px; height: 4px;
            border-radius: 50%;
            background: rgba(255,255,255,.4);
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
           PANEL AKADEMIK
           ========================================================= */
        .academic-panel {
            position: relative;
            padding: 26px;
            border-radius: var(--radius-lg);
            background: #fff;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }
        .academic-panel::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--blue-600), var(--orange-500));
        }

        .academic-panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 22px;
            padding-top: 4px;
        }
        .academic-panel-heading h2 {
            margin: 0;
            color: var(--blue-900);
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -.3px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .academic-panel-heading h2::before {
            content: "";
            width: 4px; height: 18px;
            border-radius: 4px;
            background: linear-gradient(180deg, var(--blue-600), var(--orange-500));
        }
        .academic-panel-heading span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            background: var(--blue-100);
            color: var(--blue-700);
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: .3px;
            white-space: nowrap;
        }

        /* =========================================================
           TABEL AKADEMIK
           ========================================================= */
        .academic-table-wrap {
            width: 100%;
            overflow-x: auto;
            border-radius: 14px;
            border: 1px solid var(--border);
        }

        .academic-table {
            width: 100%;
            border-collapse: collapse;
            color: var(--ink);
            font-size: 13px;
        }

        .academic-table thead {
            background: linear-gradient(135deg, var(--blue-600), var(--blue-700));
        }

        .academic-table th {
            height: 46px;
            padding: 0 18px;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .3px;
            text-transform: uppercase;
            text-align: left;
            white-space: nowrap;
        }
        .academic-table thead th:first-child { border-radius: 13px 0 0 0; }
        .academic-table thead th:last-child { border-radius: 0 13px 0 0; }

        .academic-table tbody tr { transition: background .15s ease; }
        .academic-table tbody tr:hover { background: var(--blue-50); }

        .academic-table td {
            height: 56px;
            padding: 12px 18px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        .academic-table tbody tr:last-child td { border-bottom: 0; }

        .academic-table .code-column { width: 130px; }
        .academic-table .grade-column { width: 150px; }

        /* Chip kode MK */
        .code-chip {
            display: inline-flex;
            align-items: center;
            padding: 5px 11px;
            border-radius: 8px;
            background: var(--blue-100);
            color: var(--blue-700);
            font-weight: 800;
            font-size: 11.5px;
            letter-spacing: .5px;
            border: 1px solid rgba(50,105,237,.18);
        }

        /* Nama mata kuliah */
        .course-name {
            color: var(--ink);
            font-weight: 600;
        }

        /* Chip nilai */
        .grade-chip {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 44px;
            padding: 6px 12px;
            border-radius: 999px;
            font-weight: 800;
            font-size: 12px;
            letter-spacing: .4px;
            background: linear-gradient(135deg, #ecfdf5, var(--green-100));
            color: var(--green-700);
            border: 1px solid #b7e4c7;
        }
        .grade-chip.is-empty {
            background: #f1f5fa;
            color: #94a3b8;
            border-color: var(--border);
            font-weight: 700;
        }
        .grade-chip.is-low {
            background: linear-gradient(135deg, #fff5f5, #ffe4e4);
            color: #b42318;
            border-color: #ffd0cc;
        }
        .grade-chip.is-mid {
            background: linear-gradient(135deg, var(--orange-100), #ffe0b8);
            color: var(--orange-600);
            border-color: rgba(245,138,31,.3);
        }

        /* Empty row */
        .academic-table .empty-row {
            height: 96px;
            color: var(--muted);
            text-align: center;
            font-size: 13px;
        }

        /* =========================================================
           CATATAN
           ========================================================= */
        .academic-note {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 24px 0 0;
            padding: 14px 16px;
            border-radius: 12px;
            background: var(--soft);
            color: var(--muted);
            font-size: 12.5px;
            line-height: 1.6;
            border-left: 4px solid var(--blue-600);
        }
        .academic-note svg {
            width: 16px; height: 16px;
            flex-shrink: 0;
            margin-top: 1px;
            color: var(--blue-600);
        }

        /* =========================================================
           RESPONSIVE
           ========================================================= */
        @media (max-width: 760px) {
            .hero { padding: 22px 20px; }
            .hero h1 { font-size: 24px; }
            .hero-meta { font-size: 11.5px; gap: 6px; }
            .hero-meta-item { padding: 5px 10px; }
            .hero-meta-sep { display: none; }
            .academic-panel { padding: 18px; }
            .academic-panel-heading { margin-bottom: 18px; flex-wrap: wrap; }
            .academic-table { min-width: 620px; }
            .academic-note { margin-top: 20px; }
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
                --orange-100: rgba(245,138,31,.18);
                --green-100: rgba(22,163,74,.15);
            }
            .academic-panel { background: #121a2e; border-color: rgba(255,255,255,.08); }
            .academic-panel-heading h2 { color: #f1f5fb; }
            .academic-panel-heading span { background: rgba(50,105,237,.2); color: #8fb1ff; }
            .academic-table-wrap { border-color: rgba(255,255,255,.08); }
            .academic-table { color: #e6ecf6; }
            .academic-table tbody tr:hover { background: rgba(50,105,237,.08); }
            .academic-table td { border-color: rgba(255,255,255,.06); }
            .course-name { color: #f1f5fb; }
            .code-chip {
                background: rgba(50,105,237,.18);
                color: #8fb1ff;
                border-color: rgba(50,105,237,.3);
            }
            .grade-chip {
                background: rgba(22,163,74,.15);
                color: #86efac;
                border-color: rgba(22,163,74,.3);
            }
            .grade-chip.is-empty {
                background: rgba(255,255,255,.04);
                color: #64748b;
                border-color: rgba(255,255,255,.08);
            }
            .grade-chip.is-low {
                background: rgba(239,68,68,.12);
                color: #fca5a5;
                border-color: rgba(239,68,68,.3);
            }
            .grade-chip.is-mid {
                background: rgba(245,138,31,.15);
                color: #ffb066;
                border-color: rgba(245,138,31,.3);
            }
            .academic-note { background: #0e1730; border-color: rgba(50,105,237,.4); }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; animation: none !important; }
        }
    </style>

    {{-- ================= HERO ================= --}}
    <section class="hero">
        <div class="hero-bg" aria-hidden="true">
            <span class="blob blob-blue"></span>
            <span class="blob blob-orange"></span>
            <span class="grid-pattern"></span>
        </div>
        <div class="hero-content">
            <div>
                <span class="hero-eyebrow">
                    <span class="dot"></span> Data Akademik
                </span>
                <h1>Data Akademik</h1>
                <p>Data mata kuliah dan nilai yang diperoleh dari dokumen KHS.</p>

                <div class="hero-meta">
                    <span class="hero-meta-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                        </svg>
                        {{ count($targetCourses)}} Mata Kuliah
                    </span>
                    <span class="hero-meta-sep" aria-hidden="true"></span>
                    <span class="hero-meta-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M8 2v4"/>
                            <path d="M16 2v4"/>
                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                            <path d="M3 10h18"/>
                        </svg>
                        Semester 1–6
                    </span>
                </div>
            </div>
            <span class="hero-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2 15 9l7 .5-5.5 4.5L18 21l-6-3.5L6 21l1.5-7L2 9.5 9 9z"/>
                </svg>
                KHS Terverifikasi
            </span>
        </div>
    </section>

    {{-- ================= PANEL TABEL ================= --}}
    <section class="panel academic-panel">

        <div class="academic-panel-heading">
            <h2>Daftar Data Akademik</h2>
            <span>Semester 1–6</span>
        </div>

        <div class="academic-table-wrap">
            <table class="academic-table">

                <thead>
                    <tr>
                        <th class="code-column">Kode MK</th>
                        <th>Mata Kuliah</th>
                        <th class="grade-column">Nilai Huruf</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($targetCourses as $index => $course)

                        @php
                            $record = $records->get($course);
                        @endphp

                        <tr>
                            <td class="code-column">
                                <span class="code-chip">
                                    MK{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>

                            <td>
                                <span class="course-name">{{ $course }}</span>
                            </td>

                            <td class="grade-column">
                                @if ($record?->grade_letter)
                                    @php
                                        $g = strtoupper($record->grade_letter);
                                        $cls = in_array($g, ['A', 'A-', 'AB']) ? 'is-high'
                                            : (in_array($g, ['B+', 'B', 'B-', 'BC']) ? 'is-mid'
                                            : (in_array($g, ['C+', 'C', 'C-', 'CD', 'D', 'E']) ? 'is-low' : ''));
                                    @endphp
                                    <span class="grade-chip {{ $cls }}">{{ $record->grade_letter }}</span>
                                @else
                                    <span class="grade-chip is-empty">—</span>
                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="empty-row">
                                Daftar mata kuliah belum tersedia.
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        <p class="academic-note">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 8v4"/>
                <path d="M12 16h.01"/>
            </svg>
            <span>Nilai ditampilkan setelah dokumen berhasil diproses.</span>
        </p>

    </section>
@endsection