<x-layouts.app>

    <div class="bg-white rounded-2xl mb-10 shadow-sm p-8">

        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold" style="color:#34538c">
                Peta Potensi & Bakat Anda
            </h2>
            <p class="text-gray-500">
                Berdasarkan 15 Kompetensi Dasar UNIDA Gontor
            </p>
        </div>

        <form id="exportPdfForm" action="{{ url('/talent/export-pdf/' . $hasilTerbaru->id) }}" method="POST" style="display: none;">
            @csrf
            <input type="hidden" name="chart_image" id="chart_image_input">
        </form>
        <div class="flex justify-end mb-4 w-full "> 
            <button type="button" onclick="exportToPdf()" class="px-4 py-2 rounded-xl shadow-sm transition-all bg-green-600 text-white hover:bg-green-700 font-medium" style="cursor: pointer; margin-right: 10px;">
                <i class="fas fa-print"></i>
                Export hasil pdf
            </button>
        </div>
    
        <div class="flex flex-col lg:flex-row items-start justify-center gap-8 lg:gap-10">
    
            <!-- BAGIAN RADAR CHART -->
            <div class="w-full lg:w-2/3 flex justify-center items-center">
                <div class="relative w-full max-w-100 aspect-square">
                    <canvas id="radarChart"></canvas>
                </div>
            </div>
        
            <style>
                /* Bikin scrollbar jadi tipis dan elegan */
                .skor-scrollbar::-webkit-scrollbar {
                    width: 6px; /* Ketebalan batang scrollbar */
                }
                .skor-scrollbar::-webkit-scrollbar-track {
                    background: #f8fafc; /* Warna jalur background */
                    border-radius: 10px;
                }
                .skor-scrollbar::-webkit-scrollbar-thumb {
                    background: #cbd5e1; /* Warna scrollbar-nya (abu-abu kalem) */
                    border-radius: 10px;
                }
                .skor-scrollbar::-webkit-scrollbar-thumb:hover {
                    background: #94a3b8; /* Warnanya sedikit gelap saat disorot mouse */
                }
            </style>
        
            <!-- BAGIAN RINCIAN SKOR BAKAT (TABEL) -->
            <div class="w-full lg:w-2/3 bg-[#f8fafc] rounded-xl border border-gray-200 overflow-hidden shadow-sm">
                <div class="p-5 border-b border-gray-200 bg-[#f8fafc]">
                    <h3 class="font-bold text-slate-800">Rincian Skor Bakat</h3>
                </div>
            
                <div class="flex justify-between px-5 py-3 border-b border-gray-200 text-sm text-slate-600">
                    <span>Kompetensi</span>
                    <span>Skor</span>
                </div>
                
                <div style="max-height: 490px; overflow-y: auto;" class="bg-white skor-scrollbar">
                    @php 
                        if(!empty($detailSkor)) {
                            arsort($detailSkor); 
                            $totalData = count($detailSkor);
                        } else {
                            $detailSkor = [];
                            $totalData = 0;
                        }
                    @endphp
                
                    @foreach($detailSkor as $nama => $skor)
                        @php
                            // Deteksi posisi urutan
                            $isTop3 = $loop->iteration <= 3;
                            $isBottom3 = $loop->iteration > ($totalData - 3);
        
                            // Pengaturan Warna Default (Tengah-tengah)
                            $bgClass = 'hover:bg-slate-50';
                            $textNameClass = 'text-slate-700';
                            $textScoreClass = 'text-slate-800';
        
                            // Timpa warna jika masuk Top 3 atau Bottom 3
                            if ($isTop3) {
                                $bgClass = 'bg-blue-50 hover:bg-blue-100';
                                $textNameClass = 'text-blue-700 font-semibold';
                                $textScoreClass = 'text-blue-700';
                            } elseif ($isBottom3) {
                                $bgClass = 'bg-red-50 hover:bg-red-100';
                                $textNameClass = 'text-red-600 font-semibold';
                                $textScoreClass = 'text-red-600';
                            }
                        @endphp
                        <div class="flex justify-between px-5 py-4 border-b border-gray-100 transition-colors {{ $bgClass }}">
                            
                            <span class="text-sm {{ $textNameClass }}">
                                {{ $nama }}
                            </span>
                            
                            <span class="text-sm font-bold {{ $textScoreClass }}">
                                {{ $skor }}%
                            </span>
                
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    
    </div>

    <div class="bg-blue-50 p-6 md:p-8 rounded-2xl border shadow-sm mt-18 mb-8" style="border-color:#95b9e4;">
        @php
            $semuaBakat = [];
            foreach($topBakat as $nama => $skor){
                $semuaBakat[] = [
                    'nama' => $nama,
                    'skor' => $skor
                ];
            }
    
            // Ambil 3 Teratas dan 3 Terbawah
            $top3 = array_slice($semuaBakat, 0, 3);
            $bottom3 = array_slice($semuaBakat, -3);
        @endphp
    
        <h3 class="text-xl font-bold text-center mb-6 flex items-center justify-center gap-2" style="color:#34538c">
            <i class="fas fa-chart-pie"></i> Ringkasan Analisis 
        </h3>
    
        {{-- BARIS 1: 3 TERTINGGI (BIRU) --}}
        <h4 class="font-bold text-blue-800 mb-3 text-center md:text-left mt-2">3 Potensi Tertinggi</h4>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            @foreach($top3 as $bakat)
                <div class="bg-white border-b-4 border-blue-500 rounded-xl p-5 text-center shadow-md hover:-translate-y-1 transition-transform">
                    <h3 class="font-medium mt-1 text-gray-600 text-sm">{{ $bakat['nama'] }}</h3>
                    <p class="text-3xl font-bold mt-1 text-blue-600">{{ $bakat['skor'] }}%</p>
                </div>
            @endforeach
        </div>
    
        {{-- BARIS 2: 3 TERENDAH (MERAH) --}}
        <h4 class="font-bold text-red-700 mb-3 text-center md:text-left mt-6">3 Potensi Terendah</h4>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($bottom3 as $bakat)
                <div class="bg-white border-b-4 border-red-500 rounded-xl p-5 text-center shadow-md hover:-translate-y-1 transition-transform">
                    <h3 class="font-medium mt-1 text-gray-600 text-sm">{{ $bakat['nama'] }}</h3>
                    <p class="text-3xl font-bold mt-1 text-red-600">{{ $bakat['skor'] }}%</p>
                </div>
            @endforeach
        </div>
    
        {{-- TEKS INTERPRETASI --}}
        <div class="mt-8 bg-white rounded-xl p-6 shadow-sm border border-gray-100">
            <h4 class="font-bold text-[#34538c] mb-3">
                Interpretasi Peta Potensi Anda
            </h4>
            <p class="text-gray-700 leading-relaxed">
                Berdasarkan hasil kuesioner, Anda memiliki potensi dominan pada
                <b>{{ $top3[0]['nama'] ?? '-' }}</b>,
                <b>{{ $top3[1]['nama'] ?? '-' }}</b>,
                dan
                <b>{{ $top3[2]['nama'] ?? '-' }}</b>.
                Kombinasi ketiga kompetensi tersebut menunjukkan bahwa Anda memiliki peluang besar untuk berkembang secara optimal pada bidang yang sejalan dengan kemampuan tersebut.
            </p>
            <p class="mt-3 text-gray-700 leading-relaxed">
                Sementara itu, aspek
                <b>{{ $bottom3[0]['nama'] ?? '-' }}</b>, 
                <b>{{ $bottom3[1]['nama'] ?? '-' }}</b>, 
                dan 
                <b>{{ $bottom3[2]['nama'] ?? '-' }}</b> 
                berada pada posisi terendah. Aspek-aspek ini dapat Anda jadikan sebagai area evaluasi dan eksplorasi lebih lanjut agar potensi diri Anda menjadi lebih seimbang dan menyeluruh.
            </p>
        </div>
    </div>
    {{-- ========================= --}}
    {{-- REKOMENDASI UKM --}}
    {{-- ========================= --}}

    <div class="mt-10">

        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold" style="color: #34538c">Rekomendasi UKM</h2>
            <p class="text-gray-500">Berdasarkan kecocokan profil bakat Anda</p>
        </div>

        <style>
            /* CSS Khusus agar warna Biru Tua anti-gagal */
            .btn-aktif {
                background-color: #2563eb !important;
                border-color: #2563eb !important;
                color: white !important;
                font-weight: 700 !important;
                transform: scale(1.05);
            }
            .btn-pasif {
                background-color: white !important;
                border-color: #d1d5db !important;
                color: #6b7280 !important;
                font-weight: 500 !important;
            }
            .btn-pasif:hover {
                background-color: #eff6ff !important; /* Biru muda saat disorot */
                border-color: #34538c !important;
                color: #34538c !important;
            }
        </style>
        
        {{-- Tombol Filter bergaya Kapsul Modern --}}
        <div class="flex justify-center gap-4 mb-10">
            <button
                id="btn-putri"
                onclick="showUKM('putri')"
                class="px-8 py-2.5 rounded-full text-sm transition-all duration-300 border shadow-sm btn-aktif">
                Putri
            </button>
        
            <button
                id="btn-putra"
                onclick="showUKM('putra')"
                class="px-8 py-2.5 rounded-full text-sm transition-all duration-300 border shadow-sm btn-pasif">
                Putra
            </button>
        </div>

        {{-- ================= PUTRI ================= --}}
        <div id="ukm-putri" class="grid md:grid-cols-3 gap-6 transition-opacity duration-300">
            @forelse($rekomendasiPutri as $ukm)
                @php
                    // Ambil data gambar, jika NULL jadikan string kosong
                    $gambar_db = $ukm['gambar'] ?? '';
                    // Pecah berdasarkan koma
                    $kumpulan_foto = explode(',', $gambar_db);
                    // Ambil foto pertama saja untuk cover
                    $foto_cover = trim($kumpulan_foto[0]);
                @endphp

                <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100 cursor-pointer hover:shadow-lg transform transition hover:-translate-y-1"
                    onclick="bukaModalUKM(
                        '{{ addslashes($ukm['UKM']) }}',
                        '{{ addslashes($ukm['deskripsi'] ?? 'Deskripsi belum tersedia saat ini.') }}',
                        '{{ addslashes($gambar_db) }}',
                        '{{ $ukm['persen'] }}'
                    )">
                    
                    {{-- Wadah Gambar Card --}}
                    <div class="w-full aspect-video bg-slate-100 flex items-center justify-center border-b border-gray-100 overflow-hidden">
                        <img 
                            src="{{ $foto_cover ? asset($foto_cover) : '' }}" 
                            onerror="this.src='https://placehold.co/400x200/e2e8f0/475569?text=UKM+Image'" 
                            class="w-full h-full object-contain p-3" 
                            alt="{{ $ukm['UKM'] }}"
                        >
                    </div>

                    <div class="p-5">
                        <h3 class="font-bold text-lg text-gray-800">{{ $ukm['UKM'] }}</h3>
                        <div class="mt-3">
                            <div class="flex justify-between text-sm mb-1 text-gray-600">
                                <span>Kecocokan</span>
                                <span class="font-bold">{{ $ukm['persen'] }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $ukm['persen'] }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-8 text-gray-500 bg-white rounded-2xl border border-dashed border-gray-300">
                    Belum ada rekomendasi UKM Putri yang sesuai.
                </div>
            @endforelse
        </div>

        {{-- ================= PUTRA ================= --}}
        <div id="ukm-putra" class="grid md:grid-cols-3 gap-6 transition-opacity duration-300">
            @forelse($rekomendasiPutra as $ukm)
                @php
                    // Ambil data gambar, jika NULL jadikan string kosong
                    $gambar_db = $ukm['gambar'] ?? '';
                    // Pecah berdasarkan koma
                    $kumpulan_foto = explode(',', $gambar_db);
                    // Ambil foto pertama saja untuk cover kartu
                    $foto_cover = trim($kumpulan_foto[0]);
                @endphp

                <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100 cursor-pointer hover:shadow-lg transform transition hover:-translate-y-1"
                    onclick="bukaModalUKM(
                        '{{ addslashes($ukm['UKM']) }}', 
                        '{{ addslashes($ukm['deskripsi'] ?? 'Deskripsi detail tentang UKM ' . $ukm['UKM'] . ' belum tersedia saat ini.') }}', 
                        '{{ addslashes($gambar_db) }}', 
                        '{{ $ukm['persen'] }}'
                    )">
                    
                    {{-- Wadah Gambar Card Anti-Crop (Rasio 16:9) --}}
                    <div class="w-full aspect-video bg-slate-100 flex items-center justify-center border-b border-gray-100 overflow-hidden">
                        <img 
                            src="{{ $foto_cover ? asset($foto_cover) : '' }}" 
                            onerror="this.src='https://placehold.co/400x200/e2e8f0/475569?text=UKM+Image'" 
                            class="w-full h-full object-contain p-3" 
                            alt="{{ $ukm['UKM'] }}"
                        >
                    </div>

                    <div class="p-5">
                        <h3 class="font-bold text-lg text-gray-800">{{ $ukm['UKM'] }}</h3>
                        <div class="mt-3">
                            <div class="flex justify-between text-sm mb-1 text-gray-600">
                                <span>Kecocokan</span>
                                <span class="font-bold">{{ $ukm['persen'] }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $ukm['persen'] }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-8 text-gray-500 bg-white rounded-2xl border border-dashed border-gray-300">
                    Belum ada rekomendasi UKM Putra yang sesuai.
                </div>
            @endforelse
        </div>
    </div>

    <style>
        /* Sembunyikan scrollbar tapi tetap bisa di-scroll */
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    

{{-- ================= PENUTUP MOTIVASIONAL ISLAM & TAFSIR (3 QUOTES) ================= --}}
    <style>
        .motivasi-wrapper {
            background-color: #eff6ff;
            border: 1.5px solid #bfdbfe;
            border-radius: 22px;
            padding: 24px 28px;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            overflow: hidden;
            box-sizing: border-box;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            transition: background-color 0.45s ease, border-color 0.45s ease;
        }

        .motivasi-header-icon,
        .motivasi-header-title {
            transition: color 0.45s ease;
        }

        .motivasi-divider {
            border: 0;
            border-top: 1px solid #dbeafe;
            margin: 14px 0 20px 0;
            transition: border-color 0.45s ease;
        }

        /* Track Horizontal Scroll: 1 Slide = 1 Quote + Makna Tafsir */
        .motivasi-track {
            display: flex;
            gap: 0;
            width: 100%;
            overflow-x: auto;
            scroll-behavior: smooth;
            scroll-snap-type: x mandatory;
            box-sizing: border-box;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .motivasi-track::-webkit-scrollbar {
            display: none;
        }

        .motivasi-slide {
            flex: 0 0 100%;
            width: 100%;
            scroll-snap-align: start;
            box-sizing: border-box;
            padding: 2px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* Kartu Putih Kutipan Utama */
        .motivasi-card {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 22px 26px;
            width: 100%;
            box-sizing: border-box;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.06);
            display: flex;
            align-items: flex-start;
            gap: 16px;
            border-left-width: 5px;
            border-left-style: solid;
        }

        .motivasi-card-blue  { border-left-color: #2563eb; }
        .motivasi-card-green { border-left-color: #059669; }
        .motivasi-card-amber { border-left-color: #d97706; }

        .motivasi-quote {
            color: #1e293b;
            font-size: 15px;
            font-weight: 600;
            line-height: 1.65;
            margin: 0 0 12px 0;
        }

        .motivasi-badge {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 6px;
        }
        .motivasi-badge-blue  { background-color: #dbeafe; color: #1d4ed8; }
        .motivasi-badge-green { background-color: #d1fae5; color: #047857; }
        .motivasi-badge-amber { background-color: #fef3c7; color: #b45309; }

        /* Bagian Makna / Tafsiran di dalam Kotak Luar */
        .motivasi-tafsir {
            padding: 4px 8px 2px 8px;
            box-sizing: border-box;
        }

        .motivasi-tafsir-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 6px;
        }

        .motivasi-tafsir-text {
            color: #334155;
            font-size: 13.5px;
            line-height: 1.7;
            margin: 0 0 8px 0;
            text-align: justify;
        }

        .motivasi-tafsir-ref {
            display: block;
            font-size: 11.5px;
            font-style: italic;
            color: #64748b;
        }

        @media (max-width: 640px) {
            .motivasi-wrapper {
                padding: 20px;
            }
            .motivasi-card {
                padding: 18px 20px;
                gap: 12px;
            }
            .motivasi-tafsir-text {
                text-align: left;
            }
        }

        /* Indikator Dots & Tombol Navigasi */
        .motivasi-dot {
            height: 8px;
            width: 8px;
            border-radius: 9999px;
            background-color: rgba(100, 116, 139, 0.3);
            border: none;
            padding: 0;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .motivasi-dot.is-active {
            width: 24px;
        }

        .motivasi-nav-btn {
            width: 34px;
            height: 34px;
            border-radius: 9999px;
            background-color: #ffffff;
            border: 1px solid rgba(148, 163, 184, 0.45);
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
        }
        .motivasi-nav-btn:hover {
            background-color: #f8fafc;
            color: #0f172a;
            transform: scale(1.05);
        }
    </style>

    <div id="motivasi-box" class="motivasi-wrapper mt-8 mb-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <i id="motivasi-header-icon" class="fas fa-star-and-crescent text-lg motivasi-header-icon" style="color: #1d4ed8; margin-right: 10px;"></i>
                <h3 id="motivasi-header-title" class="text-base md:text-lg font-bold motivasi-header-title" style="color: #1e3a8a;">
                    Penutup Motivasional Islam
                </h3>
            </div>
            <span id="motivasi-counter" class="text-xs font-bold px-3 py-1 rounded-full bg-white/80 text-slate-600 shadow-xs">
                1 / 3
            </span>
        </div>

        <hr id="motivasi-divider" class="motivasi-divider">

        <div id="motivasi-track" class="motivasi-track">

            {{-- Slide 1: Biru (Sumber 1 - Tafsir QS. At-Tin: 4) --}}
            <div class="motivasi-slide" data-theme="blue">
                <div class="motivasi-card motivasi-card-blue">
                    <i class="fas fa-book-open text-xl mt-1 shrink-0" style="color: #2563eb;"></i>
                    <div>
                        <p class="motivasi-quote">
                            "Kami telah menciptakan manusia dalam bentuk yang sebaik-baiknya."
                        </p>
                        <span class="motivasi-badge motivasi-badge-blue">
                            QS. At-Tin: 4
                        </span>
                    </div>
                </div>
                <div class="motivasi-tafsir">
                    <span class="motivasi-tafsir-label" style="color: #1d4ed8;">
                        <i class="fas fa-lightbulb"></i> Makna &amp; Tafsir
                    </span>
                    <p class="motivasi-tafsir-text">
                        Allah menciptakan manusia dengan tubuh yang tegak serta menganugerahkan kemampuan memahami, berbicara, mengatur, dan berbuat bijak, sehingga memungkinkannya menjadi khalifah dan menjalankan peran terbaik di muka bumi sebagaimana yang Allah kehendaki.
                    </p>
                    <span class="motivasi-tafsir-ref">
                        Sumber: Zubdatut Tafsir Min Fathil Qadir — Syaikh Dr. Muhammad Sulaiman Al-Asyqar
                    </span>
                </div>
            </div>

            {{-- Slide 2: Hijau (Sumber 2 - Syarh Tsalatsah al-Ushul) --}}
            <div class="motivasi-slide" data-theme="green">
                <div class="motivasi-card motivasi-card-green">
                    <i class="fas fa-comment-dots text-xl mt-1 shrink-0" style="color: #059669;"></i>
                    <div>
                        <p class="motivasi-quote">
                            "Setiap orang dimudahkan menuju apa yang telah diciptakan untuknya."
                        </p>
                        <span class="motivasi-badge motivasi-badge-green">
                            HR. Bukhari dan Muslim
                        </span>
                    </div>
                </div>
                <div class="motivasi-tafsir">
                    <span class="motivasi-tafsir-label" style="color: #047857;">
                        <i class="fas fa-lightbulb"></i> Makna &amp; Penjelasan Hadis
                    </span>
                    <p class="motivasi-tafsir-text">
                        Iman kepada takdir dan potensi diri tidak berarti bersikap pasrah tanpa usaha. Rasulullah ﷺ tetap memerintahkan umatnya untuk beramal dan berikhtiar, karena siapa yang memilih jalan kebaikan akan Allah mudahkan langkahnya menuju kebaikan tersebut.
                    </p>
                    <span class="motivasi-tafsir-ref">
                        Sumber: Syarh Tsalatsah al-Ushul — Syaikh Muhammad bin Shalih al-'Utsaimin (h. 115)
                    </span>
                </div>
            </div>

            {{-- Slide 3: Kuning / Amber (Sumber 3 - Potensi & Kecenderungan Masing-Masing) --}}
            <div class="motivasi-slide" data-theme="amber">
                <div class="motivasi-card motivasi-card-amber">
                    <i class="fas fa-pen-nib text-xl mt-1 shrink-0" style="color: #d97706;"></i>
                    <div>
                        <p class="motivasi-quote">
                            "Setiap manusia memiliki jalan dan kemampuan unik yang Allah titipkan kepadanya; tugasnya adalah mengenali dan memanfaatkannya untuk kebaikan"
                        </p>
                        <span class="motivasi-badge motivasi-badge-amber">
                            Imam Ibn Qayyim al-Jauziyyah
                        </span>
                    </div>
                </div>
                <div class="motivasi-tafsir">
                    <span class="motivasi-tafsir-label" style="color: #b45309;">
                        <i class="fas fa-lightbulb"></i> Makna &amp; Hikmah
                    </span>
                    <p class="motivasi-tafsir-text">
                        Allah menciptakan manusia dengan bakat, watak, dan kecenderungan yang beragam—ada yang unggul dalam ilmu, kepemimpinan, ketekunan, maupun keterampilan teknis. Setiap orang punya pintu kebaikan masing-masing, dan akan bernilai ibadah apabila dijalani dengan ikhlas serta memberi manfaat bagi sesama.
                    </p>
                    <span class="motivasi-tafsir-ref">
                        Sumber: Shahih Fiqih — Pentingnya Menyadari Potensi dan Kecenderungan Masing-Masing untuk Menjadi Pribadi yang Bermanfaat
                    </span>
                </div>
            </div>

        </div>

        {{-- Footer: Indikator Titik & Tombol Navigasi --}}
        <div class="mt-5 pt-3" style="display: grid; grid-template-columns: 1fr auto 1fr; align-items: center;">
            <div></div>
            <div id="motivasi-dots" class="flex items-center gap-2"></div>
        </div>
    </div>

    <script>
        const motivasiThemes = {
            blue:  { bg: '#eff6ff', border: '#bfdbfe', divider: '#dbeafe', title: '#1e3a8a', accent: '#2563eb' },
            green: { bg: '#ecfdf5', border: '#a7f3d0', divider: '#d1fae5', title: '#065f46', accent: '#059669' },
            amber: { bg: '#fffbeb', border: '#fde68a', divider: '#fef3c7', title: '#92400e', accent: '#d97706' }
        };

        let currentSlide = 0;
        let motivasiInterval = null;

        function applyMotivasiTheme(index) {
            const slides = document.querySelectorAll('.motivasi-slide');
            const box = document.getElementById('motivasi-box');
            const divider = document.getElementById('motivasi-divider');
            const headerIcon = document.getElementById('motivasi-header-icon');
            const headerTitle = document.getElementById('motivasi-header-title');
            const counter = document.getElementById('motivasi-counter');

            if (!slides[index] || !box) return;

            const themeKey = slides[index].dataset.theme || 'blue';
            const palette = motivasiThemes[themeKey] || motivasiThemes.blue;

            box.style.backgroundColor = palette.bg;
            box.style.borderColor = palette.border;
            if (divider) divider.style.borderTopColor = palette.divider;
            if (headerIcon) headerIcon.style.color = palette.accent;
            if (headerTitle) headerTitle.style.color = palette.title;
            if (counter) {
                counter.innerText = `${index + 1} / ${slides.length}`;
                counter.style.color = palette.title;
            }

            document.querySelectorAll('.motivasi-dot').forEach((dot, idx) => {
                if (idx === index) {
                    dot.classList.add('is-active');
                    dot.style.backgroundColor = palette.accent;
                } else {
                    dot.classList.remove('is-active');
                    dot.style.backgroundColor = 'rgba(100, 116, 139, 0.28)';
                }
            });
        }

        function goToSlide(index) {
            const track = document.getElementById('motivasi-track');
            const slides = document.querySelectorAll('.motivasi-slide');
            if (!track || slides.length === 0) return;

            currentSlide = (index + slides.length) % slides.length;
            track.scrollTo({
                left: currentSlide * track.clientWidth,
                behavior: 'smooth'
            });
            applyMotivasiTheme(currentSlide);
        }

        function manualSlideMotivasi(direction) {
            goToSlide(currentSlide + direction);
            resetAutoSlide();
        }

        function startAutoSlide() {
            stopAutoSlide();
            motivasiInterval = setInterval(() => {
                goToSlide(currentSlide + 1);
            }, 6000);
        }

        function stopAutoSlide() {
            if (motivasiInterval) {
                clearInterval(motivasiInterval);
                motivasiInterval = null;
            }
        }

        function resetAutoSlide() {
            stopAutoSlide();
            startAutoSlide();
        }

        document.addEventListener('DOMContentLoaded', () => {
            const track = document.getElementById('motivasi-track');
            const slides = document.querySelectorAll('.motivasi-slide');
            const dotsContainer = document.getElementById('motivasi-dots');
            const box = document.getElementById('motivasi-box');

            if (dotsContainer && slides.length > 0) {
                dotsContainer.innerHTML = '';
                slides.forEach((_, idx) => {
                    const dot = document.createElement('button');
                    dot.type = 'button';
                    dot.className = 'motivasi-dot';
                    dot.setAttribute('aria-label', `Kutipan ${idx + 1}`);
                    dot.addEventListener('click', () => {
                        goToSlide(idx);
                        resetAutoSlide();
                    });
                    dotsContainer.appendChild(dot);
                });
            }

            let scrollTimeout = null;
            if (track) {
                track.addEventListener('scroll', () => {
                    clearTimeout(scrollTimeout);
                    scrollTimeout = setTimeout(() => {
                        if (track.clientWidth > 0) {
                            const detectedIndex = Math.round(track.scrollLeft / track.clientWidth);
                            if (detectedIndex !== currentSlide) {
                                currentSlide = detectedIndex;
                                applyMotivasiTheme(currentSlide);
                            }
                        }
                    }, 90);
                });
            }

            applyMotivasiTheme(0);

            if (box) {
                startAutoSlide();
                box.addEventListener('mouseenter', stopAutoSlide);
                box.addEventListener('mouseleave', startAutoSlide);
                box.addEventListener('touchstart', stopAutoSlide, { passive: true });
                box.addEventListener('touchend', startAutoSlide);
            }
        });
    </script>
{{-- ==================================================================================== --}}
    
    {{-- Tombol Refleksi Diri --}}
    <div class="mt-10 mb-16 text-center">
        <p class="text-2xs font-bold text-[#34538c] mb-4">Ingin mengetahui lebih dalam tentang kesadaran potensi Anda?</p>
        <a href="{{ route('talent.refleksi') }}" class="inline-flex items-center justify-center bg-white text-blue-700 hover:bg-blue-700 hover:text-white px-8 py-3 rounded-full text-sm font-bold transition-all duration-300 shadow-md hover:shadow-lg hover:scale-105 border border-blue-50">
            Isi Refleksi Diri <i class="fas fa-arrow-right ml-2"></i>
        </a>
    </div>

    <div id="ukm-modal" class="fixed inset-0 z-100 hidden items-center justify-center bg-slate-900/40 backdrop-blur-sm transition-opacity duration-300 opacity-0 px-4 py-10 overflow-y-auto" style="display: none;">
        <div class="relative w-full max-w-2xl mx-auto my-auto flex items-center justify-center min-h-[calc(100vh-5rem)]">

            <div id="ukm-modal-content" class="bg-white rounded-3xl w-full max-w-2xl max-h-[90vh] overflow-hidden shadow-2xl transform scale-95 transition-transform duration-300 flex flex-col relative">
                
                <button onclick="tutupModalUKM()" class="absolute top-4 right-4 w-9 h-9 flex items-center justify-center bg-black/30 hover:bg-red-500 rounded-full text-white transition-colors z-10 backdrop-blur-md">
                    <i class="fas fa-times"></i>
                </button>

                {{-- ⚠️ PASTIKAN BAGIAN INI SUDAH DIUBAH MENJADI SLIDER CONTAINER --}}
                <div id="modal-slider-container" class="w-full aspect-video flex overflow-x-auto snap-x snap-mandatory hide-scrollbar bg-slate-100 border-b border-gray-200 relative">
                    
                    {{-- Overlay Judul UKM (Harus ada di dalam container ini) --}}
                    <div class="absolute bottom-0 left-0 right-0 bg-linear-to-t from-slate-900/90 to-transparent p-6 pointer-events-none z-10">
                        <h2 id="modal-ukm-title" class="text-2xl md:text-3xl font-bold text-white">Nama UKM</h2>
                    </div>
                </div>

                <div class="p-6 md:p-8 overflow-y-auto skor-scrollbar">
                    
                    <div class="flex items-center justify-between mb-5 border-b border-gray-100 pb-4">
                        <span class="text-sm font-semibold text-slate-500">Tingkat Kecocokan:</span>
                        <span id="modal-ukm-percent" class="px-4 py-1.5 bg-[#eef3fc] text-[#34538c] font-bold rounded-full text-sm border border-blue-100">
                            0%
                        </span>
                    </div>
                    
                    <h4 class="text-base font-bold text-[#34538c] mb-3 flex items-center">
                        <i class="fas fa-info-circle mr-2"></i> Tentang UKM
                    </h4>
                    
                    <p id="modal-ukm-desc" class="text-sm md:text-base text-slate-600 leading-relaxed text-justify whitespace-pre-line">
                        Deskripsi UKM akan muncul di sini...
                    </p>

                    <div class="mt-8 text-right">
                        <button onclick="tutupModalUKM()" class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-full text-sm font-bold shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                            Tutup
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Load Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // ==========================================
        // 1. FUNGSI FILTER UKM (Ditaruh di luar agar bisa dipanggil onclick)
        // ==========================================
        function showUKM(gender) {
            const divPutri = document.getElementById('ukm-putri');
            const divPutra = document.getElementById('ukm-putra');
            const btnPutri = document.getElementById('btn-putri');
            const btnPutra = document.getElementById('btn-putra');

            if (!divPutri || !divPutra || !btnPutri || !btnPutra) return;

            // Sembunyikan daftar UKM
            divPutri.classList.add('hidden');
            divPutra.classList.add('hidden');

            // Kelas dasar (ukuran dan bentuk kapsul) yang selalu nempel
            const baseClass = "px-8 py-2.5 rounded-full text-sm transition-all duration-300 border shadow-sm ";

            if (gender === 'putri') {
                divPutri.classList.remove('hidden');
                
                // Set Putri jadi Biru Tua, Putra jadi Putih
                btnPutri.className = baseClass + "btn-aktif shadow-md";
                btnPutra.className = baseClass + "btn-pasif";
            } else {
                divPutra.classList.remove('hidden');
                
                // Set Putra jadi Biru Tua, Putri jadi Putih
                btnPutra.className = baseClass + "btn-aktif shadow-md";
                btnPutri.className = baseClass + "btn-pasif";
            }
        }

        // Variabel global untuk menyimpan "mesin" penggerak slider
        let autoSlideInterval;

        // Fungsi untuk MEMBUKA Modal (Versi Slider Otomatis)
        function bukaModalUKM(nama, deskripsi, kumpulanGambar, persen) {
            // 1. Isi teks dasar ke dalam modal
            document.getElementById('modal-ukm-title').innerText = nama;
            document.getElementById('modal-ukm-desc').innerText = deskripsi;
            document.getElementById('modal-ukm-percent').innerText = persen + '%';

            // 2. Ambil elemen container slider gambar
            const sliderContainer = document.getElementById('modal-slider-container');
            const fotoArray = kumpulanGambar.split(','); // Pecah teks gambar
            
            if (sliderContainer) {
                // Bersihkan foto-foto dari UKM yang dibuka sebelumnya
                const existingSlides = sliderContainer.querySelectorAll('.slide-item');
                existingSlides.forEach(slide => slide.remove());

                const baseUrl = "{{ asset('') }}"; 

                // Looping untuk membuat elemen gambar baru
                fotoArray.forEach(foto => {
                    const pathFoto = foto.trim(); 
                    if(pathFoto !== '') {
                        const slideDiv = document.createElement('div');
                        slideDiv.className = "slide-item min-w-full h-full snap-center flex items-center justify-center p-4";
                        
                        slideDiv.innerHTML = `
                            <img src="${baseUrl}${pathFoto}" 
                                 onerror="this.src='https://placehold.co/800x450/e2e8f0/475569?text=UKM+Image'" 
                                 class="w-full h-full object-contain" 
                                 alt="Foto Slide UKM">
                        `;
                        
                        sliderContainer.insertBefore(slideDiv, sliderContainer.lastElementChild);
                    }
                });

                // Reset posisi scroll kembali ke gambar pertama
                sliderContainer.scrollLeft = 0;
            }

            // 3. Tampilkan modal dengan animasi
            const modal = document.getElementById('ukm-modal');
            const modalContent = document.getElementById('ukm-modal-content');
            
            if (modal && modalContent) {
                modal.style.display = "flex";
                modal.classList.remove('hidden');
                
                setTimeout(() => {
                    modal.classList.remove('opacity-0');
                    modalContent.classList.remove('scale-95');
                    modalContent.classList.add('scale-100');
                }, 10);
            }

            // 4. LOGIKA AUTO-SLIDE (Jalan sendiri)
            clearInterval(autoSlideInterval); // Matikan interval lama jika ada
            
            // Jalankan hanya jika jumlah fotonya lebih dari 1
            if (fotoArray.length > 1) {
                // Geser otomatis setiap 3000 milidetik (3 detik)
                autoSlideInterval = setInterval(() => {
                    if (sliderContainer) {
                        // Hitung batas maksimal geseran
                        const maxScroll = sliderContainer.scrollWidth - sliderContainer.clientWidth;
                        
                        // Jika posisi scroll sudah mentok di ujung kanan, kembalikan ke awal (kiri)
                        // Dikurangi 10 untuk toleransi pembulatan piksel browser
                        if (sliderContainer.scrollLeft >= maxScroll - 10) {
                            sliderContainer.scrollTo({ left: 0, behavior: 'smooth' });
                        } else {
                            // Geser ke kanan sebesar lebar 1 elemen gambar
                            sliderContainer.scrollBy({ left: sliderContainer.clientWidth, behavior: 'smooth' });
                        }
                    }
                }, 3000); 
            }
        }

        // Fungsi untuk MENUTUP Modal
        function tutupModalUKM() {
            const modal = document.getElementById('ukm-modal');
            const modalContent = document.getElementById('ukm-modal-content');
            
            // ⚠️ PENTING: Matikan mesin auto-slide agar tidak memakan memori di latar belakang
            clearInterval(autoSlideInterval);
            
            // Jalankan animasi keluar
            modal.classList.add('opacity-0');
            modalContent.classList.remove('scale-100');
            modalContent.classList.add('scale-95');
            
            // Sembunyikan sepenuhnya setelah animasi selesai
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.style.display = "none";
            }, 300);
        }
        

        // Fungsi untuk menggeser slider motivasi
        function slideSearchQuote(direction) {
            const slider = document.getElementById('search-quote-slider');
            // Geser selebar card
            const scrollAmount = slider.clientWidth * 0.70; 
            
            slider.scrollBy({ 
                left: direction * scrollAmount, 
                behavior: 'smooth' 
            });
        }

        
        function exportToPdf() {
            // Pastikan ID 'radarChart' ini benar-benar ada di tag <canvas> kamu ya!
            const canvas = document.getElementById('radarChart'); 

            if (canvas) {
                const base64Image = canvas.toDataURL('image/png');
                
                // NAMA ID SUDAH DISAMAKAN: chart_image_input
                document.getElementById('chart_image_input').value = base64Image;
                
                document.getElementById('exportPdfForm').submit();
            } else {
                alert('Grafik belum termuat sempurna, silakan tunggu sebentar.');
            }
        }
        

        // ==========================================
        // 2. EKSEKUSI SAAT HALAMAN SELESAI DIMUAT
        // ==========================================
        document.addEventListener('DOMContentLoaded', function() {
            
            // A. Panggil filter default (Putri)
            showUKM('putri');

            // B. Render Radar Chart
            const detailSkor = @json($detailSkor);
            
            // Memisahkan nama kategori dan nilainya untuk grafik
            const labels = Object.keys(detailSkor);
            const dataSkor = Object.values(detailSkor);

            const ctx = document.getElementById('radarChart').getContext('2d');
            new Chart(ctx, {
                type: 'radar',
                data: {
                    labels: {!! json_encode(array_keys($chartSkor)) !!},
                    datasets: [{
                        // label: 'Skor Bakat (%)',
                        data: {!! json_encode(array_values($chartSkor)) !!},
                        backgroundColor: 'rgba(59, 130, 246, 0.2)', // Warna bg-blue-500 transparan
                        borderColor: 'rgba(59, 130, 246, 1)',
                        borderWidth: 2,
                        pointBackgroundColor: 'rgba(59, 130, 246, 1)'
                    }]
                },
                options: {
                    // 1. TAMBAHKAN PADDING DI SINI 👇
                    layout: {
                        padding: 40 // Memberikan jarak 40px di sekeliling chart biar teks aman
                    },
                    plugins: {
                        legend: {
                            display: false 
                        }
                    },
                    scales: {
                        r: {
                            min: 0,
                            max: 100,
                            ticks: { 
                                stepSize: 50,
                                display: false
                            },
                            // 2. PASTIKAN TYPO 'poinLabels' SUDAH DIUBAH JADI 'pointLabels' 👇
                            pointLabels: {
                                font: {
                                    size: 11 // Kita kecilin dikit dari 14 ke 11 biar lebih rapi dan elegan
                                },
                                color: '#4b5563'
                            }
                        }
                    }
                }
            });
        });
    </script>


</x-layouts.app>