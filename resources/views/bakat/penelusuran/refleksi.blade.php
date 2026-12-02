<x-layouts.app>
    <style>
        /* Transisi dasar kartu */
        .question-card {
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* STATUS AKTIF: Sedang dikerjakan (Palet Biru-Hijau + Colored Bottom Shadow) */
        .question-card.is-active {
            background-color: #ffffff;
            border-color: #bae6fd;
            transform: translateY(-2px);
            box-shadow: 0 18px 34px -10px rgba(37, 99, 235, 0.22),
                        0 8px 18px -6px rgba(5, 150, 105, 0.18);
        }
        .question-card.is-active .question-number {
            background-color: #34538c;
            color: #ffffff;
        }
        .question-card.is-active .question-text {
            color: #1e293b;
            font-weight: 600;
        }

        /* 1: Tidak Pernah (Biru Tegas) */
        .question-card.is-active .radio-label[data-scale="1"] {
            border-color: #93c5fd;
            background-color: #eff6ff;
        }
        .question-card.is-active .radio-label[data-scale="1"] .radio-circle { border-color: #3b82f6; }
        .question-card.is-active .radio-label[data-scale="1"] .radio-text { color: #1d4ed8; }
        .question-card.is-active .radio-label[data-scale="1"]:hover,
        .question-card.is-active .radio-input:checked + .radio-label[data-scale="1"] {
            border-color: #2563eb;
            background-color: #dbeafe;
            box-shadow: 0 4px 12px -2px rgba(37, 99, 235, 0.24);
        }
        .question-card.is-active .radio-input:checked + .radio-label[data-scale="1"] .radio-circle { border-color: #2563eb; }
        .question-card.is-active .radio-input:checked + .radio-label[data-scale="1"] .radio-dot { display: block; background-color: #2563eb; }
        .question-card.is-active .radio-input:checked + .radio-label[data-scale="1"] .radio-text { color: #1e40af; font-weight: 600; }

        /* 2: Jarang (Biru Lembut) */
        .question-card.is-active .radio-label[data-scale="2"] {
            border-color: #bae6fd;
            background-color: #f0f9ff;
        }
        .question-card.is-active .radio-label[data-scale="2"] .radio-circle { border-color: #38bdf8; }
        .question-card.is-active .radio-label[data-scale="2"] .radio-text { color: #0369a1; }
        .question-card.is-active .radio-label[data-scale="2"]:hover,
        .question-card.is-active .radio-input:checked + .radio-label[data-scale="2"] {
            border-color: #0284c7;
            background-color: #e0f2fe;
            box-shadow: 0 4px 12px -2px rgba(2, 132, 199, 0.22);
        }
        .question-card.is-active .radio-input:checked + .radio-label[data-scale="2"] .radio-circle { border-color: #0284c7; }
        .question-card.is-active .radio-input:checked + .radio-label[data-scale="2"] .radio-dot { display: block; background-color: #0284c7; }
        .question-card.is-active .radio-input:checked + .radio-label[data-scale="2"] .radio-text { color: #075985; font-weight: 600; }

        /* 3: Kadang-kadang (Tengah - Abu-abu Netral) */
        .question-card.is-active .radio-label[data-scale="3"] {
            border-color: #cbd5e1;
            background-color: #f8fafc;
        }
        .question-card.is-active .radio-label[data-scale="3"] .radio-circle { border-color: #94a3b8; }
        .question-card.is-active .radio-label[data-scale="3"] .radio-text { color: #475569; }
        .question-card.is-active .radio-label[data-scale="3"]:hover,
        .question-card.is-active .radio-input:checked + .radio-label[data-scale="3"] {
            border-color: #64748b;
            background-color: #f1f5f9;
            box-shadow: 0 4px 12px -2px rgba(100, 116, 139, 0.22);
        }
        .question-card.is-active .radio-input:checked + .radio-label[data-scale="3"] .radio-circle { border-color: #475569; }
        .question-card.is-active .radio-input:checked + .radio-label[data-scale="3"] .radio-dot { display: block; background-color: #475569; }
        .question-card.is-active .radio-input:checked + .radio-label[data-scale="3"] .radio-text { color: #334155; font-weight: 600; }

        /* 4: Sering (Hijau Lembut) */
        .question-card.is-active .radio-label[data-scale="4"] {
            border-color: #bbf7d0;
            background-color: #f0fdf4;
        }
        .question-card.is-active .radio-label[data-scale="4"] .radio-circle { border-color: #4ade80; }
        .question-card.is-active .radio-label[data-scale="4"] .radio-text { color: #15803d; }
        .question-card.is-active .radio-label[data-scale="4"]:hover,
        .question-card.is-active .radio-input:checked + .radio-label[data-scale="4"] {
            border-color: #16a34a;
            background-color: #dcfce7;
            box-shadow: 0 4px 12px -2px rgba(22, 163, 74, 0.22);
        }
        .question-card.is-active .radio-input:checked + .radio-label[data-scale="4"] .radio-circle { border-color: #16a34a; }
        .question-card.is-active .radio-input:checked + .radio-label[data-scale="4"] .radio-dot { display: block; background-color: #16a34a; }
        .question-card.is-active .radio-input:checked + .radio-label[data-scale="4"] .radio-text { color: #166534; font-weight: 600; }

        /* 5: Selalu (Hijau Pekat) */
        .question-card.is-active .radio-label[data-scale="5"] {
            border-color: #6ee7b7;
            background-color: #ecfdf5;
        }
        .question-card.is-active .radio-label[data-scale="5"] .radio-circle { border-color: #10b981; }
        .question-card.is-active .radio-label[data-scale="5"] .radio-text { color: #047857; }
        .question-card.is-active .radio-label[data-scale="5"]:hover,
        .question-card.is-active .radio-input:checked + .radio-label[data-scale="5"] {
            border-color: #059669;
            background-color: #d1fae5;
            box-shadow: 0 4px 12px -2px rgba(5, 150, 105, 0.26);
        }
        .question-card.is-active .radio-input:checked + .radio-label[data-scale="5"] .radio-circle { border-color: #059669; }
        .question-card.is-active .radio-input:checked + .radio-label[data-scale="5"] .radio-dot { display: block; background-color: #059669; }
        .question-card.is-active .radio-input:checked + .radio-label[data-scale="5"] .radio-text { color: #065f46; font-weight: 600; }

        /* STATUS INAKTIF: Sudah dilewati atau belum dikerjakan (Abu-abu lembut) */
        .question-card.is-inactive {
            background-color: #f8fafc;
            border-color: #e2e8f0;
            box-shadow: none;
        }
        .question-card.is-inactive .question-number {
            background-color: #e2e8f0;
            color: #64748b;
        }
        .question-card.is-inactive .question-text {
            color: #94a3b8;
            font-weight: 500;
        }
        .question-card.is-inactive .radio-label {
            border-color: #e2e8f0;
            background-color: #ffffff;
        }
        .question-card.is-inactive .radio-circle {
            border-color: #cbd5e1;
        }
        .question-card.is-inactive .radio-text {
            color: #94a3b8;
        }
        .question-card.is-inactive .radio-input:checked + .radio-label {
            border-color: #94a3b8;
            background-color: #f1f5f9;
        }
        .question-card.is-inactive .radio-input:checked + .radio-label .radio-circle {
            border-color: #64748b;
        }
        .question-card.is-inactive .radio-input:checked + .radio-label .radio-dot {
            display: block;
            background-color: #64748b;
        }
        .question-card.is-inactive .radio-input:checked + .radio-label .radio-text {
            color: #475569;
            font-weight: 600;
        }
    </style>

    <div class="max-w-7xl mx-auto py-8 px-6 font-sans">
        
        {{-- Card Header & Petunjuk --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 md:p-8 mb-8 shadow-sm relative overflow-hidden">
            <div class="relative z-10">
                <div class="flex items-center space-x-3 mb-2">
                    <h2 class="text-xl font-bold" style="color: #34538c">Kuesioner Refleksi Pribadi</h2>
                </div>
                <p class="text-slate-600 leading-relaxed text-sm">
                    Petunjuk: Jawablah dengan jujur sesuai kondisi hati dan diri Anda saat ini. Tahap ini bertujuan memetakan kesadaran, niat ikhlas, dan orientasi spiritual Anda terhadap bakat yang dikaruniakan oleh Allah SWT.
                </p>
            </div>
        </div>

        {{-- Kontainer Pertanyaan --}}
        <div id="refleksi-container" class="space-y-6 mb-8"></div>

        {{-- Indikator Titik (Dots) - Otomatis sembunyi jika hanya 1 halaman --}}
        <div id="refleksi-dots" class="flex justify-center items-center space-x-2 mb-8"></div>
        
        {{-- Tombol Navigasi --}}
        <div class="flex justify-between items-center border-t border-gray-200 pt-8">
            <button id="btn-prev-ref" type="button" onclick="prevRefleksiPage()" class="hidden bg-white border border-gray-300 hover:bg-gray-50 text-slate-700 px-6 py-3 rounded-xl text-sm font-bold transition-all shadow-sm">
                <i class="fas fa-arrow-left mr-2"></i> Sebelumnya
            </button>
            
            <div class="grow"></div>

            <button id="btn-next-ref" type="button" onclick="nextRefleksiPage()" class="bg-blue-700 hover:bg-blue-800 text-white px-8 py-3 rounded-xl text-sm font-bold transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                Selanjutnya <i class="fas fa-arrow-right ml-2"></i>
            </button>

            <button id="btn-submit-ref" type="button" onclick="submitRefleksi()" class="hidden bg-blue-700 hover:bg-blue-800 text-white px-8 py-3 rounded-xl text-sm font-bold transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                Kirim Refleksi <i class="fas fa-paper-plane ml-2"></i>
            </button>
        </div>

    </div>
    
    <script>
        // --- Pertanyaan Refleksi Pribadi ---
        const pertanyaanRefleksi = [
            "Saya menyadari bidang yang paling saya kuasai (kesadaran potensi).",
            "Saya senang melakukan aktivitas di mana saya unggul (kenikmatan kompetensi).",
            "Saya terus mengasah kemampuan alami yang saya miliki (pengembangan diri).",
            "Saya mengenali bakat sebagai anugerah Allah yang harus disyukuri (syukur).",
            "Saya berusaha menjadikan bakat saya sebagai amal saleh (niat ikhlas).",
            "Saya mampu menyesuaikan bakat dengan kebutuhan umat (orientasi sosial).",
            "Saya tidak mudah putus asa saat bakat saya belum diakui (keteguhan).",
            "Saya sering merenung tentang tujuan bakat saya dalam hidup (refleksi spiritual).",
            "Saya mencari bimbingan agar bakat saya berkembang benar (tawadhu dan belajar).",
            "Saya berdoa agar Allah menuntun saya menggunakan bakat dengan benar (petunjuk Ilahi)."
        ];
    
        const questionsPerPage = 10;
        let currentPage = 1;
        let answers = {}; 
    
        const skalaTeks = [
            { nilai: 1, teks: "Tidak Pernah" },
            { nilai: 2, teks: "Jarang" },
            { nilai: 3, teks: "Kadang-kadang" },
            { nilai: 4, teks: "Sering" },
            { nilai: 5, teks: "Selalu" }
        ];

        function setActiveCard(targetCard) {
            const cards = Array.from(document.querySelectorAll('.question-card'));
            cards.forEach(card => {
                if (card === targetCard) {
                    card.classList.remove('is-inactive');
                    card.classList.add('is-active');
                } else {
                    card.classList.remove('is-active');
                    card.classList.add('is-inactive');
                }
            });
        }
    
        function renderQuestions() {
            const container = document.getElementById('refleksi-container');
            container.innerHTML = ''; 

            const startIndex = (currentPage - 1) * questionsPerPage;
            const endIndex = Math.min(startIndex + questionsPerPage, pertanyaanRefleksi.length);

            for (let i = startIndex; i < endIndex; i++) {
                const questionNumber = i + 1;
                const questionText = pertanyaanRefleksi[i];
                
                const optionsHTML = skalaTeks.map(opsi => {
                    const isChecked = answers[i] === opsi.nilai ? 'checked' : '';
                    const uniqueId = `ref_${i}_${opsi.nilai}`;
                    return `
                        <div class="w-full">
                            <input
                                type="radio"
                                id="${uniqueId}"
                                name="q${i}"
                                value="${opsi.nilai}"
                                class="radio-input sr-only"
                                onclick="saveAnswer(${i}, ${opsi.nilai})"
                                ${isChecked}>

                            <label
                                for="${uniqueId}"
                                data-scale="${opsi.nilai}"
                                class="radio-label relative flex items-center px-4 gap-3 w-full h-14 rounded-full border cursor-pointer transition-all duration-200">
                                
                                <div class="radio-circle w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0 transition-colors duration-200">
                                    <div class="radio-dot hidden w-2.5 h-2.5 rounded-full"></div>
                                </div>

                                <span class="radio-text text-sm md:text-xs lg:text-sm leading-tight transition-colors duration-200">
                                    ${opsi.nilai}. ${opsi.teks}
                                </span>
                            </label>
                        </div>
                    `;
                }).join('');

                const questionCard = `
                    <div class="question-card is-inactive rounded-2xl border p-6 cursor-pointer" data-qindex="${i}">
                        <div class="flex items-start gap-3 mb-4">
                            <span class="question-number inline-flex items-center justify-center min-w-8 h-8 px-2 whitespace-nowrap rounded-lg text-xs font-bold shrink-0 mt-0.5 transition-colors duration-300">
                                ${questionNumber}
                            </span>
                            <p class="question-text text-base leading-relaxed transition-colors duration-300">
                                ${questionText}
                            </p>
                        </div>
                        
                        <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mt-4">
                            ${optionsHTML}
                        </div>
                    </div>
                `;
                
                container.innerHTML += questionCard;
            }

            // Pasang event klik pada tiap kartu untuk mengaktifkan fokus & colored shadow
            const renderedCards = Array.from(document.querySelectorAll('.question-card'));
            renderedCards.forEach(card => {
                card.addEventListener('click', () => {
                    setActiveCard(card);
                });
            });

            // Aktifkan soal pertama yang belum dijawab pada halaman ini
            const firstUnanswered = renderedCards.find(card => !card.querySelector('input[type="radio"]:checked'));
            if (firstUnanswered) {
                setActiveCard(firstUnanswered);
            } else if (renderedCards.length > 0) {
                setActiveCard(renderedCards[0]);
            }

            updateUI();
        }
        
        function saveAnswer(questionIndex, value) {
            answers[questionIndex] = value;

            const cards = Array.from(document.querySelectorAll('.question-card'));
            const currentCard = document.querySelector(`.question-card[data-qindex="${questionIndex}"]`);
            if (currentCard) {
                setActiveCard(currentCard);
            }

            const currentPos = cards.indexOf(currentCard);
            const nextUnanswered = cards.slice(currentPos + 1).find(c => !c.querySelector('input[type="radio"]:checked'))
                || cards[currentPos + 1];

            if (nextUnanswered) {
                setTimeout(() => {
                    setActiveCard(nextUnanswered);
                    nextUnanswered.scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'center' 
                    });
                }, 280);
            }
        }
    
        function nextRefleksiPage() {
            if (currentPage * questionsPerPage < pertanyaanRefleksi.length) {
                currentPage++;
                window.scrollTo({ top: 0, behavior: 'smooth' });
                renderQuestions();
            }
        }
    
        function prevRefleksiPage() {
            if (currentPage > 1) {
                currentPage--;
                window.scrollTo({ top: 0, behavior: 'smooth' });
                renderQuestions();
            }
        }

        function updateUI() {
            const totalPages = Math.ceil(pertanyaanRefleksi.length / questionsPerPage);
            
            // Atur titik-titik indikator (dots)
            const dotsContainer = document.getElementById('refleksi-dots');
            if (dotsContainer) {
                dotsContainer.innerHTML = '';
                if (totalPages > 1) {
                    dotsContainer.classList.remove('hidden');
                    for (let i = 1; i <= totalPages; i++) {
                        const bgClass = (i === currentPage) ? 'bg-[#34538c] w-6' : 'bg-blue-200 w-3';
                        dotsContainer.innerHTML += `<div class="h-3 rounded-full transition-all duration-300 ${bgClass}"></div>`;
                    }
                } else {
                    dotsContainer.classList.add('hidden');
                }
            }
    
            // Ambil elemen tombol
            const btnPrev = document.getElementById('btn-prev-ref');
            const btnNext = document.getElementById('btn-next-ref');
            const btnSubmit = document.getElementById('btn-submit-ref');

            // Atur tombol Sebelumnya
            if (currentPage === 1) {
                btnPrev.classList.add('hidden');
            } else {
                btnPrev.classList.remove('hidden');
            }
            
            // Atur tombol Selanjutnya vs Kirim
            if (currentPage === totalPages) {
                btnNext.classList.add('hidden');
                btnSubmit.classList.remove('hidden');
            } else {
                btnNext.classList.remove('hidden');
                btnSubmit.classList.add('hidden');
            }
        }
    
        function submitRefleksi() {
            const totalAnswers = Object.keys(answers).length;
            if (totalAnswers < pertanyaanRefleksi.length) {
                alert('Eits, tunggu dulu! Mohon jawab seluruh pertanyaan sebelum mengirim refleksi Anda.');
                return; 
            }
    
            const btn = document.getElementById('btn-submit-ref');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Mengirim...';
            
            let totalScore = 0;
            for (let key in answers) {
                totalScore += parseInt(answers[key]);
            }

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = "{{ url('/talent/hitung-refleksi') }}";

            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);

            const scoreInput = document.createElement('input');
            scoreInput.type = 'hidden';
            scoreInput.name = 'total_skor';
            scoreInput.value = totalScore;
            form.appendChild(scoreInput);

            document.body.appendChild(form);
            form.submit(); 
        }
        
        document.addEventListener('DOMContentLoaded', () => {
            renderQuestions();
        });
    </script>
</x-layouts.app>