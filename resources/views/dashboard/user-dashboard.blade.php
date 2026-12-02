<x-layouts.app>
    <style>
        .dash-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }

        .dash-stat-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .dash-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px -8px rgba(37, 99, 235, 0.14);
        }

        .dash-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 22px;
            background-color: #2563eb;
            color: #ffffff !important;
            font-size: 13.5px;
            font-weight: 700;
            border-radius: 12px;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
            transition: all 0.2s ease;
        }
        .dash-btn-primary:hover {
            background-color: #1d4ed8;
            transform: translateY(-1px);
        }

        .dash-btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 22px;
            background-color: #eff6ff;
            color: #1d4ed8 !important;
            border: 1px solid #bfdbfe;
            font-size: 13.5px;
            font-weight: 700;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .dash-btn-secondary:hover {
            background-color: #dbeafe;
        }

        .hero-banner-inner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .hero-btn-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
            min-width: 235px;
            margin-left: auto;
        }

        @media (max-width: 768px) {
            .hero-btn-group {
                width: 100%;
                margin-left: 0;
            }
        }

        /* Kartu Petunjuk Pengisian Gaya 16Personalities */
        .tips-card {
            border-radius: 18px;
            border: 1px solid #e2e8f0;
            border-top-width: 4px;
            padding: 22px;
            position: relative;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .tips-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px -10px rgba(15, 23, 42, 0.12);
        }
        .tips-card-blue {
            border-top-color: #2563eb;
            background: linear-gradient(180deg, #eff6ff 0%, #ffffff 58%);
        }
        .tips-card-green {
            border-top-color: #059669;
            background: linear-gradient(180deg, #ecfdf5 0%, #ffffff 58%);
        }
        .tips-card-purple {
            border-top-color: #7c3aed;
            background: linear-gradient(180deg, #f5f3ff 0%, #ffffff 58%);
        }

        /* Kartu Urutan Pengisian 5 Langkah */
        .step-flow-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background-color: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 16px;
            padding: 18px;
            text-decoration: none;
            transition: all 0.22s ease;
        }
        .step-flow-card:hover {
            border-color: #3b82f6;
            background-color: #f8fafc;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -8px rgba(37, 99, 235, 0.16);
        }

        .kompetensi-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #334155;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 9999px;
        }

        .framework-flow-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }

        .framework-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 18px 20px;
        }

        .bio-dim-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-top: 12px;
        }

        .bio-dim-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px 16px;
        }

        @media (max-width: 960px) {
            .framework-flow-grid {
                grid-template-columns: 1fr;
            }
            .bio-dim-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 560px) {
            .bio-dim-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="p-4 md:p-6 max-w-7xl mx-auto">

        @if (session('error'))
            <div style="padding: 14px 18px; margin-bottom: 16px; font-size: 13.5px; color: #991b1b; background-color: #fef2f2; border: 1px solid #fecaca; border-radius: 12px;" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div style="padding: 14px 18px; margin-bottom: 16px; font-size: 13.5px; color: #065f46; background-color: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 12px;" role="alert">
                {{ session('success') }}
            </div>
        @endif

        {{-- ================= 1. HERO BANNER PERKENALAN ================= --}}
        <div class="dash-card p-6 md:p-8 mb-6" style="background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);">
            <div class="hero-banner-inner">
                <div style="max-width: 660px; flex: 1 1 420px;">
                    <span style="display: inline-flex; align-items: center; gap: 6px; padding: 5px 14px; border-radius: 9999px; font-size: 12px; font-weight: 700; background-color: #eff6ff; color: #1d4ed8; border: 1px solid #dbeafe; margin-bottom: 12px;">
                        <i class="fas fa-compass"></i> Sistem Pakar Pemetaan Bakat • Certainty Factor
                    </span>
                    <h1 style="font-size: 1.75rem; font-weight: 800; color: #1e3a8a; line-height: 1.25; margin: 0 0 6px 0;">
                        Selamat Datang, {{ Auth::user()->name }}!
                    </h1>
                    <p style="font-size: 13px; color: #64748b; margin: 0 0 14px 0;">
                        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                    </p>
                    <p style="font-size: 14.5px; color: #475569; line-height: 1.7; margin: 0;">
                        Platform ini membantumu mengenali potensi diri, minat, serta kecerdasan dominan berbasis <strong>15 Kompetensi Dasar UNIDA Gontor</strong> untuk menemukan rekomendasi <strong>Unit Kegiatan Mahasiswa (UKM)</strong> yang paling selaras melalui metode <em>Certainty Factor</em>.
                    </p>
                </div>

                <div class="hero-btn-group">
                    <a href="{{ route('talent.search') }}" class="dash-btn-primary" style="width: 100%;">
                        <span>Mulai Penelusuran Bakat</span>
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>

                    @if ($latestResult)
                        <a href="{{ route('talent.hasil') }}" class="dash-btn-secondary" style="width: 100%;">
                            <i class="fas fa-chart-pie text-xs"></i>
                            <span>Lihat Hasil Rekomendasi</span>
                        </a>
                    @else
                        <a href="{{ route('ukm.index') }}" class="dash-btn-secondary" style="width: 100%;">
                            <i class="fas fa-users text-xs"></i>
                            <span>Jelajahi Daftar UKM</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- ================= 2. EMPAT KARTU STATISTIK SINKRON ================= --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
            {{-- Card 1: Riwayat Asesmen --}}
            <div class="dash-stat-card">
                <div class="flex items-center justify-between mb-3">
                    <span style="font-size: 13px; font-weight: 600; color: #64748b;">Riwayat Asesmen</span>
                    <span style="width: 36px; height: 36px; border-radius: 10px; background-color: #eff6ff; color: #2563eb; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fas fa-clipboard-check text-sm"></i>
                    </span>
                </div>
                <div style="font-size: 1.4rem; font-weight: 800; color: #0f172a;">
                    {{ $totalAsesmen > 0 ? $totalAsesmen . ' Kali Pengisian' : 'Belum Mengisi' }}
                </div>
                <p style="font-size: 12px; color: #64748b; margin: 6px 0 0 0;">
                    {{ $latestResult ? 'Terakhir pada ' . $latestResult->created_at->translatedFormat('d M Y') : 'Mulai dari Penelusuran Bakat' }}
                </p>
            </div>

            {{-- Card 2: Bakat Dominan Terakhir (Bukan 'Selesai Refleksi') --}}
            <div class="dash-stat-card">
                <div class="flex items-center justify-between mb-3">
                    <span style="font-size: 13px; font-weight: 600; color: #64748b;">Potensi Dominan Terakhir</span>
                    <span style="width: 36px; height: 36px; border-radius: 10px; background-color: #ecfdf5; color: #059669; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fas fa-star text-sm"></i>
                    </span>
                </div>
                <div style="font-size: 1.15rem; font-weight: 800; color: #0f172a;" class="truncate" title="{{ $latestResult->kategori_dominan ?? 'Belum Tersedia' }}">
                    {{ $latestResult->kategori_dominan ?? 'Belum Tersedia' }}
                </div>
                <p style="font-size: 12px; color: #64748b; margin: 6px 0 0 0;">
                    @if ($latestResult && $latestResult->skor_cf_tertinggi !== null)
                        @php
                            $cfDisplay = $latestResult->skor_cf_tertinggi <= 1
                                ? number_format($latestResult->skor_cf_tertinggi * 100, 2)
                                : number_format($latestResult->skor_cf_tertinggi, 2);
                        @endphp
                        Tingkat keyakinan CF: <strong style="color: #059669;">{{ $cfDisplay }}%</strong>
                    @else
                        Skor CF muncul setelah tes selesai
                    @endif
                </p>
            </div>

            {{-- Card 3: Refleksi Diri (Sinkron) --}}
            <div class="dash-stat-card">
                <div class="flex items-center justify-between mb-3">
                    <span style="font-size: 13px; font-weight: 600; color: #64748b;">Refleksi Diri</span>
                    <span style="width: 36px; height: 36px; border-radius: 10px; background-color: #fffbeb; color: #d97706; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fas fa-book-open text-sm"></i>
                    </span>
                </div>
                <div style="font-size: 1.4rem; font-weight: 800; color: #0f172a;">
                    {{ $totalRefleksi }} Catatan
                </div>
                <p style="font-size: 12px; margin: 6px 0 0 0;">
                    <a href="{{ route('talent.refleksi') }}" style="color: #2563eb; font-weight: 600; text-decoration: none;">
                        Isi evaluasi refleksi diri &rarr;
                    </a>
                </p>
            </div>

            {{-- Card 4: Direktori UKM --}}
            <div class="dash-stat-card">
                <div class="flex items-center justify-between mb-3">
                    <span style="font-size: 13px; font-weight: 600; color: #64748b;">Direktori UKM Kampus</span>
                    <span style="width: 36px; height: 36px; border-radius: 10px; background-color: #f5f3ff; color: #7c3aed; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fas fa-users text-sm"></i>
                    </span>
                </div>
                <div style="font-size: 1.4rem; font-weight: 800; color: #0f172a;">
                    {{ $totalUkm }} UKM Aktif
                </div>
                <p style="font-size: 12px; margin: 6px 0 0 0;">
                    <a href="{{ route('ukm.index') }}" style="color: #7c3aed; font-weight: 600; text-decoration: none;">
                        Lihat daftar UKM Putra &amp; Putri &rarr;
                    </a>
                </p>
            </div>
        </div>

        {{-- ================= 3. PETUNJUK PENGISIAN (GAYA 16PERSONALITIES) ================= --}}
        <div class="dash-card p-6 md:p-8 mb-6">
            <div class="mb-6">
                <h2 style="font-size: 1.2rem; font-weight: 800; color: #1e3a8a; margin: 0 0 4px 0;">
                    Petunjuk Pengisian Kuesioner
                </h2>
                <p style="font-size: 13.5px; color: #64748b; margin: 0;">
                    Perhatikan tiga hal sederhana berikut sebelum memulai asesmen agar hasil pemetaan bakatmu akurat.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                {{-- Tips 1: Biru --}}
                <div class="tips-card tips-card-blue">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <span style="display: inline-block; padding: 4px 12px; border-radius: 9999px; font-size: 11px; font-weight: 800; letter-spacing: 0.05em; background-color: #dbeafe; color: #1d4ed8;">
                            TIPS 01
                        </span>
                        {{-- Ilustrasi SVG Kuesioner --}}
                        <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" class="shrink-0">
                            <rect x="12" y="8" width="34" height="44" rx="6" fill="#DBEAFE" stroke="#3B82F6" stroke-width="2"/>
                            <path d="M20 20L23 23L29 17" stroke="#2563EB" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <line x1="33" y1="20" x2="40" y2="20" stroke="#60A5FA" stroke-width="2.5" stroke-linecap="round"/>
                            <path d="M20 30L23 33L29 27" stroke="#2563EB" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <line x1="33" y1="30" x2="40" y2="30" stroke="#60A5FA" stroke-width="2.5" stroke-linecap="round"/>
                            <circle cx="44" cy="44" r="10" fill="#EFF6FF" stroke="#1D4ED8" stroke-width="2.5"/>
                            <line x1="51" y1="51" x2="57" y2="57" stroke="#1D4ED8" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0;">
                        Baca Pernyataan dengan Saksama
                    </h3>
                    <p style="font-size: 13px; color: #475569; line-height: 1.65; margin: 0;">
                        Pahami setiap butir pernyataan kompetensi sebelum memilih jawaban. Pastikan kamu menangkap konteks kebiasaan atau minat yang ditanyakan pada tiap aspek.
                    </p>
                </div>

                {{-- Tips 2: Hijau Emerald --}}
                <div class="tips-card tips-card-green">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <span style="display: inline-block; padding: 4px 12px; border-radius: 9999px; font-size: 11px; font-weight: 800; letter-spacing: 0.05em; background-color: #d1fae5; color: #047857;">
                            TIPS 02
                        </span>
                        {{-- Ilustrasi SVG Kejujuran & Skala Keyakinan --}}
                        <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" class="shrink-0">
                            <circle cx="32" cy="32" r="22" fill="#D1FAE5" stroke="#10B981" stroke-width="2"/>
                            <polygon points="32,16 37,32 32,48 27,32" fill="#059669"/>
                            <polygon points="32,16 37,32 32,32" fill="#34D399"/>
                            <circle cx="32" cy="32" r="3.5" fill="#FFFFFF"/>
                            <path d="M46 14L48 18L52 20L48 22L46 26L44 22L40 20L44 18L46 14Z" fill="#10B981"/>
                        </svg>
                    </div>
                    <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0;">
                        Jawab Jujur Sesuai Kondisi Diri
                    </h3>
                    <p style="font-size: 13px; color: #475569; line-height: 1.65; margin: 0;">
                        Pilih tingkat keyakinan yang paling mencerminkan dirimu saat ini, bukan jawaban yang dianggap paling ideal. Kejujuranmu menentukan akurasi bobot <em>Certainty Factor</em>.
                    </p>
                </div>

                {{-- Tips 3: Ungu Violet --}}
                <div class="tips-card tips-card-purple">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <span style="display: inline-block; padding: 4px 12px; border-radius: 9999px; font-size: 11px; font-weight: 800; letter-spacing: 0.05em; background-color: #ede9fe; color: #6d28d9;">
                            TIPS 03
                        </span>
                        {{-- Ilustrasi SVG Fokus & Roket Potensi --}}
                        <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" class="shrink-0">
                            <path d="M38 12C45 13 51 19 52 26C47 34 39 40 31 43L21 33C24 25 30 17 38 12Z" fill="#EDE9FE" stroke="#7C3AED" stroke-width="2"/>
                            <circle cx="38" cy="26" r="4.5" fill="#7C3AED"/>
                            <path d="M21 33L14 35L18 41L21 33Z" fill="#8B5CF6"/>
                            <path d="M31 43L29 50L23 46L31 43Z" fill="#8B5CF6"/>
                            <path d="M19 45C16 48 14 52 14 52C14 52 18 50 21 47" stroke="#A78BFA" stroke-width="2.5" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0;">
                        Selesaikan Secara Konsisten
                    </h3>
                    <p style="font-size: 13px; color: #475569; line-height: 1.65; margin: 0;">
                        Isi kuesioner dengan tenang hingga tuntas tanpa melewatkan butir soal, lalu lanjutkan ke tahap refleksi diri untuk memaknai potensi terbaikmu.
                    </p>
                </div>
            </div>
        </div>

        {{-- ================= 4. PANDUAN URUTAN PENGISIAN (5 LANGKAH BERURUTAN) ================= --}}
        <div class="dash-card p-6 md:p-8 mb-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2 mb-6">
                <div>
                    <h2 style="font-size: 1.2rem; font-weight: 800; color: #1e3a8a; margin: 0 0 4px 0;">
                        Urutan Pengisian Pemetaan Bakat (Mulai dari Mana?)
                    </h2>
                    <p style="font-size: 13.5px; color: #64748b; margin: 0;">
                        Ikuti urutan 5 langkah berikut secara berurutan agar rekomendasi UKM dan catatan refleksimu tersusun lengkap.
                    </p>
                </div>
                <a href="{{ route('talent.history') }}" style="font-size: 12.5px; font-weight: 700; color: #2563eb; text-decoration: none; shrink-0;">
                    <i class="fas fa-history mr-1"></i> Cek History Pengisian &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                {{-- Langkah 1 --}}
                <a href="{{ route('talent.search') }}" class="step-flow-card" style="border-color: #93c5fd; background-color: #f8fbff;">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span style="width: 30px; height: 30px; border-radius: 8px; background-color: #2563eb; color: #ffffff; font-weight: 800; font-size: 13px; display: inline-flex; align-items: center; justify-content: center;">
                                1
                            </span>
                            <span style="font-size: 10.5px; font-weight: 700; padding: 3px 9px; border-radius: 9999px; background-color: #dbeafe; color: #1d4ed8;">
                                Mulai di Sini
                            </span>
                        </div>
                        <h3 style="font-size: 14.5px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">
                            Penelusuran Bakat
                        </h3>
                        <p style="font-size: 12px; color: #475569; line-height: 1.55; margin: 0 0 12px 0;">
                            <strong>Tahap wajib pertama.</strong> Jawab kuesioner 15 kompetensi dasar untuk memetakan potensi awalmu.
                        </p>
                    </div>
                    <span style="font-size: 12px; font-weight: 700; color: #2563eb;">
                        Isi Sekarang &rarr;
                    </span>
                </a>

                {{-- Langkah 2 --}}
                <a href="{{ route('talent.development') }}" class="step-flow-card">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span style="width: 30px; height: 30px; border-radius: 8px; background-color: #e0e7ff; color: #3730a3; font-weight: 800; font-size: 13px; display: inline-flex; align-items: center; justify-content: center;">
                                2
                            </span>
                            <span style="font-size: 10.5px; font-weight: 700; padding: 3px 9px; border-radius: 9999px; background-color: #f1f5f9; color: #475569;">
                                Lanjutan
                            </span>
                        </div>
                        <h3 style="font-size: 14.5px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">
                            Pengembangan Bakat
                        </h3>
                        <p style="font-size: 12px; color: #475569; line-height: 1.55; margin: 0 0 12px 0;">
                            Lengkapi evaluasi kecerdasan majemuk untuk memperdalam arah minat dan pengembangan diri.
                        </p>
                    </div>
                    <span style="font-size: 12px; font-weight: 700; color: #34538c;">
                        Buka Tahap 2 &rarr;
                    </span>
                </a>

                {{-- Langkah 3 --}}
                <a href="{{ route('talent.portofolio') }}" class="step-flow-card">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span style="width: 30px; height: 30px; border-radius: 8px; background-color: #e0e7ff; color: #3730a3; font-weight: 800; font-size: 13px; display: inline-flex; align-items: center; justify-content: center;">
                                3
                            </span>
                            <span style="font-size: 10.5px; font-weight: 700; padding: 3px 9px; border-radius: 9999px; background-color: #f1f5f9; color: #475569;">
                                Pendukung
                            </span>
                        </div>
                        <h3 style="font-size: 14.5px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">
                            Portofolio
                        </h3>
                        <p style="font-size: 12px; color: #475569; line-height: 1.55; margin: 0 0 12px 0;">
                            Catat atau unggah pengalaman organisasi, lomba, maupun prestasi sebagai data pendukung.
                        </p>
                    </div>
                    <span style="font-size: 12px; font-weight: 700; color: #34538c;">
                        Buka Tahap 3 &rarr;
                    </span>
                </a>

                {{-- Langkah 4 --}}
                <a href="{{ route('talent.hasil') }}" class="step-flow-card">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span style="width: 30px; height: 30px; border-radius: 8px; background-color: #d1fae5; color: #065f46; font-weight: 800; font-size: 13px; display: inline-flex; align-items: center; justify-content: center;">
                                4
                            </span>
                            <span style="font-size: 10.5px; font-weight: 700; padding: 3px 9px; border-radius: 9999px; background-color: #ecfdf5; color: #047857;">
                                Analisis CF
                            </span>
                        </div>
                        <h3 style="font-size: 14.5px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">
                            Hasil Rekomendasi
                        </h3>
                        <p style="font-size: 12px; color: #475569; line-height: 1.55; margin: 0 0 12px 0;">
                            Cek grafik <em>Radar Chart</em>, 3 potensi tertinggi, dan daftar UKM dengan persentase kecocokan tertinggi.
                        </p>
                    </div>
                    <span style="font-size: 12px; font-weight: 700; color: #059669;">
                        Lihat Hasil &rarr;
                    </span>
                </a>

                {{-- Langkah 5 --}}
                <a href="{{ route('talent.refleksi') }}" class="step-flow-card">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span style="width: 30px; height: 30px; border-radius: 8px; background-color: #fef3c7; color: #92400e; font-weight: 800; font-size: 13px; display: inline-flex; align-items: center; justify-content: center;">
                                5
                            </span>
                            <span style="font-size: 10.5px; font-weight: 700; padding: 3px 9px; border-radius: 9999px; background-color: #fffbeb; color: #b45309;">
                                Penutup
                            </span>
                        </div>
                        <h3 style="font-size: 14.5px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">
                            Refleksi Diri
                        </h3>
                        <p style="font-size: 12px; color: #475569; line-height: 1.55; margin: 0 0 12px 0;">
                            Jawab 10 pertanyaan refleksi pemaknaan bakat setelah memahami hasil rekomendasimu.
                        </p>
                    </div>
                    <span style="font-size: 12px; font-weight: 700; color: #d97706;">
                        Isi Refleksi &rarr;
                    </span>
                </a>
            </div>
        </div>

        {{-- ================= 5. MENGENAL SISTEM PAKAR & 15 KOMPETENSI DASAR ================= --}}
        {{-- ================= 5. KERANGKA ILMIAH, BIOPSIKOSOSIAL-SPIRITUAL & 15 KOMPETENSI ================= --}}
        <div class="dash-card p-6 md:p-8">

            {{-- Header Section 5 --}}
            <div style="margin-bottom: 22px;">
                <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 9999px; font-size: 11.5px; font-weight: 800; background-color: #eff6ff; color: #1d4ed8; border: 1px solid #dbeafe; margin-bottom: 8px;">
                    <i class="fas fa-layer-group"></i> Kerangka Ilmiah Sistem Pakar
                </span>
                <h2 style="font-size: 1.25rem; font-weight: 800; color: #1e3a8a; margin: 0 0 6px 0;">
                    Integrasi Biopsikososial-Spiritual, Certainty Factor &amp; 15 Kompetensi UNIDA Gontor
                </h2>
                <p style="font-size: 13.5px; color: #64748b; line-height: 1.65; margin: 0;">
                    Pemetaan bakat dirancang secara holistik dengan memadukan kondisi internal mahasiswa, perhitungan kepastian pakar, serta standar kecakapan masa depan yang selaras dengan nilai kepesantrenan.
                </p>
            </div>

            {{-- Lapisan 1: Alur Logika 3 Pilar Sistem --}}
            <div class="framework-flow-grid">
                {{-- Pilar 1: Fondasi Input --}}
                <div class="framework-box" style="border-top: 3px solid #059669; background: linear-gradient(180deg, #ecfdf5 0%, #f8fafc 45%);">
                    <span style="display: inline-block; font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #047857; margin-bottom: 6px;">
                        1. Input &amp; Filter (Fondasi)
                    </span>
                    <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0;">
                        Diagnosis Biopsikososial-Spiritual
                    </h3>
                    <p style="font-size: 12.5px; color: #475569; line-height: 1.65; margin: 0;">
                        Berperan sebagai <strong>parameter diagnosis manusia secara utuh</strong> untuk membedah potensi alami (fitrah), kesiapan fisik, mental, interaksi sosial, serta nilai moral mahasiswa dari dalam diri.
                    </p>
                </div>

                {{-- Pilar 2: Mesin Penghitung --}}
                <div class="framework-box" style="border-top: 3px solid #2563eb; background: linear-gradient(180deg, #eff6ff 0%, #f8fafc 45%);">
                    <span style="display: inline-block; font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #1d4ed8; margin-bottom: 6px;">
                        2. Mesin Penghitung (Proses)
                    </span>
                    <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0;">
                        Metode Certainty Factor (CF)
                    </h3>
                    <p style="font-size: 12.5px; color: #475569; line-height: 1.65; margin: 0;">
                        Menggabungkan tingkat keyakinan jawabanmu pada setiap pernyataan dengan bobot standar pakar untuk menghasilkan <strong>persentase kecocokan</strong> yang terukur dan objektif.
                    </p>
                </div>

                {{-- Pilar 3: Output & Eksekusi --}}
                <div class="framework-box" style="border-top: 3px solid #7c3aed; background: linear-gradient(180deg, #f5f3ff 0%, #f8fafc 45%);">
                    <span style="display: inline-block; font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #6d28d9; margin-bottom: 6px;">
                        3. Target &amp; Wadah Eksekusi
                    </span>
                    <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0;">
                        15 Kompetensi &amp; Rekomendasi UKM
                    </h3>
                    <p style="font-size: 12.5px; color: #475569; line-height: 1.65; margin: 0;">
                        Menerjemahkan kecakapan abstrak pada <strong>15 kompetensi target</strong> ke dalam rekomendasi <strong>UKM konkret</strong> di UNIDA Gontor sebagai sarana latihan dan pengembangan diri nyata.
                    </p>
                </div>
            </div>

            {{-- Lapisan 2: 4 Dimensi Biopsikososial-Spiritual --}}
            <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px 20px; margin-bottom: 22px;">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                    <h3 style="font-size: 14.5px; font-weight: 800; color: #1e3a8a; margin: 0;">
                        Empat Dimensi Parameter Biopsikososial-Spiritual
                    </h3>
                    <span style="font-size: 12px; color: #64748b;">
                        Menjawab: <em>"Mahasiswa ini siap dan selaras di bidang apa?"</em>
                    </span>
                </div>

                <div class="bio-dim-grid">
                    {{-- Dimensi Biologis --}}
                    <div class="bio-dim-card">
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                            <span style="width: 26px; height: 26px; border-radius: 8px; background-color: #fee2e2; color: #dc2626; display: inline-flex; align-items: center; justify-content: center; font-size: 12px;">
                                <i class="fas fa-heartbeat"></i>
                            </span>
                            <strong style="font-size: 13px; color: #0f172a;">Dimensi Biologis</strong>
                        </div>
                        <p style="font-size: 12px; color: #475569; line-height: 1.6; margin: 0;">
                            Mengukur kesiapan fisik, stamina, dan ketahanan tubuh—krusial untuk UKM dengan aktivitas fisik intensif seperti olahraga dan bela diri.
                        </p>
                    </div>

                    {{-- Dimensi Psikologis --}}
                    <div class="bio-dim-card">
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                            <span style="width: 26px; height: 26px; border-radius: 8px; background-color: #dbeafe; color: #2563eb; display: inline-flex; align-items: center; justify-content: center; font-size: 12px;">
                                <i class="fas fa-brain"></i>
                            </span>
                            <strong style="font-size: 13px; color: #0f172a;">Dimensi Psikologis</strong>
                        </div>
                        <p style="font-size: 12px; color: #475569; line-height: 1.6; margin: 0;">
                            Menganalisis kecenderungan minat, pola pikir, kestabilan emosi, serta gaya belajar agar selaras dengan karakter mental mahasiswa.
                        </p>
                    </div>

                    {{-- Dimensi Sosial --}}
                    <div class="bio-dim-card">
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                            <span style="width: 26px; height: 26px; border-radius: 8px; background-color: #fef3c7; color: #d97706; display: inline-flex; align-items: center; justify-content: center; font-size: 12px;">
                                <i class="fas fa-people-arrows"></i>
                            </span>
                            <strong style="font-size: 13px; color: #0f172a;">Dimensi Sosial</strong>
                        </div>
                        <p style="font-size: 12px; color: #475569; line-height: 1.6; margin: 0;">
                            Mengevaluasi kemampuan berinteraksi, kerja sama tim (<em>teamwork</em>), jiwa kepemimpinan, dan adaptasi dalam berorganisasi maupun pengabdian.
                        </p>
                    </div>

                    {{-- Dimensi Spiritual --}}
                    <div class="bio-dim-card">
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                            <span style="width: 26px; height: 26px; border-radius: 8px; background-color: #d1fae5; color: #059669; display: inline-flex; align-items: center; justify-content: center; font-size: 12px;">
                                <i class="fas fa-mosque"></i>
                            </span>
                            <strong style="font-size: 13px; color: #0f172a;">Dimensi Spiritual</strong>
                        </div>
                        <p style="font-size: 12px; color: #475569; line-height: 1.6; margin: 0;">
                            Menyelaraskan potensi bawaan (fitrah) dengan nilai moral serta etika kepesantrenan UNIDA Gontor agar prestasi tetap berlandaskan spiritualitas.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Lapisan 3: Mengapa 15 Kompetensi (WEF 2020 -> UNIDA Gontor & IPKs) + Daftar Pills --}}
            <div style="border-top: 1px solid #f1f5f9; padding-top: 20px;">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    {{-- Penjelasan Asal-Usul 15 Kompetensi & IPKs --}}
                    <div class="lg:col-span-5">
                        <span style="display: inline-block; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #2563eb; margin-bottom: 4px;">
                            Standar Global &amp; Ekosistem Pondok
                        </span>
                        <h3 style="font-size: 1.05rem; font-weight: 800; color: #1e3a8a; margin: 0 0 10px 0;">
                            Mengapa Harus 15 Kompetensi?
                        </h3>
                        <p style="font-size: 13px; color: #475569; line-height: 1.7; margin: 0 0 10px 0;">
                            Ke-15 kompetensi ini berakar dari laporan <strong>World Economic Forum (WEF) – <em>The Future of Jobs Report 2020</em></strong> yang merumuskan 15 <em>soft skill</em> paling esensial untuk menghadapi tantangan masa depan.
                        </p>
                        <p style="font-size: 13px; color: #475569; line-height: 1.7; margin: 0;">
                            <strong>UNIDA Gontor</strong> kemudian mengadaptasi dan mengembangkan ke-15 kompetensi global tersebut agar selaras dengan lingkungan pendidikan pesantren, sekaligus menjadikannya salah satu tolok ukur <strong>IPKs</strong> mahasiswa yang diwadahi melalui kegiatan <strong>UKM</strong>.
                        </p>
                    </div>

                    {{-- Daftar 15 Kompetensi Dasar --}}
                    <div class="lg:col-span-7">
                        <h4 style="font-size: 13.5px; font-weight: 800; color: #34538c; margin: 0 0 6px 0;">
                            Daftar 15 Ranah Kompetensi yang Dipetakan
                        </h4>
                        <p style="font-size: 12.5px; color: #64748b; margin: 0 0 12px 0;">
                            Setiap butir kuesioner memetakan kecenderunganmu pada 15 kompetensi target pengembangan berikut:
                        </p>

                        @php
                            $daftarKompetensi = [
                                'Kepemimpinan',
                                'Akademik & Intelektual',
                                'Seni & Estetika',
                                'Bahasa & Komunikasi',
                                'Organisasi & Manajerial',
                                'Sosial & Pelayanan',
                                'Olahraga & Kesehatan Jasmani',
                                'Teknologi & Digital',
                                'Negosiasi & Diplomasi',
                                'Spiritual & Dakwah',
                                'Inovasi & Teknokratik',
                                'Penelitian & Keilmuan',
                                'Kepedulian Sosial & Kemanusiaan',
                                'Bisnis & Kewirausahaan',
                                'Mandiri & Ketahanan Diri',
                            ];
                        @endphp

                        <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                            @foreach ($daftarKompetensi as $idx => $item)
                                <span class="kompetensi-pill">
                                    <span style="color: #2563eb; font-weight: 800;">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span>{{ $item }}</span>
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</x-layouts.app>