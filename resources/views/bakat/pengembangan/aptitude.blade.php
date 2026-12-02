<x-layouts.app>
    <div class="max-w-7xl mx-auto py-8 px-6">
    
        @if($page == 1)
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 mb-6">
                <h3 class="text-xl font-bold mb-2" style="color: #345593">
                    Tes Aptitude & Potensi Bakat
                </h3>
                <p class="text-sm text-gray-700">
                    Petunjuk: Bacalah setiap pernyataan dengan saksama dan pilih jawaban yang paling sesuai dengan diri Anda. Tidak ada jawaban benar atau salah, sehingga isilah sesuai dengan kondisi yang sebenarnya. 
                </p>
            </div>
        @endif

        <div class="p-4 mb-4 text-center">
            @php
                $domainTitles = [
                    1 => 'Verbal Aptitude (Kemampuan Bahasa & Komunikasi)',
                    2 => 'Numerik Aptitude (Kemampuan Berpikir Angka & Logika Matematis)',
                    3 => 'Spasial Aptitude (Kemampuan Visual & Imajinasi Ruang)',
                    4 => 'Logika, Kreativitas, & Analisis (Kognitif & Problem Solving)',
                    5 => 'Sosial, Moral, & Kepemimpinan (Soft Skill & Nilai Islami)',
                    6 => 'Kemandirian, Ketahanan Mental & Keseimbangan Diri (Self-Management)'
                ];
                $currentTitle = $domainTitles[$page] ?? 'Tes Aptitude';
            @endphp
    
            <h2 class="text-xl font-bold" style="color: #345593;">
                Halaman {{ $page }} dari {{ $totalPages }} Tes: {{ $currentTitle }}
            </h2>
        </div>
    
        <form action="{{ route('talent.pengembangan.save') }}" method="POST">
            @csrf
            <input type="hidden" name="page" value="{{ $page }}">
        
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
            
                /* 1: Sangat Tidak Setuju (Biru Tegas) */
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
            
                /* 2: Tidak Setuju (Biru Lembut) */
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
            
                /* 3: Ragu-ragu (Tengah - Abu-abu Netral) */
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
            
                /* 4: Setuju (Hijau Lembut) */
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
            
                /* 5: Sangat Setuju (Hijau Pekat) */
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
        
            @foreach($currentQuestions as $index => $question)
        
                @php
                    $number = $offset + $loop->iteration;
                    $savedAnswer = session('answers')[$question->id] ?? null;
                @endphp
        
                <div class="question-card is-inactive rounded-2xl border p-6 mb-6 cursor-pointer">
        
                    <div class="flex items-start gap-3 mb-4">
                        <span class="question-number inline-flex items-center justify-center min-w-8 h-8 px-2 whitespace-nowrap rounded-lg text-xs font-bold shrink-0 mt-0.5 transition-colors duration-300">
                            {{ $number }}
                        </span>
                        <p class="question-text text-base leading-relaxed transition-colors duration-300">
                            {{ $question->pernyataan }}
                        </p>
                    </div>
        
                    @php
                        $options = [
                            1 => 'Sangat Tidak Setuju',
                            2 => 'Tidak Setuju',
                            3 => 'Ragu-ragu',
                            4 => 'Setuju',
                            5 => 'Sangat Setuju',
                        ];
                    @endphp
        
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mt-4">
        
                        @foreach($options as $value => $label)
                            @php
                                $uniqueId = 'q' . $question->id . '_' . $value;
                            @endphp
        
                            <div>
                                <input
                                    type="radio"
                                    id="{{ $uniqueId }}"
                                    name="jawaban[{{ $question->id }}]" 
                                    value="{{ $value }}"
                                    required
                                    class="radio-input sr-only"
                                    {{ $savedAnswer == $value ? 'checked' : '' }}>
        
                                <label
                                    for="{{ $uniqueId }}"
                                    data-scale="{{ $value }}"
                                    class="radio-label relative flex items-center px-4 gap-3
                                        w-full h-14
                                        rounded-full
                                        border
                                        cursor-pointer
                                        transition-all duration-200">
        
                                    <div
                                        class="radio-circle w-5 h-5 rounded-full border-2
                                            flex items-center justify-center shrink-0
                                            transition-colors duration-200">
        
                                        <div
                                            class="radio-dot hidden
                                                w-2.5 h-2.5 rounded-full">
                                        </div>
        
                                    </div>
        
                                    <span class="radio-text text-sm md:text-xs lg:text-sm leading-tight transition-colors duration-200">
                                        {{ $value }}. {{ $label }}
                                    </span>
        
                                </label>
                            </div>
        
                        @endforeach
                    </div>
        
                </div>
        
            @endforeach
        
            <div class="flex justify-between mt-8">
        
                @if($page > 1)
                    <a
                        href="{{ route('talent.development',['page'=>$page-1]) }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl transition">
                        Sebelumnya
                    </a>
                @else
                    <div></div>
                @endif
            
                <button
                    type="submit"
                    class="text-white bg-blue-700 hover:bg-blue-800 px-8 py-3 rounded-xl transition">
                    {{ $page == 6 ? 'Simpan & Lihat Hasil' : 'Selanjutnya' }}
                </button>
            
            </div>
        </form>
    </div>

    <script>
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