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
            background-color: #345593;
            color: #ffffff;
        }
        .question-card.is-active .question-text {
            color: #1e293b;
            font-weight: 600;
        }

        /* 1: Belum Pernah (Biru Tegas) */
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

        /* 2: Pernah sekali (Biru Lembut) */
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

        /* 3: Cukup sering (Tengah - Abu-abu Netral) */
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

        /* 4: Sering dan aktif (Hijau Lembut) */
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

        /* 5: Sangat sering (Hijau Pekat) */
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
        .question-card.is-inactive .question-badge {
            opacity: 0.65;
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
   
    {{-- Container disamakan dengan halaman Penelusuran & Pengembangan (max-w-7xl mx-auto) --}}
    <div id="view-portofolio" class="max-w-7xl mx-auto py-8 px-6">
        @if($page == 1)
            
            <div class="bg-white rounded-3xl border border-gray-200 p-6 md:p-8 mb-6 shadow-sm">
                <h2 class="text-xl font-bold" style="color: #345593;"><i class="fas fa-folder-open mr-2"></i> Penilaian Portofolio Bakat</h2>
                <p class="text-sm text-slate-700 mt-1">Tahap ini dirancang untuk mendokumentasikan riwayat pengalaman nyata Anda. <b>Catatan Penting:</b> Pertanyaan yang membutuhkan bukti (evidence) akan memunculkan tombol upload jika Anda menjawab dengan skor (2-5).</p>
                <p class="text-sm text-slate-700 mt-3 font-semibold bg-yellow-50 p-4 rounded-2xl" style="border: 1px solid #fde047;">
                    <i class="fas fa-info-circle text-yellow-600 mr-2"></i>Petunjuk: Isi kolom sesuai pengalaman, bukti karya, dan tingkat penguasaan (skala 1–5). 
                </p>
            </div>
        @endif    
    
        <div id="mulai-kuesioner" class="text-center mb-6 pt-2">
            <h3 class="text-xl font-bold" style="color: #345593;"><span class="text-[#345593]">({{ $page }} dari 5)</span> Kuesioner Portofolio</h3>
        </div>
    
        {{-- Hapus max-w-5xl agar lebar form 100% sejajar dengan kotak header di atas --}}
        <form action="{{ route('talent.portofolio.save') }}" method="POST" enctype="multipart/form-data" class="w-full mb-8">
            @csrf
            <input type="hidden" name="page" value="{{ $page }}">
    
            <div class="space-y-6">
                @foreach($questions as $nomorSoal => $data)
                    @php
                        $isEvidence = $data['type'] == 'evidence';
                        $existingScore = isset($existingAnswers[$nomorSoal]) ? $existingAnswers[$nomorSoal]->skor : null;
                        $existingFile = isset($existingAnswers[$nomorSoal]) ? $existingAnswers[$nomorSoal]->file_path : null;
                    @endphp
    
                    <div class="question-card is-inactive rounded-3xl border p-6 md:p-8 cursor-pointer">
                        <div class="flex justify-between items-start gap-4 mb-5">
                            <div class="flex items-start gap-3">
                                <span class="question-number inline-flex items-center justify-center min-w-8 h-8 px-2 whitespace-nowrap rounded-lg text-xs font-bold shrink-0 mt-0.5 transition-colors duration-300">
                                    {{ $nomorSoal }}
                                </span>
                                <p class="question-text text-base leading-relaxed transition-colors duration-300">
                                    {{ $data['q'] }}
                                </p>
                            </div>
                            
                            @if($isEvidence)
                                <span class="question-badge bg-yellow-50 text-yellow-700 border border-yellow-200 text-xs font-bold px-4 py-1.5 rounded-full whitespace-nowrap shadow-sm transition-opacity duration-300">
                                    <i class="fas fa-paperclip mr-1"></i> Butuh Bukti
                                </span>
                            @else
                                <span class="question-badge bg-green-50 text-green-700 border border-green-200 text-xs font-bold px-4 py-1.5 rounded-full whitespace-nowrap shadow-sm transition-opacity duration-300">
                                    <i class="fas fa-user-check mr-1"></i> Perilaku
                                </span>
                            @endif
                        </div>
    
                        {{-- Grid 5 kolom sejajar rata kiri-kanan --}}
                        <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mt-5">
                            @php
                                $labels = ['Belum Pernah', 'Pernah sekali', 'Cukup sering', 'Sering dan aktif', 'Sangat sering'];
                            @endphp
                            
                            @foreach(range(1, 5) as $val)
                                @php
                                    $uniqueId = 'q' . $nomorSoal . '_' . $val;
                                @endphp
    
                                <div class="w-full">
                                    <input
                                        type="radio"
                                        id="{{ $uniqueId }}"
                                        name="answers[{{ $nomorSoal }}][skor]"
                                        value="{{ $val }}"
                                        data-type="{{ $data['type'] }}"
                                        required
                                        class="radio-input sr-only"
                                        {{ $existingScore == $val ? 'checked' : '' }}
                                        onchange="toggleUpload({{ $nomorSoal }}, {{ $val }}, '{{ $data['type'] }}')">
    
                                    <label
                                        for="{{ $uniqueId }}"
                                        data-scale="{{ $val }}"
                                        class="radio-label relative flex items-center px-4 gap-2.5 w-full h-14 rounded-full border cursor-pointer transition-all duration-200">
    
                                        <div class="radio-circle w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0 transition-colors duration-200">
                                            <div class="radio-dot hidden w-2.5 h-2.5 rounded-full"></div>
                                        </div>
    
                                        <span class="radio-text text-sm md:text-xs lg:text-sm leading-tight transition-colors duration-200">
                                            {{ $val }}. {{ $labels[$val-1] }}
                                        </span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
    
                        @if($isEvidence)
                            <div id="upload-div-{{ $nomorSoal }}" class="mt-5 p-5 bg-blue-50/50 border border-blue-100 rounded-2xl transition-all duration-300 {{ ($existingScore && $existingScore >= 2) ? '' : 'hidden' }}">
                                <label class="block text-sm font-bold text-[#455a82] mb-2">
                                    <i class="fas fa-cloud-upload-alt mr-1"></i> Upload Bukti Pendukung (Maks 2MB)
                                </label>
                                <input type="file" 
                                       name="answers[{{ $nomorSoal }}][file]" 
                                       accept="image/*,.pdf"
                                       class="block w-full text-sm text-slate-500
                                              file:mr-4 file:py-2.5 file:px-5
                                              file:rounded-full file:border-0
                                              file:text-sm file:font-bold
                                              file:bg-[#5b75a6] file:text-white
                                              hover:file:bg-[#455a82] transition-all cursor-pointer">
                                
                                @if($existingFile)
                                    <div class="mt-3 bg-green-50 text-green-700 border border-green-200 p-2.5 rounded-xl text-xs font-semibold inline-block">
                                        <i class="fas fa-check-circle mr-1"></i> File sudah tersimpan. (Pilih file baru jika ingin mengganti)
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
    
            <div class="flex justify-between items-center mt-10 pb-8 w-full">
                <div>
                    @if($page > 1)
                        <a href="{{ route('talent.portofolio', ['page' => $page - 1]) }}" 
                           class="inline-flex items-center bg-white border-2 border-gray-200 hover:bg-gray-50 text-slate-700 px-8 py-3 rounded-2xl text-sm font-bold transition-all shadow-sm">
                            <i class="fas fa-arrow-left mr-2"></i> Sebelumnya
                        </a>
                    @endif
                </div>
            
                <div>
                    @if($page < 5)
                        <button type="submit" class="inline-flex items-center bg-blue-700 hover:bg-blue-800 text-white px-10 py-3 rounded-2xl text-sm font-bold transition-all shadow-lg hover:shadow-xl hover:-translate-y-1">
                            Selanjutnya <i class="fas fa-arrow-right ml-2"></i>
                        </button>
                    @else
                        <button type="submit" class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white px-10 py-3 rounded-2xl text-sm font-bold transition-all shadow-lg hover:shadow-xl hover:-translate-y-1">
                            Kirim & Evaluasi <i class="fas fa-paper-plane ml-2"></i>
                        </button>
                    @endif
                </div>
            </div>
        </form>
    </div>
    
    <script>
        function toggleUpload(nomorSoal, skor, type) {
            if (type === 'evidence') {
                const uploadDiv = document.getElementById('upload-div-' + nomorSoal);
                if (uploadDiv) {
                    if (skor >= 2) {
                        uploadDiv.classList.remove('hidden');
                    } else {
                        uploadDiv.classList.add('hidden');
                    }
                }
            }
        }
    
        document.addEventListener('DOMContentLoaded', function() {
            const cards = Array.from(document.querySelectorAll('.question-card'));

            function setActiveCard(targetCard) {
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

            const firstUnanswered = cards.find(card => !card.querySelector('input[type="radio"]:checked'));
            if (firstUnanswered) {
                setActiveCard(firstUnanswered);
            } else if (cards.length > 0) {
                setActiveCard(cards[0]);
            }

            cards.forEach(card => {
                card.addEventListener('click', () => {
                    setActiveCard(card);
                });
            });

            document.querySelectorAll('.radio-input').forEach(input => {
                input.addEventListener('change', function() {
                    const currentCard = this.closest('.question-card');
                    setActiveCard(currentCard);

                    const isEvidenceWithUpload = this.dataset.type === 'evidence' && parseInt(this.value) >= 2;

                    if (isEvidenceWithUpload) {
                        return;
                    }

                    const currentIndex = cards.indexOf(currentCard);
                    const nextUnanswered = cards.slice(currentIndex + 1).find(c => !c.querySelector('input[type="radio"]:checked'))
                        || cards[currentIndex + 1];

                    if (nextUnanswered) {
                        setTimeout(() => {
                            setActiveCard(nextUnanswered);
                            nextUnanswered.scrollIntoView({ 
                                behavior: 'smooth', 
                                block: 'center'
                            });
                        }, 280);
                    }
                });
            });
        });
    </script>
</x-layouts.app>