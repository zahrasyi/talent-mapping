<x-layouts.app>
    <style>
        /* --- Animasi & Warna Dinamis Lingkaran Skor --- */
        .score-stage {
            position: relative;
            width: 152px;
            height: 152px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            --score-color: #2563eb;
            --score-text: #1e40af;
            --score-glow: rgba(37, 99, 235, 0.42);
        }

        /* Gelombang lingkaran yang muncul, membesar, lalu menghilang */
        .score-pulse-ring {
            position: absolute;
            inset: 0;
            border-radius: 9999px;
            border: 3px solid var(--score-color);
            background-color: var(--score-glow);
            opacity: 0;
            pointer-events: none;
            animation: ringAppearFade 2.6s cubic-bezier(0.22, 1, 0.36, 1) infinite;
        }

        .score-pulse-ring.is-delayed {
            animation-delay: 1.3s;
        }

        @keyframes ringAppearFade {
            0% {
                transform: scale(0.92);
                opacity: 0.65;
            }
            75% {
                transform: scale(1.34);
                opacity: 0;
            }
            100% {
                transform: scale(1.34);
                opacity: 0;
            }
        }

        /* Lingkaran Utama Skor */
        .score-circle-main {
            position: relative;
            z-index: 2;
            width: 144px;
            height: 144px;
            border-radius: 9999px;
            background-color: #ffffff;
            border: 5px solid var(--score-color);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: border-color 0.4s ease;
            animation: circleBreathe 2.6s ease-in-out infinite;
        }

        @keyframes circleBreathe {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08), 0 0 0 0 var(--score-glow);
            }
            50% {
                transform: scale(1.03);
                box-shadow: 0 12px 26px rgba(15, 23, 42, 0.12), 0 0 18px 2px var(--score-glow);
            }
        }

        /* --- Container Utama Penutup Motivasional --- */
        .motivasi-wrapper {
            background-color: #eff6ff;
            border: 1.5px solid #bfdbfe;
            border-radius: 20px;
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

        /* Track Horizontal Scroll: 1 Slide = 1 Quote penuh */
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
        }

        /* Kartu Putih Kutipan */
        .motivasi-card {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 24px 28px;
            width: 100%;
            box-sizing: border-box;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.06);
            display: flex;
            align-items: flex-start;
            gap: 16px;
            border-left-width: 5px;
            border-left-style: solid;
        }

        @media (max-width: 640px) {
            .motivasi-wrapper {
                padding: 20px;
            }
            .motivasi-card {
                padding: 18px 20px;
                gap: 12px;
            }
        }

        /* Variasi Warna List/Garis Pekat di Kartu */
        .motivasi-card-blue   { border-left-color: #2563eb; }
        .motivasi-card-green  { border-left-color: #059669; }
        .motivasi-card-amber  { border-left-color: #d97706; }
        .motivasi-card-teal   { border-left-color: #0d9488; }
        .motivasi-card-indigo { border-left-color: #4f46e5; }

        .motivasi-quote {
            color: #1e293b;
            font-size: 15px;
            font-weight: 500;
            line-height: 1.65;
            margin: 0 0 14px 0;
        }

        .motivasi-badge {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 6px;
        }
        .motivasi-badge-blue   { background-color: #dbeafe; color: #1d4ed8; }
        .motivasi-badge-green  { background-color: #d1fae5; color: #047857; }
        .motivasi-badge-amber  { background-color: #fef3c7; color: #b45309; }
        .motivasi-badge-teal   { background-color: #ccfbf1; color: #0f766e; }
        .motivasi-badge-indigo { background-color: #e0e7ff; color: #4338ca; }

        /* Indikator Dots */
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

        /* Tombol Panah Navigasi */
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

    <div id="view-hasil-refleksi" class="max-w-7xl mx-auto py-8 px-6">
        
        {{-- Kartu Utama Hasil Refleksi --}}
        <div class="bg-white rounded-3xl border border-gray-100 p-6 md:p-8 w-full shadow-sm text-center relative overflow-hidden flex flex-col items-center mb-6">
            <h2 class="text-xl font-bold mb-1 relative z-10" style="color: #34538c;">
                Hasil Refleksi Pribadi
            </h2>
            <p class="text-slate-500 text-sm mb-6 relative z-10">
                Evaluasi kesadaran spiritual dan pemahaman potensi diri.
            </p>
            
            {{-- Lingkaran Skor Hidup dengan Gelombang Muncul & Menghilang --}}
            <div id="refleksi-score-stage" class="score-stage relative z-10">
                <span class="score-pulse-ring"></span>
                <span class="score-pulse-ring is-delayed"></span>
                <div class="score-circle-main">
                    <span id="refleksi-score-display" class="font-extrabold" style="font-size: 3rem; line-height: 1; color: #1e40af;">0</span>
                </div>
            </div>
            
            <div class="mb-3 relative z-10">
                <span id="refleksi-category-display" class="px-5 py-2 rounded-full font-bold text-xs tracking-wide shadow-sm">KATEGORI</span>
            </div>
            
            <p id="refleksi-meaning-display" class="text-slate-700 font-semibold text-base leading-relaxed relative z-10 mb-5 px-4"></p>

            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-5 text-left shadow-sm w-full max-w-3xl relative z-10">
                <h4 class="font-bold text-blue-800 text-sm mb-2 border-b border-blue-200 pb-2">
                    <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>Saran & Tindak Lanjut:
                </h4>
                <p id="refleksi-recommendation-display" class="text-sm text-slate-700 leading-relaxed text-justify"></p>
            </div>
        </div>

        {{-- Penutup Motivasional Islam (1 Slide = 1 Quote + Warna Kotak Luar Dinamis) --}}
        <div id="motivasi-box" class="motivasi-wrapper mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <i id="motivasi-header-icon" class="fas fa-star-and-crescent text-lg motivasi-header-icon" style="color: #1d4ed8; margin-right: 10px;"></i>
                    <h3 id="motivasi-header-title" class="text-base md:text-lg font-bold motivasi-header-title" style="color: #1e3a8a;">
                        Penutup Motivasional Islam
                    </h3>
                </div>
                <span id="motivasi-counter" class="text-xs font-bold px-3 py-1 rounded-full bg-white/80 text-slate-600 shadow-xs">
                    1 / 5
                </span>
            </div>

            <hr id="motivasi-divider" class="motivasi-divider">

            <div id="motivasi-track" class="motivasi-track">
                {{-- Slide 1: Biru --}}
                <div class="motivasi-slide" data-theme="blue">
                    <div class="motivasi-card motivasi-card-blue">
                        <i class="fas fa-book-open text-xl mt-1 shrink-0" style="color: #2563eb;"></i>
                        <div>
                            <p class="motivasi-quote">
                                "Sesungguhnya jika kamu bersyukur, pasti Kami akan menambah (nikmat) kepadamu."
                            </p>
                            <span class="motivasi-badge motivasi-badge-blue">
                                QS. Ibrahim: 7
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Slide 2: Hijau --}}
                <div class="motivasi-slide" data-theme="green">
                    <div class="motivasi-card motivasi-card-green">
                        <i class="fas fa-comment-dots text-xl mt-1 shrink-0" style="color: #059669;"></i>
                        <div>
                            <p class="motivasi-quote">
                                "Sesungguhnya setiap amal tergantung pada niatnya, dan setiap orang mendapatkan sesuai niatnya."
                            </p>
                            <span class="motivasi-badge motivasi-badge-green">
                                HR. Bukhari dan Muslim
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Slide 3: Kuning / Amber --}}
                <div class="motivasi-slide" data-theme="amber">
                    <div class="motivasi-card motivasi-card-amber">
                        <i class="fas fa-pen-nib text-xl mt-1 shrink-0" style="color: #d97706;"></i>
                        <div>
                            <p class="motivasi-quote">
                                "Hisablah (evaluasilah) diri kalian sebelum kalian dihisab, dan timbanglah amal kalian sebelum ditimbang."
                            </p>
                            <span class="motivasi-badge motivasi-badge-amber">
                                Umar bin Khattab RA
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Slide 4: Teal --}}
                <div class="motivasi-slide" data-theme="teal">
                    <div class="motivasi-card motivasi-card-teal">
                        <i class="fas fa-hand-holding-heart text-xl mt-1 shrink-0" style="color: #0d9488;"></i>
                        <div>
                            <p class="motivasi-quote">
                                "Sebaik-baik manusia adalah yang paling bermanfaat bagi manusia lainnya."
                            </p>
                            <span class="motivasi-badge motivasi-badge-teal">
                                HR. Ahmad dan Thabrani
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Slide 5: Indigo --}}
                <div class="motivasi-slide" data-theme="indigo">
                    <div class="motivasi-card motivasi-card-indigo">
                        <i class="fas fa-compass text-xl mt-1 shrink-0" style="color: #4f46e5;"></i>
                        <div>
                            <p class="motivasi-quote">
                                "Setiap orang dimudahkan menuju apa yang telah diciptakan untuknya."
                            </p>
                            <span class="motivasi-badge motivasi-badge-indigo">
                                HR. Bukhari dan Muslim
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer: Indikator Titik & Tombol Navigasi --}}
            <div class="flex justify-between items-center mt-5">
                <div id="motivasi-dots" class="flex items-center gap-2"></div>

                <div class="flex items-center gap-2">
                    <button type="button" onclick="manualSlideMotivasi(-1)" aria-label="Sebelumnya" class="motivasi-nav-btn">
                        <i class="fas fa-chevron-left text-xs"></i>
                    </button>
                    <button type="button" onclick="manualSlideMotivasi(1)" aria-label="Selanjutnya" class="motivasi-nav-btn">
                        <i class="fas fa-chevron-right text-xs"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Tombol Kembali --}}
        <div class="text-center pb-4">
            <a href="{{ route('talent.hasil') }}" 
               class="inline-flex items-center px-8 py-3 rounded-xl text-sm font-bold shadow-md transition-transform hover:-translate-y-0.5" 
               style="background-color: #2563eb; color: white;">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Hasil Penelusuran
            </a>
        </div>

    </div>

    <script>
        const interpretasi = [
            {
                min: 41, max: 50,
                cat: "Sangat Tinggi",
                badgeBg: "#dbeafe", badgeText: "#1e40af",
                ringColor: "#2563eb", ringGlow: "rgba(37, 99, 235, 0.42)",
                makna: "Kesadaran dan arah bakat sangat matang.",
                saran: "Luar biasa! Terus asah bakat Anda sebagai sarana dakwah dan wujud syukur. Anda sudah siap untuk menginspirasi dan menjadi mentor bagi teman sejawat."
            },
            {
                min: 31, max: 40,
                cat: "Tinggi",
                badgeBg: "#d1fae5", badgeText: "#065f46",
                ringColor: "#10b981", ringGlow: "rgba(16, 185, 129, 0.42)",
                makna: "Refleksi kuat, sudah mengenal potensi dan peran.",
                saran: "Pertahankan konsistensi Anda. Mulailah mencoba mengambil peran yang lebih aktif di organisasi atau proyek yang sesuai dengan bakat Anda."
            },
            {
                min: 21, max: 30,
                cat: "Sedang",
                badgeBg: "#fef3c7", badgeText: "#b45309",
                ringColor: "#f59e0b", ringGlow: "rgba(245, 158, 11, 0.42)",
                makna: "Kesadaran mulai tumbuh, perlu bimbingan lanjutan.",
                saran: "Anda sedang dalam perjalanan yang baik. Cobalah untuk lebih sering berefleksi dan meminta masukan dari mentor atau teman sejawat tentang potensi Anda."
            },
            {
                min: 0, max: 20,
                cat: "Rendah",
                badgeBg: "#fee2e2", badgeText: "#b91c1c",
                ringColor: "#ef4444", ringGlow: "rgba(239, 68, 68, 0.42)",
                makna: "Perlu pendampingan intensif.",
                saran: "Jangan berkecil hati. Mari kita jadwalkan sesi bimbingan lebih intensif untuk mengeksplorasi kembali apa yang sebenarnya menjadi minat dan bakat Anda."
            }
        ];

        const skorUser = parseInt("{{ $skor ?? 0 }}");

        function animateScoreNumber(targetScore) {
            const scoreEl = document.getElementById('refleksi-score-display');
            if (!scoreEl) return;

            if (targetScore <= 0) {
                scoreEl.innerText = 0;
                return;
            }

            const duration = 700;
            const startTime = performance.now();

            function step(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                scoreEl.innerText = Math.round(eased * targetScore);

                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    scoreEl.innerText = targetScore;
                }
            }

            requestAnimationFrame(step);
        }

        function tampilkanHasil(skor) {
            let hasil = interpretasi.find(item => skor >= item.min && skor <= item.max);
            
            if (!hasil) {
                hasil = skor > 40 ? interpretasi[0] : interpretasi[3];
            }

            // Terapkan warna lingkaran, gelombang animasi, & angka skor sesuai interpretasi
            const stageEl = document.getElementById('refleksi-score-stage');
            const scoreEl = document.getElementById('refleksi-score-display');
            if (stageEl) {
                stageEl.style.setProperty('--score-color', hasil.ringColor);
                stageEl.style.setProperty('--score-glow', hasil.ringGlow);
            }
            if (scoreEl) {
                scoreEl.style.color = hasil.badgeText;
            }

            // Terapkan badge kategori
            const catEl = document.getElementById('refleksi-category-display');
            if (catEl) {
                catEl.innerText = hasil.cat;
                catEl.style.backgroundColor = hasil.badgeBg;
                catEl.style.color = hasil.badgeText;
            }

            document.getElementById('refleksi-meaning-display').innerText = hasil.makna;
            document.getElementById('refleksi-recommendation-display').innerText = hasil.saran;

            animateScoreNumber(skor);
        }

        // --- Palet Warna Kotak Luar (Lebih pudar agar kontras dengan list kartu) ---
        const motivasiThemes = {
            blue: {
                bg: '#eff6ff',
                border: '#bfdbfe',
                divider: '#dbeafe',
                title: '#1e3a8a',
                accent: '#2563eb'
            },
            green: {
                bg: '#ecfdf5',
                border: '#a7f3d0',
                divider: '#d1fae5',
                title: '#065f46',
                accent: '#059669'
            },
            amber: {
                bg: '#fffbeb',
                border: '#fde68a',
                divider: '#fef3c7',
                title: '#92400e',
                accent: '#d97706'
            },
            teal: {
                bg: '#f0fdfa',
                border: '#99f6e4',
                divider: '#ccfbf1',
                title: '#115e59',
                accent: '#0d9488'
            },
            indigo: {
                bg: '#eef2ff',
                border: '#c7d2fe',
                divider: '#e0e7ff',
                title: '#3730a3',
                accent: '#4f46e5'
            }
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
            }, 4500);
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
            tampilkanHasil(skorUser);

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
</x-layouts.app>