@extends('layouts.app')

@section('title', 'Dashboard | SPK Kompetensi Mahasiswa')
@section('nav-dashboard', 'active')

@section('content')
    {{-- ================= HERO BANNER ================= --}}
    <section class="hero">
        <div class="hero-bg" aria-hidden="true">
            <span class="blob blob-blue"></span>
            <span class="blob blob-orange"></span>
            <span class="grid-pattern"></span>
        </div>

        <div class="hero-content">
            <div class="hero-left">
                <span class="hero-eyebrow">
                    <span class="dot"></span> Ringkasan Akun
                </span>
                <h1>Dashboard</h1>
                <p>Ringkasan akademik dan visualisasi hasil analisis Profile Matching.</p>
            </div>

            <div class="hero-right">
                <div class="hero-stat">
                    <span class="hero-stat-label">Dokumen</span>
                    <span class="hero-stat-value">{{ $documentsCount }}</span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-label">Mata Kuliah</span>
                    <span class="hero-stat-value">{{ $recordsCount }}</span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-label">Status</span>
                    <span class="hero-stat-value {{ $hasRankingData ? 'ok' : '' }}">
                        {{ $hasRankingData ? 'Siap' : '—' }}
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= Statistik ================= --}}
    <section class="stats-grid">
        <div class="stat-card stat-blue">
            <div class="stat-top">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <path d="M14 2v6h6"/>
                    </svg>
                </div>
                <span class="stat-tag">KHS</span>
            </div>
            <div class="stat-label">Dokumen KHS</div>
            <div class="stat-value">{{ $documentsCount }}</div>
            <div class="stat-description">Dokumen tersimpan dari 6 semester</div>
        </div>

        <div class="stat-card stat-indigo">
            <div class="stat-top">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                    </svg>
                </div>
                <span class="stat-tag">Akademik</span>
            </div>
            <div class="stat-label">Mata Kuliah Terbaca</div>
            <div class="stat-value">{{ $recordsCount }}</div>
            <div class="stat-description">Catatan akademik dari KHS</div>
        </div>

        <div class="stat-card stat-orange">
            <div class="stat-top">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 7h-9"/>
                        <path d="M14 17H5"/>
                        <circle cx="17" cy="17" r="3"/>
                        <circle cx="7" cy="7" r="3"/>
                    </svg>
                </div>
                <span class="stat-tag">Karier</span>
            </div>
            <div class="stat-label">Bidang Kerja</div>
            <div class="stat-value">{{ count(config('spk.job_fields', [])) }}</div>
            <div class="stat-description">Alternatif rekomendasi</div>
        </div>

        <div class="stat-card {{ $hasRankingData ? 'stat-gradient' : 'stat-muted' }}">
            <div class="stat-top">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 3v18h18"/>
                        <path d="m19 9-5 5-4-4-3 3"/>
                    </svg>
                </div>
                <span class="stat-tag">{{ $hasRankingData ? 'Aktif' : 'Pending' }}</span>
            </div>
            <div class="stat-label">Hasil Analisis</div>
            <div class="stat-value">{{ $hasRankingData ? 'Tersedia' : '—' }}</div>
            <div class="stat-description">{{ $hasRankingData ? 'Ranking Profile Matching tersimpan' : 'Belum tersedia' }}</div>
        </div>
    </section>

    {{-- ================= Grafik ================= --}}
    @if ($hasRankingData || $hasAcademicData)
        <section class="charts-grid" aria-label="Grafik dashboard SPK">
            @if ($hasRankingData)
                <article class="chart-card chart-card-wide chart-accent-blue">
                    <div class="chart-heading">
                        <div>
                            <h2>Grafik Ranking 10 Bidang Kerja</h2>
                            <p>Nilai akhir Profile Matching. Semakin tinggi nilai, semakin sesuai profil mahasiswa.</p>
                        </div>
                        <span class="chart-chip">10 alternatif</span>
                    </div>
                    <div class="chart-scroll">
                        <svg id="dashboard-ranking-chart" class="ranking-svg" viewBox="0 0 900 {{ max(100, 65 + ($rankingChart->count() * 35)) }}" role="img" aria-labelledby="ranking-chart-title ranking-chart-description">
                            <title id="ranking-chart-title">Ranking bidang kerja berdasarkan nilai akhir</title>
                            <desc id="ranking-chart-description">Grafik batang horizontal untuk nilai akhir sepuluh bidang kerja berdasarkan hasil Profile Matching mahasiswa yang sedang login.</desc>
                            @foreach ([0, 1, 2, 3, 4, 5] as $tick)
                                <line x1="{{ 270 + ($tick * 100) }}" y1="28" x2="{{ 270 + ($tick * 100) }}" y2="{{ 48 + ($rankingChart->count() * 35) }}" stroke="#e7edf5" stroke-width="1" />
                                <text x="{{ 270 + ($tick * 100) }}" y="20" text-anchor="middle" fill="#71809a" font-size="11">{{ $tick }}</text>
                            @endforeach
                            @foreach ($rankingChart as $row)
                                <text x="22" y="{{ $row['y'] + 4 }}" fill="#64748b" font-size="12">{{ $row['rank'] }}.</text>
                                <text x="45" y="{{ $row['y'] + 4 }}" fill="#263b5d" font-size="12">{{ \Illuminate\Support\Str::limit($row['field'], 31) }}</text>
                                <rect x="270" y="{{ $row['y'] - 11 }}" width="500" height="19" rx="5" fill="#edf2f8" />
                                <rect x="270" y="{{ $row['y'] - 11 }}" width="{{ $row['bar_width'] }}" height="19" rx="5" fill="{{ $row['rank'] === 1 ? '#2457d6' : '#6f96f5' }}" />
                                <text x="790" y="{{ $row['y'] + 4 }}" fill="#263b5d" font-size="12" font-weight="700">{{ $row['score_label'] }}</text>
                            @endforeach
                            <text x="520" y="{{ 58 + ($rankingChart->count() * 35) }}" text-anchor="middle" fill="#71809a" font-size="11">Nilai akhir (skala 0–5)</text>
                        </svg>
                    </div>
                </article>
            @endif

            @if ($hasAcademicData)
                <article class="chart-card chart-accent-orange">
                    <div class="chart-heading">
                        <div>
                            <h2>Profil Kompetensi vs Profil Ideal</h2>
                            <p>Rata-rata nilai mahasiswa dibanding profil ideal untuk bidang {{ $topField ?? 'rekomendasi teratas' }}, per semester.</p>
                        </div>
                    </div>
                    @if ($radarChart['has_data'])
                        <div class="radar-wrap">
                            <svg id="dashboard-radar-chart" class="radar-svg" viewBox="0 0 480 360" role="img" aria-labelledby="radar-chart-title radar-chart-description">
                                <title id="radar-chart-title">Radar profil kompetensi mahasiswa dibanding profil ideal</title>
                                <desc id="radar-chart-description">Membandingkan rata-rata nilai numerik mahasiswa dan rata-rata nilai ideal berbobot SKS untuk {{ $topField }} pada enam semester.</desc>
                                @foreach ($radarChart['grid_polygons'] as $grid)
                                    <polygon points="{{ $grid['points'] }}" fill="none" stroke="#dce5f1" stroke-width="1" />
                                    <text x="{{ $radarChart['center_x'] + 4 }}" y="{{ $radarChart['center_y'] - (105 * $grid['level'] / 5) + 4 }}" fill="#91a0b5" font-size="9">{{ $grid['level'] }}</text>
                                @endforeach
                                @foreach ($radarChart['axes'] as $axis)
                                    <line x1="{{ $radarChart['center_x'] }}" y1="{{ $radarChart['center_y'] }}" x2="{{ $axis['x'] }}" y2="{{ $axis['y'] }}" stroke="#dce5f1" stroke-width="1" />
                                    <text x="{{ $axis['label_x'] }}" y="{{ $axis['label_y'] }}" text-anchor="{{ $axis['anchor'] }}" dominant-baseline="middle" fill="#536783" font-size="11">{{ $axis['label'] }}</text>
                                @endforeach
                                <polygon points="{{ $radarChart['ideal_polygon'] }}" fill="#f59e0b" fill-opacity="0.12" stroke="#d99012" stroke-width="2" />
                                <polygon points="{{ $radarChart['student_polygon'] }}" fill="#3269ed" fill-opacity="0.20" stroke="#3269ed" stroke-width="2.5" />
                            </svg>
                        </div>
                        <div class="chart-legend">
                            <span><i class="legend-dot legend-student"></i>Nilai mahasiswa</span>
                            <span><i class="legend-dot legend-ideal"></i>Profil ideal</span>
                        </div>
                        <p class="chart-footnote">Skala 1–5. Nilai tiap semester dihitung sebagai rata-rata berbobot SKS dari catatan akademik yang tersimpan.</p>
                    @else
                        <div class="chart-empty">Radar akan tampil setelah tersedia data akademik untuk keenam semester dan hasil rekomendasi.</div>
                    @endif
                </article>

                <article class="chart-card chart-accent-indigo">
                    <div class="chart-heading">
                        <div>
                            <h2>Perkembangan Nilai per Semester</h2>
                            <p>Perubahan rata-rata nilai numerik mahasiswa dari semester 1 hingga 6.</p>
                        </div>
                    </div>
                    @if ($semesterLineChart['has_data'])
                        <div class="chart-scroll">
                            <svg id="dashboard-semester-chart" class="line-svg" viewBox="0 0 900 315" role="img" aria-labelledby="semester-chart-title semester-chart-description">
                                <title id="semester-chart-title">Perkembangan nilai numerik per semester</title>
                                <desc id="semester-chart-description">Grafik garis rata-rata nilai numerik berbobot SKS berdasarkan catatan akademik mahasiswa yang sedang login.</desc>
                                @foreach ($semesterLineChart['grid_lines'] as $grid)
                                    <line x1="{{ $semesterLineChart['left'] }}" y1="{{ $grid['y'] }}" x2="{{ $semesterLineChart['right'] }}" y2="{{ $grid['y'] }}" stroke="#e7edf5" stroke-width="1" />
                                    <text x="56" y="{{ $grid['y'] + 4 }}" text-anchor="end" fill="#71809a" font-size="11">{{ $grid['value'] }}</text>
                                @endforeach
                                <polyline points="{{ $semesterLineChart['line_points'] }}" fill="none" stroke="#3269ed" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                                @foreach ($semesterLineChart['points'] as $point)
                                    <text x="{{ $point['x'] }}" y="280" text-anchor="middle" fill="#536783" font-size="11">{{ $point['label'] }}</text>
                                    @if ($point['y'] !== null)
                                        <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="5" fill="#fff" stroke="#3269ed" stroke-width="3" />
                                        <text x="{{ $point['x'] }}" y="{{ (float) $point['y'] - 12 }}" text-anchor="middle" fill="#2457d6" font-size="11" font-weight="700">{{ $point['value_label'] }}</text>
                                    @endif
                                @endforeach
                                <text x="460" y="308" text-anchor="middle" fill="#71809a" font-size="11">Rata-rata nilai numerik (skala 1–5)</text>
                            </svg>
                        </div>
                        <p class="chart-footnote">Nilai dihitung dengan pembobotan SKS: jumlah (nilai numerik × SKS) dibagi total SKS pada semester terkait.</p>
                    @else
                        <div class="chart-empty">Grafik akan tampil setelah data akademik KHS tersimpan.</div>
                    @endif
                </article>
            @endif
        </section>
    @else
        <section class="panel empty-dashboard">
            <div class="empty-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3v18h18"/>
                    <path d="m19 9-5 5-4-4-3 3"/>
                </svg>
            </div>
            <h2>Belum ada data akademik</h2>
            <p>Unggah enam dokumen KHS terlebih dahulu. Setelah data divalidasi dan hasil Profile Matching tersimpan, grafik ranking, radar kompetensi, dan perkembangan nilai akan tampil di sini.</p>
            <a href="{{ route('khs.create') }}" class="button-primary">Unggah KHS</a>
        </section>
    @endif

    {{-- ================= Tahapan Analisis ================= --}}
    <section class="panel process-panel">
        <div class="process-heading">
            <h2 class="section-title">Tahapan Analisis</h2>
            <span class="process-badge">4 langkah</span>
        </div>

        <div class="steps">
            <div class="step step-1">
                <div class="step-number">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <path d="m7 10 5-5 5 5"/>
                        <path d="M12 5v12"/>
                    </svg>
                </div>
                <div class="step-label">Unggah KHS</div>
            </div>
            <div class="step step-2">
                <div class="step-number">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <path d="M14 2v6h6"/>
                        <path d="M8 13h8"/>
                        <path d="M8 17h5"/>
                    </svg>
                </div>
                <div class="step-label">Ekstraksi Data</div>
            </div>
            <div class="step step-3">
                <div class="step-number">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2 15 9l7 .5-5.5 4.5L18 21l-6-3.5L6 21l1.5-7L2 9.5 9 9z"/>
                    </svg>
                </div>
                <div class="step-label">Profile Matching</div>
            </div>
            <div class="step step-4">
                <div class="step-number">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5"/>
                    </svg>
                </div>
                <div class="step-label">Hasil Rekomendasi</div>
            </div>
        </div>

        <div class="process-footer">
            <p class="analysis-note">Grafik pada dashboard mengikuti data akademik dan hasil rekomendasi milik akun yang sedang login.</p>
            <a href="{{ route('khs.create') }}" class="button-primary">Kelola Unggahan KHS</a>
        </div>
    </section>

    <style>
        /* =========================================================
           Variabel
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
            padding: 30px 32px;
            margin-bottom: 22px;
            color: #fff;
            background:
                radial-gradient(600px 400px at 90% 10%, rgba(245,138,31,.55), transparent 60%),
                radial-gradient(500px 400px at 10% 90%, rgba(79,131,255,.6), transparent 60%),
                linear-gradient(160deg, #0b1f45 0%, #1e4bb8 55%, #3269ed 100%);
            box-shadow: var(--shadow-lg);
        }
        .hero-bg { position: absolute; inset: 0; pointer-events: none; }
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: .6;
        }
        .blob-blue {
            width: 340px; height: 340px;
            background: linear-gradient(135deg, #4f83ff, #3269ed);
            top: -120px; right: 20%;
            animation: float 14s ease-in-out infinite;
        }
        .blob-orange {
            width: 300px; height: 300px;
            background: linear-gradient(135deg, #f58a1f, #e8770f);
            bottom: -140px; left: 30%;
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
            gap: 28px;
            flex-wrap: wrap;
        }
        .hero-left { max-width: 540px; }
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
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -1px;
            line-height: 1.1;
        }
        .hero p {
            margin: 0;
            font-size: 14.5px;
            line-height: 1.65;
            opacity: .88;
            max-width: 480px;
        }

        .hero-right {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .hero-stat {
            display: flex;
            flex-direction: column;
            gap: 2px;
            padding: 12px 16px;
            min-width: 94px;
            border-radius: 14px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.2);
            backdrop-filter: blur(10px);
        }
        .hero-stat-label {
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: .8px;
            text-transform: uppercase;
            opacity: .8;
        }
        .hero-stat-value {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.5px;
        }
        .hero-stat-value.ok {
            background: linear-gradient(135deg, #ffb066, #ffffff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* =========================================================
           STAT CARDS
           ========================================================= */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }
        .stat-card {
            position: relative;
            padding: 18px;
            border-radius: var(--radius);
            background: #fff;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            transition: transform .2s ease, box-shadow .25s ease, border-color .2s ease;
        }
        .stat-card::after {
            content: "";
            position: absolute;
            inset: auto -30px -30px auto;
            width: 120px; height: 120px;
            border-radius: 50%;
            opacity: .08;
            pointer-events: none;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .stat-blue::after { background: var(--blue-600); }
        .stat-indigo::after { background: var(--indigo-600); }
        .stat-orange::after { background: var(--orange-500); }
        .stat-gradient::after { background: linear-gradient(135deg, var(--blue-600), var(--orange-500)); opacity: .12; }

        .stat-blue { border-top: 3px solid var(--blue-600); }
        .stat-indigo { border-top: 3px solid var(--indigo-600); }
        .stat-orange { border-top: 3px solid var(--orange-500); }
        .stat-gradient {
            border-top: 3px solid transparent;
            border-image: linear-gradient(90deg, var(--blue-600), var(--orange-500)) 1;
        }
        .stat-muted { border-top: 3px solid #cbd5e1; opacity: .85; }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }
        .stat-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px; height: 40px;
            border-radius: 12px;
        }
        .stat-icon svg { width: 20px; height: 20px; }

        .stat-blue .stat-icon { background: var(--blue-100); color: var(--blue-600); }
        .stat-indigo .stat-icon { background: var(--indigo-100); color: var(--indigo-600); }
        .stat-orange .stat-icon { background: var(--orange-100); color: var(--orange-600); }
        .stat-gradient .stat-icon {
            background: linear-gradient(135deg, var(--blue-100), var(--orange-100));
            color: var(--blue-700);
        }
        .stat-muted .stat-icon { background: #eef2f7; color: #94a3b8; }

        .stat-tag {
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
        }
        .stat-blue .stat-tag { background: var(--blue-100); color: var(--blue-700); }
        .stat-indigo .stat-tag { background: var(--indigo-100); color: var(--indigo-600); }
        .stat-orange .stat-tag { background: var(--orange-100); color: var(--orange-600); }
        .stat-gradient .stat-tag {
            background: linear-gradient(135deg, var(--blue-600), var(--orange-500));
            color: #fff;
        }
        .stat-muted .stat-tag { background: #f1f5fa; color: #94a3b8; }

        .stat-label {
            margin-bottom: 6px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .2px;
        }
        .stat-value {
            margin-bottom: 5px;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -.7px;
            line-height: 1.1;
        }
        .stat-blue .stat-value { color: var(--blue-700); }
        .stat-indigo .stat-value { color: var(--indigo-600); }
        .stat-orange .stat-value { color: var(--orange-600); }
        .stat-gradient .stat-value {
            background: linear-gradient(135deg, var(--blue-600), var(--orange-500));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .stat-muted .stat-value { color: #94a3b8; }

        .stat-description {
            color: #8491a5;
            font-size: 11.5px;
            line-height: 1.5;
        }

        /* =========================================================
           CHART CARDS
           ========================================================= */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
            align-items: stretch;
        }
        .chart-card {
            position: relative;
            min-width: 0;
            padding: 22px;
            border-radius: var(--radius-lg);
            background: #fff;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }
        .chart-card::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: var(--blue-600);
        }
        .chart-accent-blue::before { background: linear-gradient(90deg, var(--blue-600), var(--blue-500)); }
        .chart-accent-orange::before { background: linear-gradient(90deg, var(--orange-500), #ffb066); }
        .chart-accent-indigo::before { background: linear-gradient(90deg, var(--indigo-600), #8b8bff); }

        .chart-card-wide { grid-column: 1 / -1; }

        .chart-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 18px;
        }
        .chart-heading h2 {
            margin: 0 0 7px;
            font-size: 16px;
            font-weight: 800;
            color: var(--blue-900);
            line-height: 1.4;
            letter-spacing: -.2px;
        }
        .chart-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 12.5px;
            line-height: 1.6;
        }
        .chart-chip {
            white-space: nowrap;
            padding: 6px 12px;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--blue-600), var(--blue-700));
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .3px;
            box-shadow: 0 6px 14px -6px rgba(50,105,237,.6);
        }

        .chart-scroll { width: 100%; overflow-x: auto; }
        .ranking-svg { display: block; width: 100%; min-width: 650px; height: auto; }
        .radar-wrap { width: 100%; display: flex; justify-content: center; }
        .radar-svg { display: block; width: 100%; max-width: 480px; height: auto; overflow: visible; }
        .line-svg { display: block; width: 100%; min-width: 620px; height: auto; }

        .chart-legend {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 10px;
            color: #536783;
            font-size: 12px;
        }
        .chart-legend span { display: inline-flex; align-items: center; gap: 7px; }
        .legend-dot { display: inline-block; width: 10px; height: 10px; border-radius: 50%; }
        .legend-student { background: var(--blue-600); }
        .legend-ideal { background: #d99012; }

        .chart-footnote {
            margin: 14px 0 0;
            color: #8491a5;
            font-size: 11px;
            line-height: 1.6;
        }
        .chart-empty {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 230px;
            padding: 22px;
            text-align: center;
            color: var(--muted);
            background: var(--soft);
            border: 1px dashed var(--border);
            border-radius: 14px;
            font-size: 13px;
            line-height: 1.7;
        }

        /* =========================================================
           EMPTY DASHBOARD
           ========================================================= */
        .empty-dashboard {
            text-align: center;
            padding: 46px 24px;
            margin-bottom: 24px;
            background:
                radial-gradient(600px 300px at 50% 0%, rgba(50,105,237,.06), transparent 70%),
                #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
        }
        .empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 60px; height: 60px;
            margin-bottom: 16px;
            border-radius: 18px;
            background: linear-gradient(135deg, var(--blue-600), var(--orange-500));
            color: #fff;
            box-shadow: 0 14px 30px -10px rgba(50,105,237,.55);
        }
        .empty-icon svg { width: 26px; height: 26px; }
        .empty-dashboard h2 {
            margin: 0 0 10px;
            font-size: 20px;
            font-weight: 800;
            color: var(--blue-900);
            letter-spacing: -.3px;
        }
        .empty-dashboard p {
            max-width: 620px;
            margin: 0 auto 22px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        /* =========================================================
           TAHAPAN ANALISIS
           ========================================================= */
        .process-panel {
            padding: 26px;
            background:
                radial-gradient(500px 260px at 100% 0%, rgba(245,138,31,.05), transparent 70%),
                radial-gradient(500px 260px at 0% 100%, rgba(50,105,237,.05), transparent 70%),
                #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
        }
        .process-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 26px;
        }
        .section-title {
            margin: 0;
            font-size: 18px;
            font-weight: 800;
            color: var(--blue-900);
            letter-spacing: -.3px;
        }
        .process-badge {
            padding: 5px 12px;
            border-radius: 999px;
            background: var(--blue-100);
            color: var(--blue-700);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 24px;
            position: relative;
        }
        .step {
            position: relative;
            text-align: center;
            padding: 16px 10px;
            border-radius: 14px;
            background: #fff;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .step:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        .step:not(:last-child)::after {
            content: "";
            position: absolute;
            top: 50%;
            right: -14px;
            width: 14px;
            height: 2px;
            background: linear-gradient(90deg, var(--blue-600), var(--orange-500));
            opacity: .5;
            z-index: 0;
        }

        .step-number {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px; height: 44px;
            margin-bottom: 10px;
            border-radius: 14px;
            color: #fff;
            box-shadow: 0 10px 22px -10px rgba(50,105,237,.6);
        }
        .step-number svg { width: 20px; height: 20px; }
        .step-1 .step-number { background: linear-gradient(135deg, var(--blue-600), var(--blue-700)); }
        .step-2 .step-number { background: linear-gradient(135deg, var(--blue-500), var(--indigo-600)); }
        .step-3 .step-number { background: linear-gradient(135deg, var(--indigo-600), #a855f7); }
        .step-4 .step-number { background: linear-gradient(135deg, var(--orange-500), var(--orange-600)); }

        .step-label {
            color: var(--blue-900);
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: -.1px;
        }

        .process-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
            padding-top: 20px;
            border-top: 1px dashed var(--border);
        }
        .analysis-note {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
            flex: 1;
            min-width: 220px;
        }

        /* Tombol (mewarisi dari layout, tambah sedikit) */
        .button-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--blue-600), var(--blue-700));
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: .2px;
            text-decoration: none;
            box-shadow: 0 12px 24px -12px rgba(50,105,237,.7);
            transition: transform .15s ease, box-shadow .25s ease, background .25s ease;
        }
        .button-primary:hover {
            transform: translateY(-1px);
            background: linear-gradient(135deg, var(--orange-500), var(--orange-600));
            box-shadow: 0 16px 30px -12px rgba(232,119,15,.6);
        }

        /* =========================================================
           RESPONSIVE
           ========================================================= */
        @media (max-width: 1050px) {
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .charts-grid { grid-template-columns: 1fr; }
            .chart-card-wide { grid-column: auto; }
            .steps { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .step:not(:last-child)::after { display: none; }
        }
        @media (max-width: 640px) {
            .hero { padding: 24px 20px; }
            .hero h1 { font-size: 26px; }
            .hero-right { width: 100%; }
            .hero-stat { flex: 1; }
            .stats-grid { gap: 10px; }
            .stat-card { padding: 14px; }
            .stat-value { font-size: 22px; }
            .chart-card { padding: 16px; }
            .process-panel { padding: 20px; }
            .step { padding: 12px 8px; }
            .step-label { font-size: 11px; }
            .process-footer { flex-direction: column; align-items: stretch; }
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
            }
            .stat-card, .chart-card, .step, .empty-dashboard {
                background: #121a2e;
                border-color: rgba(255,255,255,.08);
            }
            .stat-value, .chart-heading h2, .section-title,
            .empty-dashboard h2, .step-label { color: #f1f5fb; }
            .stat-blue .stat-value { color: #8fb1ff; }
            .stat-indigo .stat-value { color: #b3b0ff; }
            .stat-orange .stat-value { color: #ffb066; }
            .stat-muted .stat-value { color: #64748b; }
            .chart-empty { background: #0e1730; border-color: rgba(255,255,255,.1); }
            .process-panel {
                background:
                    radial-gradient(500px 260px at 100% 0%, rgba(245,138,31,.08), transparent 70%),
                    radial-gradient(500px 260px at 0% 100%, rgba(50,105,237,.1), transparent 70%),
                    #121a2e;
            }
            .process-badge { background: rgba(50,105,237,.2); color: #8fb1ff; }
            .process-footer { border-color: rgba(255,255,255,.08); }
            .stat-muted .stat-icon { background: rgba(255,255,255,.06); color: #64748b; }
            .stat-muted .stat-tag { background: rgba(255,255,255,.05); color: #64748b; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; animation: none !important; }
        }
    </style>
@endsection