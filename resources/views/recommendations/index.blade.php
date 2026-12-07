@extends('layouts.app')

@section('title', 'Hasil Rekomendasi | SPK Kompetensi Mahasiswa')
@section('nav-recommendations', 'active')

@section('content')
    <style>
        /* =========================================================
           Variabel lokal (selaras dashboard, akademik, upload)
           ========================================================= */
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
        
        .hero-text { max-width: 500px; }
        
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
        }

        /* Highlight Rekomendasi di dalam Hero */
        .hero-recommendation {
            flex: 1;
            min-width: 280px;
            max-width: 420px;
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px 24px;
            border-radius: 18px;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.2);
            backdrop-filter: blur(12px);
            box-shadow: 0 10px 30px -10px rgba(0,0,0,.3);
            transition: transform .2s ease;
        }
        .hero-recommendation:hover {
            transform: translateY(-2px);
        }

        .recommendation-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            flex: 0 0 60px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--blue-500), var(--orange-500));
            color: #fff;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: .5px;
            box-shadow: 0 8px 16px -6px rgba(0,0,0,.4);
        }

        .recommendation-copy { min-width: 0; }
        .recommendation-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 6px;
            color: rgba(255,255,255,.8);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
        }
        .recommendation-label::before {
            content: "";
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--orange-500);
            box-shadow: 0 0 8px var(--orange-500);
        }
        .recommendation-copy h2 {
            margin: 0 0 6px;
            color: #fff;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.4px;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .recommendation-copy p {
            margin: 0;
            color: rgba(255,255,255,.75);
            font-size: 12.5px;
            line-height: 1.5;
        }
        .recommendation-copy p strong {
            color: #fff;
            font-weight: 800;
            background: rgba(255,255,255,.2);
            padding: 2px 8px;
            border-radius: 6px;
        }

        /* =========================================================
           ALERT SUCCESS
           ========================================================= */
        .alert-success {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 14px 16px;
            margin-bottom: 18px;
            border-radius: 14px;
            font-size: 13px;
            line-height: 1.6;
            background: linear-gradient(135deg, #effaf3, #dcfce7);
            border: 1px solid #b7e4c7;
            color: #14532d;
            animation: fadeUp .4s ease both;
        }
        .alert-success svg { width: 18px; height: 18px; flex-shrink: 0; margin-top: 2px; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* =========================================================
           RANKING PANEL (TABEL)
           ========================================================= */
        .ranking-panel {
            position: relative;
            padding: 26px;
            border-radius: var(--radius-lg);
            background: #fff;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }
        .ranking-panel h2 {
            margin: 0 0 20px;
            color: var(--blue-900);
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -.3px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .ranking-panel h2::before {
            content: "";
            width: 4px; height: 18px;
            border-radius: 4px;
            background: linear-gradient(180deg, var(--blue-600), var(--orange-500));
        }

        .ranking-table-wrap {
            width: 100%;
            overflow-x: auto;
            border-radius: 14px;
            border: 1px solid var(--border);
        }

        .ranking-table {
            width: 100%;
            border-collapse: collapse;
            color: var(--ink);
            font-size: 13px;
        }

        .ranking-table thead {
            background: linear-gradient(135deg, var(--blue-600), var(--blue-700));
        }

        .ranking-table th {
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
        .ranking-table thead th:first-child { border-radius: 13px 0 0 0; }
        .ranking-table thead th:last-child { border-radius: 0 13px 0 0; }

        .ranking-table tbody tr { transition: background .15s ease; }
        .ranking-table tbody tr:hover { background: var(--blue-50); }

        .ranking-table td {
            height: 56px;
            padding: 12px 18px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        .ranking-table tbody tr:last-child td { border-bottom: 0; }

        .ranking-table .rank-column { width: 130px; }
        .ranking-table .score-column { width: 150px; text-align: center; }

        /* Chip Peringkat */
        .rank-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 28px;
            height: 28px;
            border-radius: 8px;
            background: var(--blue-100);
            color: var(--blue-700);
            font-weight: 800;
            font-size: 12.5px;
            border: 1px solid rgba(50,105,237,.18);
        }
        .rank-number.top-rank {
            background: linear-gradient(135deg, var(--orange-500), var(--orange-600));
            color: #fff;
            border-color: transparent;
            box-shadow: 0 6px 12px -6px rgba(232,119,15,.6);
        }

        /* Chip Nilai */
        .score-chip {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 12px;
            border-radius: 999px;
            background: linear-gradient(135deg, #ecfdf5, var(--green-100));
            color: var(--green-700);
            font-weight: 800;
            font-size: 12px;
            letter-spacing: .3px;
            border: 1px solid #b7e4c7;
            font-variant-numeric: tabular-nums;
        }

        /* Teks muted */
        .muted-dash {
            color: var(--muted);
            text-align: center !important;
            font-weight: 700;
        }

        /* Catatan / Empty State */
        .ranking-note {
            margin-top: 22px;
            padding: 16px;
            border-radius: 12px;
            background: var(--soft);
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
            border-left: 4px solid var(--orange-500);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        /* Tombol Primary */
        .button-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            border: 0;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--blue-600), var(--blue-700));
            color: #fff;
            font-weight: 700;
            font-size: 13.5px;
            text-decoration: none;
            box-shadow: 0 10px 20px -10px rgba(50,105,237,.7);
            transition: transform .15s ease, box-shadow .25s ease, background .25s ease;
        }
        .button-primary:hover {
            transform: translateY(-1px);
            background: linear-gradient(135deg, var(--orange-500), var(--orange-600));
            box-shadow: 0 14px 26px -10px rgba(232,119,15,.6);
        }

        /* =========================================================
           RESPONSIVE
           ========================================================= */
        @media (max-width: 850px) {
            .hero-recommendation {
                max-width: 100%;
                width: 100%;
            }
        }
        @media (max-width: 760px) {
            .hero { padding: 22px 20px; }
            .hero h1 { font-size: 24px; }
            .hero-recommendation { padding: 16px; flex-direction: column; align-items: flex-start; gap: 12px; }
            .recommendation-icon { width: 50px; height: 50px; flex-basis: 50px; font-size: 12px; }
            .recommendation-copy h2 { font-size: 20px; white-space: normal; }
            .ranking-panel { padding: 20px; }
            .ranking-table { min-width: 500px; }
            .ranking-table th, .ranking-table td { padding-left: 14px; padding-right: 14px; }
            .ranking-note { flex-direction: column; align-items: flex-start; }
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
            .ranking-panel { background: #121a2e; border-color: rgba(255,255,255,.08); }
            .ranking-panel h2 { color: #f1f5fb; }
            .ranking-table-wrap { border-color: rgba(255,255,255,.08); }
            .ranking-table { color: #e6ecf6; }
            .ranking-table tbody tr:hover { background: rgba(50,105,237,.08); }
            .ranking-table td { border-color: rgba(255,255,255,.06); }
            .rank-number { background: rgba(50,105,237,.18); color: #8fb1ff; border-color: rgba(50,105,237,.3); }
            .rank-number.top-rank { background: linear-gradient(135deg, var(--orange-500), var(--orange-600)); color: #fff; }
            .score-chip { background: rgba(22,163,74,.15); color: #86efac; border-color: rgba(22,163,74,.3); }
            .ranking-note { background: #0e1730; border-color: rgba(245,138,31,.4); }
            .alert-success {
                background: linear-gradient(135deg, rgba(22,163,74,.15), rgba(22,163,74,.2));
                border-color: rgba(22,163,74,.3);
                color: #86efac;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; animation: none !important; }
        }
    </style>

    @php
        $ranking = $result ? collect($result->ranking_results ?? [])->sortBy('Ranking')->values() : collect();
        $topRecommendation = $ranking->first();
        // These labels are shown only as placeholders before a student's first calculation.
        $placeholderFields = [
            'Web Development',
            'Data Analyst',
            'Database',
            'IT Support',
            'Bidang kerja lainnya',
        ];
    @endphp

    {{-- ================= HERO BANNER ================= --}}
    <section class="hero">
        <div class="hero-bg" aria-hidden="true">
            <span class="blob blob-blue"></span>
            <span class="blob blob-orange"></span>
            <span class="grid-pattern"></span>
        </div>
        <div class="hero-content">
            
            {{-- Teks Judul Kiri --}}
            <div class="hero-text">
                <span class="hero-eyebrow">
                    <span class="dot"></span> Hasil Analisis
                </span>
                <h1>Hasil Rekomendasi Bidang Kerja</h1>
                <p>Peringkat berdasarkan hasil perhitungan Profile Matching.</p>
            </div>

            {{-- Rekomendasi Teratas (Kanan) --}}
            <div class="hero-recommendation">
                <div class="recommendation-icon">TOP</div>
                <div class="recommendation-copy">
                    <div class="recommendation-label">Rekomendasi Bidang Kerja</div>
                    @if ($topRecommendation)
                        <h2 title="{{ $topRecommendation['Bidang Pekerjaan'] }}">{{ $topRecommendation['Bidang Pekerjaan'] }}</h2>
                        <p>Nilai akhir:
                            <strong>{{ number_format(((float) $topRecommendation['Nilai Akhir'] / 5) * 100, 2, ',', '.') }}%</strong>
                            · Peringkat {{ $topRecommendation['Ranking'] }}
                        </p>
                    @else
                        <h2>Belum tersedia</h2>
                        <p>Unggah dan proses KHS untuk memperoleh hasil.</p>
                    @endif
                </div>
            </div>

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

    {{-- ================= TABEL PERINGKAT ================= --}}
    <section class="panel ranking-panel">
        <h2>Daftar Peringkat Bidang Kerja</h2>

        <div class="ranking-table-wrap">
            <table class="ranking-table">
                <thead>
                    <tr>
                        <th class="rank-column">Peringkat</th>
                        <th>Bidang Kerja</th>
                        <th class="score-column">Nilai Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($ranking->isNotEmpty())
                        @foreach ($ranking as $row)
                            <tr>
                                <td class="rank-column">
                                    <span class="rank-number {{ $row['Ranking'] == 1 ? 'top-rank' : '' }}">
                                        {{ $row['Ranking'] }}
                                    </span>
                                </td>
                                <td>
                                    <span style="font-weight: 600; color: var(--ink);">{{ $row['Bidang Pekerjaan'] }}</span>
                                </td>
                                <td class="score-column">
                                    <span class="score-chip">
                                        {{ number_format(((float) $row['Nilai Akhir'] / 5) * 100, 2, ',', '.') }}%
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        @foreach ($placeholderFields as $field)
                            <tr>
                                <td class="rank-column muted-dash">—</td>
                                <td><span style="font-weight: 500; color: var(--muted);">{{ $field }}</span></td>
                                <td class="score-column muted-dash">—</td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        @unless ($result)
            <div class="ranking-note">
                <span>Hasil peringkat akan ditampilkan setelah enam dokumen KHS berhasil diunggah dan divalidasi.</span>
                <a href="{{ route('khs.create') }}" class="button-primary ranking-upload-button">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px;">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <path d="m7 10 5-5 5 5"/>
                        <path d="M12 5v12"/>
                    </svg>
                    Unggah Dokumen KHS
                </a>
            </div>
        @endunless
    </section>
@endsection