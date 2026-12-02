<x-layouts.app>
    <style>
        /* Tombol Filter Kapsul */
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
            background-color: #eff6ff !important;
            border-color: #34538c !important;
            color: #34538c !important;
        }

        /* Kartu Grid Gambar UKM */
        .ukm-grid-card {
            border: 1.5px solid #e2e8f0;
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            will-change: transform;
        }
        .ukm-grid-card:hover {
            transform: translateY(-4px);
        }
        .ukm-grid-card:hover .ukm-card-img {
            transform: scale(1.03);
        }
        .ukm-card-img {
            transition: transform 0.35s ease;
            image-rendering: auto;
            backface-visibility: hidden;
            transform: translateZ(0);
        }
        .ukm-detail-link {
            color: #2563eb;
            transition: color 0.25s ease;
        }

        /* Scrollbar & Hide Scrollbar */
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        .skor-scrollbar::-webkit-scrollbar { width: 6px; }
        .skor-scrollbar::-webkit-scrollbar-track { background: #f8fafc; border-radius: 10px; }
        .skor-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .skor-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* --- Modal Landscape Split-View --- */
        .ukm-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background-color: rgba(15, 23, 42, 0.58);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            transition: opacity 0.25s ease;
        }

        .ukm-modal-box {
            background-color: #ffffff;
            border-radius: 24px;
            width: 100%;
            max-width: 1120px;
            max-height: 90vh;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.3);
            display: grid;
            grid-template-columns: 1.35fr 1fr;
            transform: scale(0.95);
            transition: transform 0.25s ease;
        }

        .ukm-modal-left {
            position: relative;
            width: 100%;
            aspect-ratio: 4 / 3;
            background-color: #0f172a;
            overflow: hidden;
        }

        .ukm-modal-right {
            display: flex;
            flex-direction: column;
            max-height: 90vh;
            overflow: hidden;
            background-color: #ffffff;
            border-left: 1px solid #f1f5f9;
        }

        .ukm-slider-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 38px;
            height: 38px;
            border-radius: 9999px;
            background-color: rgba(255, 255, 255, 0.92);
            border: 1px solid rgba(203, 213, 225, 0.8);
            color: #1e293b;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 15;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2);
            transition: all 0.2s ease;
        }
        .ukm-slider-arrow:hover {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            transform: translateY(-50%) scale(1.06);
        }

        @media (max-width: 840px) {
            .ukm-modal-box {
                grid-template-columns: 1fr;
                max-height: 92vh;
                overflow-y: auto;
            }
            .ukm-modal-left {
                aspect-ratio: 4 / 3;
            }
            .ukm-modal-right {
                max-height: none;
                overflow: visible;
                border-left: none;
                border-top: 1px solid #f1f5f9;
            }
        }
    </style>

    <div class="max-w-7xl mx-auto py-8 px-6">

        {{-- Header Halaman --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 md:p-8 mb-8 shadow-sm text-center">
            <h2 class="text-2xl font-bold" style="color: #34538c;">
                Unit Kegiatan Mahasiswa (UKM)
            </h2>
            <p class="text-sm text-slate-500 mt-1.5 max-w-2xl mx-auto">
                Eksplorasi berbagai UKM yang tersedia di kampus. Klik pada gambar UKM untuk melihat informasi, kecocokan bakat, dan deskripsi lengkapnya.
            </p>

            {{-- Tombol Filter Putra / Putri --}}
            <div class="flex justify-center gap-4 mt-6">
                <button
                    id="btn-putri"
                    type="button"
                    onclick="showUKM('putri')"
                    class="px-8 py-2.5 rounded-full text-sm transition-all duration-300 border shadow-sm btn-aktif cursor-pointer">
                    Putri
                </button>

                <button
                    id="btn-putra"
                    type="button"
                    onclick="showUKM('putra')"
                    class="px-8 py-2.5 rounded-full text-sm transition-all duration-300 border shadow-sm btn-pasif cursor-pointer">
                    Putra
                </button>
            </div>
        </div>

        {{-- ================= GRID UKM PUTRI ================= --}}
        <div id="ukm-putri" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 transition-opacity duration-300">
            @forelse($ukmPutri as $ukm)
                @php
                    $gambar_db = $ukm->gambar ?? '';
                    $kumpulan_foto = explode(',', $gambar_db);
                    $foto_cover = trim($kumpulan_foto[0]);
                @endphp

                <div
                    onclick="bukaModalDariKartu(this)"
                    data-nama="{{ $ukm->nama_ukm }}"
                    data-kategori="{{ $ukm->kategori }}"
                    data-deskripsi="{{ $ukm->deskripsi ?? 'Deskripsi detail tentang UKM ' . $ukm->nama_ukm . ' belum tersedia saat ini.' }}"
                    data-gambar="{{ $gambar_db }}"
                    data-bakat="{{ json_encode($ukm->bakat_relevan ?? []) }}"
                    class="ukm-grid-card bg-white rounded-2xl shadow-sm overflow-hidden cursor-pointer flex flex-col">

                    {{-- Wadah Gambar 4:3 --}}
                    <div class="w-full bg-slate-100 overflow-hidden relative" style="aspect-ratio: 4 / 3;">
                        <img
                            src="{{ $foto_cover ? asset($foto_cover) : '' }}"
                            loading="{{ $loop->index < 6 ? 'eager' : 'lazy' }}"
                            decoding="async"
                            onerror="this.src='https://placehold.co/800x600/e2e8f0/475569?text={{ urlencode($ukm->nama_ukm) }}'"
                            class="ukm-card-img"
                            style="width: 100%; height: 100%; object-fit: cover; object-position: center; display: block;"
                            alt="{{ $ukm->nama_ukm }}">
                    </div>

                    {{-- Bar Judul Minimalis --}}
                    <div class="px-5 py-3.5 border-t border-gray-100 flex items-center justify-between bg-white">
                        <h3 class="font-bold text-base text-slate-800 truncate">{{ $ukm->nama_ukm }}</h3>
                        <span class="ukm-detail-link text-xs font-semibold shrink-0 ml-2">
                            Detail <i class="fas fa-arrow-up-right-from-square text-[10px] ml-1"></i>
                        </span>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 text-gray-500 bg-white rounded-2xl border border-dashed border-gray-300">
                    Belum ada data UKM Putri yang tersedia.
                </div>
            @endforelse
        </div>

        {{-- ================= GRID UKM PUTRA (Deferred Load sampai tab diklik) ================= --}}
        <div id="ukm-putra" class="hidden grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 transition-opacity duration-300">
            @forelse($ukmPutra as $ukm)
                @php
                    $gambar_db = $ukm->gambar ?? '';
                    $kumpulan_foto = explode(',', $gambar_db);
                    $foto_cover = trim($kumpulan_foto[0]);
                @endphp

                <div
                    onclick="bukaModalDariKartu(this)"
                    data-nama="{{ $ukm->nama_ukm }}"
                    data-kategori="{{ $ukm->kategori }}"
                    data-deskripsi="{{ $ukm->deskripsi ?? 'Deskripsi detail tentang UKM ' . $ukm->nama_ukm . ' belum tersedia saat ini.' }}"
                    data-gambar="{{ $gambar_db }}"
                    data-bakat="{{ json_encode($ukm->bakat_relevan ?? []) }}"
                    class="ukm-grid-card bg-white rounded-2xl shadow-sm overflow-hidden cursor-pointer flex flex-col">

                    {{-- Wadah Gambar 4:3 --}}
                    <div class="w-full bg-slate-100 overflow-hidden relative" style="aspect-ratio: 4 / 3;">
                        <img
                            data-src="{{ $foto_cover ? asset($foto_cover) : '' }}"
                            loading="lazy"
                            decoding="async"
                            onerror="this.src='https://placehold.co/800x600/e2e8f0/475569?text={{ urlencode($ukm->nama_ukm) }}'"
                            class="ukm-card-img deferred-putra-img"
                            style="width: 100%; height: 100%; object-fit: cover; object-position: center; display: block;"
                            alt="{{ $ukm->nama_ukm }}">
                    </div>

                    {{-- Bar Judul Minimalis --}}
                    <div class="px-5 py-3.5 border-t border-gray-100 flex items-center justify-between bg-white">
                        <h3 class="font-bold text-base text-slate-800 truncate">{{ $ukm->nama_ukm }}</h3>
                        <span class="ukm-detail-link text-xs font-semibold shrink-0 ml-2">
                            Detail <i class="fas fa-arrow-up-right-from-square text-[10px] ml-1"></i>
                        </span>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 text-gray-500 bg-white rounded-2xl border border-dashed border-gray-300">
                    Belum ada data UKM Putra yang tersedia.
                </div>
            @endforelse
        </div>

    </div>

    {{-- ================= POP-UP MODAL LANDSCAPE ================= --}}
    <div id="ukm-modal"
        onclick="if(event.target === this) tutupModalUKM()"
        class="ukm-modal-backdrop">

        <div id="ukm-modal-content" class="ukm-modal-box">

            {{-- KOLOM KIRI: SLIDER FOTO FULL-BLEED 4:3 --}}
            <div class="ukm-modal-left">
                <div id="modal-slider-container" class="hide-scrollbar" style="width: 100%; height: 100%; display: flex; overflow-x: auto; scroll-snap-type: x mandatory; scroll-behavior: smooth;">
                    {{-- Slide gambar dirender otomatis lewat JS --}}
                </div>

                {{-- Indikator Dots Mengambang di Bawah Foto --}}
                <div id="modal-photo-dots" style="position: absolute; bottom: 14px; left: 50%; transform: translateX(-50%); display: flex; align-items: center; justify-content: center; gap: 6px; z-index: 15; background: rgba(15, 23, 42, 0.45); padding: 6px 12px; border-radius: 9999px; backdrop-filter: blur(4px);"></div>
            </div>

            {{-- KOLOM KANAN: PENJELASAN UKM --}}
            <div class="ukm-modal-right">
                <div style="padding: 22px 26px 16px 26px; border-bottom: 1px solid #f1f5f9; display: flex; align-items: flex-start; justify-content: space-between; gap: 12px;">
                    <div>
                        <span id="modal-ukm-kategori" style="display: inline-block; background-color: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; padding: 3px 12px; border-radius: 9999px; font-size: 11px; font-weight: 700; letter-spacing: 0.04em; margin-bottom: 8px;">
                            PUTRI &amp; PUTRA
                        </span>
                        <h2 id="modal-ukm-title" style="font-size: 1.55rem; font-weight: 800; color: #1e3a8a; line-height: 1.25; margin: 0;">
                            Nama UKM
                        </h2>
                    </div>

                    <button type="button" onclick="tutupModalUKM()" aria-label="Tutup Modal"
                        style="width: 34px; height: 34px; border-radius: 9999px; background-color: #f1f5f9; border: none; color: #64748b; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; flex-shrink: 0; transition: all 0.2s ease;"
                        onmouseover="this.style.backgroundColor='#fee2e2'; this.style.color='#dc2626';"
                        onmouseout="this.style.backgroundColor='#f1f5f9'; this.style.color='#64748b';">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                </div>

                <div class="skor-scrollbar" style="padding: 20px 26px; overflow-y: auto; flex: 1;">
                    <div id="modal-ukm-bakat-wrapper" style="margin-bottom: 18px; padding-bottom: 16px; border-bottom: 1px solid #f1f5f9;">
                        <h4 style="font-size: 13px; font-weight: 700; color: #34538c; margin: 0 0 10px 0; display: flex; align-items: center;">
                            <i class="fas fa-award" style="color: #2563eb; margin-right: 8px;"></i>
                            Cocok untuk Bakat &amp; Kompetensi
                        </h4>
                        <div id="modal-ukm-bakat-list" style="display: flex; flex-wrap: wrap; gap: 8px;"></div>
                    </div>

                    <div>
                        <h4 style="font-size: 14px; font-weight: 700; color: #34538c; margin: 0 0 8px 0; display: flex; align-items: center;">
                            <i class="fas fa-info-circle" style="color: #2563eb; margin-right: 8px;"></i>
                            Tentang UKM
                        </h4>
                        <p id="modal-ukm-desc" style="font-size: 14px; color: #475569; line-height: 1.75; text-align: justify; white-space: pre-line; margin: 0;">
                            Deskripsi UKM akan muncul di sini...
                        </p>
                    </div>
                </div>

                <div style="padding: 14px 26px; border-top: 1px solid #f1f5f9; background-color: #f8fafc; text-align: right;">
                    <button type="button" onclick="tutupModalUKM()"
                        style="padding: 9px 28px; background-color: #2563eb; color: #ffffff; border: none; border-radius: 9999px; font-size: 13.5px; font-weight: 700; cursor: pointer; box-shadow: 0 4px 10px rgba(37, 99, 235, 0.25); transition: background-color 0.2s ease;"
                        onmouseover="this.style.backgroundColor='#1d4ed8';"
                        onmouseout="this.style.backgroundColor='#2563eb';">
                        Tutup
                    </button>
                </div>
            </div>

        </div>
    </div>

    <script>
        let putraImagesLoaded = false;

        function showUKM(gender) {
            const divPutri = document.getElementById('ukm-putri');
            const divPutra = document.getElementById('ukm-putra');
            const btnPutri = document.getElementById('btn-putri');
            const btnPutra = document.getElementById('btn-putra');

            if (!divPutri || !divPutra || !btnPutri || !btnPutra) return;

            divPutri.classList.add('hidden');
            divPutri.classList.remove('grid');
            divPutra.classList.add('hidden');
            divPutra.classList.remove('grid');

            const baseClass = "px-8 py-2.5 rounded-full text-sm transition-all duration-300 border shadow-sm cursor-pointer ";

            if (gender === 'putri') {
                divPutri.classList.remove('hidden');
                divPutri.classList.add('grid');
                btnPutri.className = baseClass + "btn-aktif shadow-md";
                btnPutra.className = baseClass + "btn-pasif";
            } else {
                // Muat gambar UKM Putra hanya saat tombol Putra diklik pertama kali
                if (!putraImagesLoaded) {
                    document.querySelectorAll('.deferred-putra-img').forEach(img => {
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                        }
                    });
                    putraImagesLoaded = true;
                }

                divPutra.classList.remove('hidden');
                divPutra.classList.add('grid');
                btnPutra.className = baseClass + "btn-aktif shadow-md";
                btnPutri.className = baseClass + "btn-pasif";
            }
        }

        const hoverPalettes = [
            { border: '#60a5fa', glow: 'rgba(37, 99, 235, 0.22)',  text: '#2563eb' },
            { border: '#34d399', glow: 'rgba(5, 150, 105, 0.22)',  text: '#059669' },
            { border: '#fbbf24', glow: 'rgba(217, 119, 6, 0.22)',  text: '#d97706' },
            { border: '#2dd4bf', glow: 'rgba(13, 148, 136, 0.22)', text: '#0d9488' },
            { border: '#a78bfa', glow: 'rgba(124, 58, 237, 0.22)', text: '#7c3aed' },
            { border: '#fb7185', glow: 'rgba(225, 29, 72, 0.20)',  text: '#e11d48' }
        ];

        function initRandomCardHover() {
            const cards = document.querySelectorAll('.ukm-grid-card');
            let lastIndex = -1;

            cards.forEach(card => {
                const detailLink = card.querySelector('.ukm-detail-link');

                card.addEventListener('mouseenter', () => {
                    let randomIndex;
                    do {
                        randomIndex = Math.floor(Math.random() * hoverPalettes.length);
                    } while (randomIndex === lastIndex && hoverPalettes.length > 1);
                    lastIndex = randomIndex;

                    const theme = hoverPalettes[randomIndex];
                    card.style.borderColor = theme.border;
                    card.style.boxShadow = `0 14px 28px -8px ${theme.glow}`;
                    if (detailLink) {
                        detailLink.style.color = theme.text;
                    }
                });

                card.addEventListener('mouseleave', () => {
                    card.style.borderColor = '#e2e8f0';
                    card.style.boxShadow = '';
                    if (detailLink) {
                        detailLink.style.color = '#2563eb';
                    }
                });
            });
        }

        let autoSlideInterval;
        let modalTotalSlides = 0;
        let modalCurrentSlide = 0;

        function updateModalPhotoDots(activeIdx) {
            modalCurrentSlide = activeIdx;
            const dots = document.querySelectorAll('#modal-photo-dots span');
            dots.forEach((dot, idx) => {
                if (idx === activeIdx) {
                    dot.style.width = '20px';
                    dot.style.backgroundColor = '#ffffff';
                } else {
                    dot.style.width = '7px';
                    dot.style.backgroundColor = 'rgba(255, 255, 255, 0.45)';
                }
            });
        }

        function keFotoModal(index) {
            const sliderContainer = document.getElementById('modal-slider-container');
            if (!sliderContainer || modalTotalSlides <= 1) return;

            const nextIdx = (index + modalTotalSlides) % modalTotalSlides;
            sliderContainer.scrollTo({
                left: nextIdx * sliderContainer.clientWidth,
                behavior: 'smooth'
            });
            updateModalPhotoDots(nextIdx);
        }

        function geserFotoModal(direction) {
            keFotoModal(modalCurrentSlide + direction);
        }

        function bukaModalDariKartu(el) {
            const nama = el.dataset.nama || '';
            const kategori = el.dataset.kategori || '';
            const deskripsi = el.dataset.deskripsi || '';
            const kumpulanGambar = el.dataset.gambar || '';

            document.getElementById('modal-ukm-title').innerText = nama;
            document.getElementById('modal-ukm-kategori').innerText = kategori;
            document.getElementById('modal-ukm-desc').innerText = deskripsi;

            const bakatWrapper = document.getElementById('modal-ukm-bakat-wrapper');
            const bakatListEl = document.getElementById('modal-ukm-bakat-list');
            let bakatArray = [];

            try {
                bakatArray = JSON.parse(el.dataset.bakat || '[]');
            } catch (e) {
                bakatArray = [];
            }

            if (bakatWrapper && bakatListEl) {
                bakatListEl.innerHTML = '';
                if (bakatArray.length > 0) {
                    bakatWrapper.style.display = 'block';
                    bakatArray.forEach((namaBakat, idx) => {
                        const badge = document.createElement('span');
                        badge.innerText = namaBakat;
                        if (idx === 0) {
                            badge.style.cssText = 'background-color: #dbeafe; color: #1d4ed8; border: 1px solid #bfdbfe; padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: 700;';
                        } else {
                            badge.style.cssText = 'background-color: #f1f5f9; color: #334155; border: 1px solid #e2e8f0; padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: 600;';
                        }
                        bakatListEl.appendChild(badge);
                    });
                } else {
                    bakatWrapper.style.display = 'none';
                }
            }

            const sliderContainer = document.getElementById('modal-slider-container');
            const dotsContainer = document.getElementById('modal-photo-dots');

            const validFotos = kumpulanGambar.split(',').map(f => f.trim()).filter(f => f !== '');
            modalTotalSlides = validFotos.length;
            modalCurrentSlide = 0;

            if (sliderContainer) {
                sliderContainer.innerHTML = '';
                const baseUrl = "{{ asset('') }}";

                if (validFotos.length === 0) {
                    sliderContainer.innerHTML = `
                        <div style="min-width: 100%; width: 100%; height: 100%; flex-shrink: 0;">
                            <img src="https://placehold.co/800x600/e2e8f0/475569?text=${encodeURIComponent(nama)}" style="width: 100%; height: 100%; object-fit: cover; object-position: center; display: block;" alt="${nama}">
                        </div>
                    `;
                } else {
                    validFotos.forEach(pathFoto => {
                        const slideDiv = document.createElement('div');
                        slideDiv.className = "slide-item";
                        slideDiv.style.cssText = "min-width: 100%; width: 100%; height: 100%; flex-shrink: 0; scroll-snap-align: center;";
                        slideDiv.innerHTML = `
                            <img src="${baseUrl}${pathFoto}"
                                decoding="async"
                                onerror="this.src='https://placehold.co/800x600/e2e8f0/475569?text=UKM+Image'"
                                style="width: 100%; height: 100%; object-fit: cover; object-position: center; display: block;"
                                alt="Foto ${nama}">
                        `;
                        sliderContainer.appendChild(slideDiv);
                    });
                }

                sliderContainer.scrollLeft = 0;
            }

            // Atur Dots Foto (Bisa Diklik)
            if (dotsContainer) {
                dotsContainer.innerHTML = '';
                if (validFotos.length > 1) {
                    dotsContainer.style.display = 'flex';
                    validFotos.forEach((_, idx) => {
                        const dot = document.createElement('span');
                        dot.style.cssText = 'height: 7px; border-radius: 9999px; transition: all 0.25s ease; cursor: pointer;';
                        dot.addEventListener('click', () => {
                            keFotoModal(idx);
                            clearInterval(autoSlideInterval);
                            autoSlideInterval = setInterval(() => geserFotoModal(1), 3200);
                        });
                        dotsContainer.appendChild(dot);
                    });
                    updateModalPhotoDots(0);
                } else {
                    dotsContainer.style.display = 'none';
                }
            }

            const modal = document.getElementById('ukm-modal');
            const modalContent = document.getElementById('ukm-modal-content');

            if (modal && modalContent) {
                modal.style.display = "flex";
                setTimeout(() => {
                    modal.style.opacity = "1";
                    modalContent.style.transform = "scale(1)";
                }, 10);
            }

            clearInterval(autoSlideInterval);

            if (validFotos.length > 1) {
                autoSlideInterval = setInterval(() => {
                    geserFotoModal(1);
                }, 3200);
            }
        }

        function tutupModalUKM() {
            const modal = document.getElementById('ukm-modal');
            const modalContent = document.getElementById('ukm-modal-content');

            clearInterval(autoSlideInterval);

            if (modal && modalContent) {
                modal.style.opacity = "0";
                modalContent.style.transform = "scale(0.95)";

                setTimeout(() => {
                    modal.style.display = "none";
                }, 250);
            }
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                tutupModalUKM();
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            showUKM('putri');
            initRandomCardHover();
        });
    </script>
</x-layouts.app>