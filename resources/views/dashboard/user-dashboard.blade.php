<x-layouts.app>
    <style>
       /* ================= GRADIENT BIRU PENUH ATAS & BAWAH HALAMAN DASHBOARD ================= */
       main:has(.dashboard-ambient-canvas) {
            background-color: #f8fafc !important;
            background-image:
                /* Gradient Biru Atas (Lebih pekat di tepi atas & memudar lembut ke tengah) */
                radial-gradient(130% 540px at 50% 0%,
                    rgba(59, 130, 246, 0.36) 0%,
                    rgba(96, 165, 250, 0.42) 32%,
                    rgba(147, 197, 253, 0.38) 62%,
                    rgba(248, 250, 252, 0) 100%),
                /* Gradient Biru Bawah (Belakang area Orbit 15 Kompetensi) */
                radial-gradient(130% 600px at 50% 100%,
                    rgba(59, 130, 246, 0.38) 0%,
                    rgba(96, 165, 250, 0.44) 34%,
                    rgba(147, 197, 253, 0.40) 64%,
                    rgba(248, 250, 252, 0) 100%) !important;
            background-repeat: no-repeat !important;
        }

        main:has(.dashboard-ambient-canvas) > div,
        .dashboard-ambient-canvas {
            background: transparent !important;
        }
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

        /* ================= KARTU PETUNJUK PENGISIAN 3D GLOSSY & KARAKTER SETENGAH BADAN ================= */
        .tips-grid-3d {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            perspective: 1100px;
        }

        @media (max-width: 1024px) {
            .tips-grid-3d {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .tips-grid-3d {
                grid-template-columns: 1fr;
            }
        }

        .tips-card {
            border-radius: 22px;
            border: 1.5px solid rgba(255, 255, 255, 0.95);
            border-top-width: 4px;
            padding: 22px;
            min-height: 235px;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transform-style: preserve-3d;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
            box-shadow:
                0 12px 28px -10px rgba(15, 23, 42, 0.08),
                inset 0 2px 3px rgba(255, 255, 255, 1),
                inset 0 -4px 10px rgba(15, 23, 42, 0.03);
        }

        .tips-card-blue {
            border-top-color: #2563eb;
            background: linear-gradient(145deg, #dbeafe 0%, #eff6ff 48%, #ffffff 100%);
        }
        .tips-card-green {
            border-top-color: #059669;
            background: linear-gradient(145deg, #d1fae5 0%, #ecfdf5 48%, #ffffff 100%);
        }
        .tips-card-purple {
            border-top-color: #7c3aed;
            background: linear-gradient(145deg, #ede9fe 0%, #f5f3ff 48%, #ffffff 100%);
        }

        .tips-card-blue:hover {
            box-shadow: 0 22px 40px -12px rgba(37, 99, 235, 0.2), inset 0 2px 4px #ffffff;
        }
        .tips-card-green:hover {
            box-shadow: 0 22px 40px -12px rgba(5, 150, 105, 0.2), inset 0 2px 4px #ffffff;
        }
        .tips-card-purple:hover {
            box-shadow: 0 22px 40px -12px rgba(124, 58, 237, 0.2), inset 0 2px 4px #ffffff;
        }

        /* Pantulan Cahaya Glossy Mengikuti Kursor */
        .tip-gloss {
            position: absolute;
            inset: 0;
            pointer-events: none;
            background: radial-gradient(
                circle at var(--gx, 50%) var(--gy, 20%),
                rgba(255, 255, 255, 0.85) 0%,
                rgba(255, 255, 255, 0.24) 40%,
                transparent 72%
            );
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 4;
        }
        .tips-card:hover .tip-gloss {
            opacity: 1;
        }

        /* Kilau Kaca Diagonal (Glass Sweep) */
        .tips-card::after {
            content: "";
            position: absolute;
            top: -50%;
            left: -75%;
            width: 50%;
            height: 200%;
            background: linear-gradient(
                to right,
                rgba(255, 255, 255, 0) 0%,
                rgba(255, 255, 255, 0.58) 50%,
                rgba(255, 255, 255, 0) 100%
            );
            transform: rotate(25deg);
            transition: left 0.65s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
            z-index: 3;
        }
        .tips-card:hover::after {
            left: 135%;
        }

        /* Lingkaran Cahaya Halus di Belakang Karakter */
        .tip-char-glow {
            position: absolute;
            right: -18px;
            bottom: -18px;
            width: 185px;
            height: 185px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.65);
            filter: blur(10px);
            pointer-events: none;
            z-index: 1;
        }

        /* Area Teks Kiri (~56% Lebar Card) */
        .tip-content-3d {
            position: relative;
            z-index: 2;
            max-width: 56%;
            transform: translateZ(20px);
        }

        .tip-badge-3d {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.05em;
            margin-bottom: 12px;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.05);
        }

        /* Area Karakter Kanan (Hampir Setengah Card + Zoom Setengah Badan) */
        .tip-char-stage {
            position: absolute;
            right: -6px;
            bottom: 0;
            width: 47%;
            height: 96%;
            pointer-events: none;
            select: none;
            overflow: hidden;
            z-index: 2;
            transform: translateZ(26px);
            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
            -webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.85) 18%, #000 36%);
            mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.85) 18%, #000 36%);
        }

        .tips-card:hover .tip-char-stage {
            transform: translateZ(38px) scale(1.06) translateY(-4px);
        }

        /* Zoom Tinggi 164% dari Atas agar Karakter Full-Body Otomatis Terbingkai Setengah Badan */
        .tip-char-img {
            width: 100%;
            height: 164%;
            object-fit: contain;
            object-position: top center;
            mix-blend-mode: multiply;
            filter: contrast(1.03) drop-shadow(-6px 10px 14px rgba(15, 23, 42, 0.12));
        }

        @media (max-width: 480px) {
            .tip-content-3d {
                max-width: 58%;
            }
            .tip-char-stage {
                width: 44%;
            }
        }

        @media (hover: none) {
            .tips-card:active {
                transform: scale(0.985);
            }
        }

        /* Tombol Cek History Pojok Kanan */
        .history-link-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 12px;
            background-color: #eff6ff;
            border: 1px solid #dbeafe;
            font-size: 13px;
            font-weight: 700;
            color: #2563eb;
            text-decoration: none;
            white-space: nowrap;
            flex-shrink: 0;
            margin-left: auto;
            transition: all 0.2s ease;
        }
        .timeline-section-header {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 12px;
            width: 100%;
            margin-bottom: 24px;
        }

        .timeline-section-title-wrap {
            grid-column: 2;
            text-align: center;
        }

        .timeline-section-header .history-link-btn {
            grid-column: 3;
            justify-self: end;
            margin-left: 0;
        }

        @media (max-width: 1024px) {
            .timeline-section-header {
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
            .timeline-section-header .history-link-btn {
                margin-left: 0;
                margin-top: 4px;
            }
        }
        .history-link-btn:hover {
            background-color: #dbeafe;
            color: #1d4ed8;
        }

        /* ================= PROGRESS TIMELINE URUTAN PENGISIAN ================= */
        .timeline-list {
            position: relative;
            display: flex;
            flex-direction: column;
            gap: 14px;
            padding-left: 52px;
        }

        /* Garis Vertikal Penghubung */
        .timeline-track {
            position: absolute;
            left: 17px;
            top: 28px;
            bottom: 28px;
            width: 3px;
            background-color: #e2e8f0;
            border-radius: 9999px;
            overflow: hidden;
            z-index: 1;
            transition: filter 0.32s ease, opacity 0.32s ease;
        }

        .timeline-progress-fill {
            width: 100%;
            height: 0px;
            background: linear-gradient(180deg, #2563eb 0%, #3b82f6 100%);
            border-radius: 9999px;
            transition: height 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* Baris Item Timeline */
        .timeline-item {
            position: relative;
            z-index: 2;
            transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* Lingkaran Nomor pada Garis Timeline (Tetap Solid / Tidak Tembus Pandang) */
        .timeline-node {
            position: absolute;
            left: -52px;
            top: 50%;
            transform: translateY(-50%);
            width: 36px;
            height: 36px;
            border-radius: 9999px;
            background-color: #ffffff;
            border: 2.5px solid #cbd5e1;
            color: #475569;
            font-size: 13px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 3;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* Status Node Aktif / Selesai / Hover */
        .timeline-item.is-completed .timeline-node {
            background-color: #dbeafe;
            border-color: #2563eb;
            color: #1d4ed8;
        }

        .timeline-item.is-active .timeline-node,
        .timeline-item.is-hovered .timeline-node {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            transform: translateY(-50%) scale(1.1);
            box-shadow: 0 0 0 5px rgba(37, 99, 235, 0.16);
        }

        /* Efek Fokus Hover: Kartu, Node & Garis Lain Ikut Blur Tanpa Tembus Pandang */
        .timeline-list.has-hovered .timeline-track {
            filter: blur(2.5px);
            opacity: 0.35;
        }

        .timeline-list.has-hovered .timeline-item:not(.is-hovered) .timeline-node {
            filter: blur(2px);
            background-color: #f8fafc;
            border-color: #e2e8f0;
            color: #94a3b8;
        }

        .timeline-list.has-hovered .timeline-item:not(.is-hovered) .step-flow-card {
            filter: blur(2.5px);
            opacity: 0.48;
            transform: scale(0.992);
        }

        .timeline-list .timeline-item.is-hovered {
            transform: translateX(6px);
        }

        /* Kartu Konten Horizontal di Samping Timeline */
        .step-flow-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            background-color: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 16px;
            padding: 18px 22px;
            cursor: pointer;
            transition: all 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .timeline-item.is-active .step-flow-card {
            border-color: #93c5fd;
            background-color: #f8fbff;
            box-shadow: 0 8px 20px -10px rgba(37, 99, 235, 0.18);
        }

        .timeline-item.is-hovered .step-flow-card {
            border-color: #3b82f6;
            background-color: #f8fbff;
            box-shadow: 0 14px 28px -10px rgba(37, 99, 235, 0.22);
        }

        .step-flow-info {
            flex: 1 1 auto;
            min-width: 0;
        }

        .step-flow-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            flex-shrink: 0;
            transition: transform 0.2s ease, background-color 0.2s ease;
        }

        .step-flow-action:hover {
            transform: translateX(2px);
        }

        @media (max-width: 640px) {
            .timeline-list {
                padding-left: 42px;
            }
            .timeline-track {
                left: 14px;
            }
            .timeline-node {
                left: -42px;
                width: 30px;
                height: 30px;
                font-size: 12px;
            }
            .step-flow-card {
                flex-direction: column;
                align-items: flex-start;
                padding: 16px;
            }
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

        /* ================= KARTU MENYATU 3 PILAR (GAYA 16PERSONALITIES) ================= */
        .framework-flow-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 24px -8px rgba(15, 23, 42, 0.07);
            margin-bottom: 22px;
        }

        .framework-col {
            display: flex;
            flex-direction: column;
            background-color: #ffffff;
            border-right: 1px solid #eef2f6;
            border-top: 4px solid #2563eb;
            transition: background-color 0.25s ease;
        }

        .framework-col:last-child {
            border-right: none;
        }

        .framework-col-green {
            border-top-color: #059669;
        }
        .framework-col-blue {
            border-top-color: #2563eb;
        }
        .framework-col-purple {
            border-top-color: #7c3aed;
        }

        /* Bagian Atas Berwarna Pastel + Potongan Sudut Halus (Chevron) */
        .framework-col-head {
            position: relative;
            padding: 24px 22px 30px 22px;
            text-align: center;
        }

        .framework-col-green .framework-col-head {
            background-color: #ecfdf5;
        }
        .framework-col-blue .framework-col-head {
            background-color: #eff6ff;
        }
        .framework-col-purple .framework-col-head {
            background-color: #f5f3ff;
        }

        .framework-col-chevron {
            position: absolute;
            left: 0;
            bottom: -1px;
            width: 100%;
            height: 16px;
            display: block;
            pointer-events: none;
        }

        .framework-step-label {
            display: block;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.02em;
            margin-bottom: 6px;
        }

        .framework-col-title {
            font-size: 16.5px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.35;
            margin: 0;
        }

        /* Bagian Bawah Putih Bersih & Teks Rata Tengah */
        .framework-col-body {
            flex: 1;
            padding: 16px 24px 26px 24px;
            text-align: center;
            background-color: #ffffff;
        }

        .framework-col-desc {
            font-size: 13px;
            color: #475569;
            line-height: 1.7;
            margin: 0;
        }

        @media (max-width: 960px) {
            .framework-flow-grid {
                grid-template-columns: 1fr;
            }
            .framework-col {
                border-right: none;
                border-bottom: 1px solid #e2e8f0;
            }
            .framework-col:last-child {
                border-bottom: none;
            }
            .bio-dim-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        /* ================= 4 DIMENSI GAYA 16PERSONALITIES ================= */
        .bio-16p-wrapper {
            position: relative;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 22px;
        }

        .bio-16p-header {
            padding: 22px 24px 12px 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 2px;
            background-color: #ffffff;
        }

        .bio-16p-stage {
            position: relative;
            padding: 94px 24px 30px 24px;
        }

        /* Latar Belakang Geometris Pastel Atas ala 16Personalities */
        .bio-16p-backdrop {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 290px; /* Ubah angka ini agar batas warna pastel pas di bawah bayangan ikon */
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .bio-16p-watermark {
            position: absolute;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            font-size: clamp(6rem, 5.2vw, 4rem);
            font-weight: 900;
            letter-spacing: 0.08em;
            color: rgba(255, 255, 255, 0.92);
            white-space: nowrap;
            user-select: none;
            z-index: 1;
        }

        .bio-dim-grid {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }

        .bio-dim-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 8px 6px;
            border-radius: 16px;
            cursor: pointer;
        }


        /* Wadah Ikon & Bayangan Bawah */
        .bio-dim-icon-wrap {
            position: relative;
            width: 195px;
            height: 190px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .bio-dim-icon-img {
            width: 185px;
            height: 185x;
            object-fit: contain;
            filter: drop-shadow(0 12px 18px rgba(15, 23, 42, 0.14));
        }

        .bio-dim-shadow {
            position: absolute;
            bottom: 2px;
            left: 50%;
            transform: translateX(-50%);
            width: 84px;
            height: 12px;
            border-radius: 9999px;
            background: rgba(15, 23, 42, 0.14);
            filter: blur(4px);
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.35s ease;
        }

        /* Blok Teks Rata Tengah */
        .bio-dim-text {
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .bio-dim-title {
            font-size: 16px;
            font-weight: 800;
            margin: 0 0 3px 0;
            line-height: 1.3;
            transition: transform 0.35s ease;
        }

        .bio-dim-code {
            display: block;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.06em;
            color: #1e293b;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .bio-dim-desc {
            font-size: 12.5px;
            color: #475569;
            line-height: 1.65;
            margin: 0;
        }

        /* Efek Hover Naik pada Ikon dan Tulisan */
        .bio-dim-item:hover .bio-dim-icon-wrap {
            transform: translateY(-10px) scale(1.06);
        }

        .bio-dim-item:hover .bio-dim-shadow {
            transform: translateX(-50%) scale(0.78);
            opacity: 0.45;
        }

        .bio-dim-item:hover .bio-dim-text {
            transform: translateY(-5px);
        }
        /* ================= BLOK WHY 15 KOMPETENSI (16P ABSTRACT + LOGO UNIDA + KARAKTER) ================= */
        .why-15-banner {
            position: relative;
            border-radius: 20px;
            border: 1px solid #dbeafe;
            background-color: #f4f7fe;
            overflow: hidden;
            margin-bottom: 22px;
            min-height: 270px;
            display: flex;
            align-items: stretch;
        }

        /* Latar Polos Abstrak Geometris ala 16Personalities */
        .why-15-bg {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 0;
        }

        /* Watermark Tulisan "WHY?" Tepat di Belakang Kepala Karakter */
        .why-15-watermark {
            position: absolute;
            top: 10px;
            right: 28px;
            font-size: clamp(4rem, 7.5vw, 6.2rem);
            font-weight: 900;
            letter-spacing: 0.14em;
            line-height: 1;
            color: rgba(255, 255, 255, 0.96);
            text-shadow: 0 4px 18px rgba(37, 99, 235, 0.1);
            user-select: none;
            pointer-events: none;
            z-index: 1;
        }

        /* Logo UNIDA Transparan Besar (Terkunci di dalam .why-15-banner) */
        .why-15-unida-logo {
            position: absolute;
            left: 36%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 310px;
            height: 310px;
            object-fit: contain;
            opacity: 0.065;
            filter: grayscale(20%);
            pointer-events: none;
            user-select: none;
            z-index: 1;
        }

        /* Grid Konten Kiri (Narasi) & Kanan (Karakter) */
        .why-15-inner {
            position: relative;
            z-index: 2;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 30px 32px;
        }

        .why-15-narrative {
            flex: 1 1 56%;
            max-width: 620px;
        }

        /* Panggung Karakter Setengah Badan di Kanan */
        .why-15-char-stage {
            flex: 0 0 38%;
            height: 200px; /* Perkecil angka ini (misal 235px–255px) jika ingin karakter turun lebih ke bawah */
            align-self: flex-end;
            display: flex;
            align-items: flex-start;
            justify-content: flex-end; /* Menggeser karakter ke sisi kanan */
            overflow: hidden;
            margin-bottom: -30px;
            margin-right: 0px; /* Ubah ke -20px jika ingin lebih mepet ke kanan, atau 0px jika terlalu mepet */
            transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .why-15-banner:hover .why-15-char-stage {
            transform: translateY(-6px) scale(1.03);
        }

        /* Zoom Tinggi Gambar dari Atas agar Terpotong Pas Setengah Badan */
        .why-15-char-img {
            width: auto;
            height: 455px;
            max-width: none;
            object-fit: contain;
            object-position: top center;
            filter: drop-shadow(0 12px 20px rgba(15, 23, 42, 0.14));
        }

        @media (max-width: 860px) {
            .why-15-inner {
                flex-direction: column;
                padding: 24px 20px 0 20px;
                text-align: center;
            }
            .why-15-narrative {
                max-width: 100%;
            }
            .why-15-watermark {
                top: auto;
                bottom: 132px;
                right: 50%;
                transform: translateX(50%);
                font-size: 3.8rem;
            }
            .why-15-unida-logo {
                left: 50%;
                width: 250px;
                height: 250px;
            }
            .why-15-char-stage {
                margin-bottom: 0;
                width: 100%;
                height: 215px;
            }
            .why-15-char-img {
                height: 360px;
            }
        }

        @media (max-width: 960px) {
            .framework-flow-grid {
                grid-template-columns: 1fr;
            }
            .framework-col {
                border-right: none;
                border-bottom: 1px solid #e2e8f0;
            }
            .framework-col:last-child {
                border-bottom: none;
            }
            .bio-dim-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 24px 16px;
            }
        }

        @media (max-width: 560px) {
            .bio-dim-grid {
                grid-template-columns: 1fr;
            }
        }
        /* ================= ORBIT 15 KOMPETENSI (ADAPTASI TEMPLATE .ORBIT) ================= */
        .orbit-section-wrap {
            border-top: 1px solid #f1f5f9;
            padding-top: 26px;
        }

        .orbit-header {
            text-align: center;
            max-width: 640px;
            margin: 0 auto 18px auto;
        }

        .orbit {
            position: relative;
            width: 100%;
            border-radius: 22px;
            border: 1px solid #dbeafe;
            background: radial-gradient(circle at 50% 50%, #ffffff 0%, #f1f6ff 65%, #e8f0fe 100%);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .orbit-wrap {
            position: relative;
            width: 100%;
            height: 36em; /* 576px */
            margin: 0;
            padding: 0;
            list-style: none;
            font-size: 16px;
        }

        .orbit-wrap > li {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
        }

        /* Highlight Cincin saat salah satu bubble di cincin tersebut di-hover */
        .orbit-wrap > li:hover ul {
            border-width: 2px;
            border-color: rgba(37, 99, 235, 0.75);
        }

        .orbit-wrap:has(> li ul:hover) > li:not(:hover) ul {
            border-color: rgba(148, 163, 184, 0.25);
        }

        .orbit-wrap:has(> li ul:hover) > li:not(:hover) ul li {
            opacity: 0.55;
        }

        /* Cincin Orbit (ring-0, ring-1, ring-2) */
        ul[class^="ring-"] {
            position: relative;
            padding: 0;
            margin: 0;
            border: solid 1.5px rgba(59, 130, 246, 0.35);
            border-radius: 50%;
            list-style: none;
            box-sizing: content-box;
            pointer-events: none;
            transition: border-color 300ms ease-in-out, border-width 300ms ease-in-out;
        }

        ul[class^="ring-"] > li {
            display: block;
            position: absolute;
            top: 50%;
            left: 50%;
            width: 2.6em;
            height: 2.6em;
            margin: -1.3em;
            pointer-events: auto;
            transition: opacity 300ms ease-in-out;
        }

        /* Wadah Ikon + Label Tegak Lurus (Counter-Rotate) */
        .orbit-node {
            position: relative;
            width: 2.6em;
            height: 2.6em;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .orbit-icon {
            width: 2.3em;
            height: 2.3em;
            line-height: 2.3em;
            font-size: 1.05em;
            border-radius: 50%;
            background: var(--bg-soft, #eff6ff);
            color: var(--accent, #2563eb);
            border: 2px solid #ffffff;
            box-shadow:
                0 6px 14px -4px rgba(15, 23, 42, 0.16),
                0 0 0 1.5px var(--ring-border, #93c5fd);
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 250ms ease, box-shadow 250ms ease;
        }

        .orbit-node:hover .orbit-icon,
        .orbit-node.is-selected .orbit-icon {
            transform: scale(1.18);
            box-shadow:
                0 10px 20px -4px rgba(37, 99, 235, 0.3),
                0 0 0 2.5px var(--accent, #2563eb);
        }

        .orbit-pill {
            position: absolute;
            top: calc(100% + 4px);
            left: 50%;
            transform: translateX(-50%);
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid #e2e8f0;
            border-radius: 9999px;
            padding: 2px 8px;
            font-size: 10px;
            font-weight: 700;
            color: #1e293b;
            white-space: nowrap;
            box-shadow: 0 3px 8px rgba(15, 23, 42, 0.06);
            pointer-events: none;
        }

        /* ================= UKURAN & KECEPATAN TIAP RING ================= */
        /* Ring 0 (Terluar - 6 Item, Diameter 31em, Radius 15.5em) */
        .ring-0 {
            width: 31em;
            height: 31em;
            animation: clockwiseRotate 48s linear infinite;
        }
        .ring-0 .orbit-node {
            animation: counterClockwiseRotate 48s linear infinite;
        }
        .ring-0 > li:nth-of-type(1) { transform: rotate(60deg)  translate(15.5em) rotate(-60deg); }
        .ring-0 > li:nth-of-type(2) { transform: rotate(120deg) translate(15.5em) rotate(-120deg); }
        .ring-0 > li:nth-of-type(3) { transform: rotate(180deg) translate(15.5em) rotate(-180deg); }
        .ring-0 > li:nth-of-type(4) { transform: rotate(240deg) translate(15.5em) rotate(-240deg); }
        .ring-0 > li:nth-of-type(5) { transform: rotate(300deg) translate(15.5em) rotate(-300deg); }
        .ring-0 > li:nth-of-type(6) { transform: rotate(360deg) translate(15.5em) rotate(-360deg); }

        /* Ring 1 (Tengah - 5 Item, Diameter 22em, Radius 11em) */
        .ring-1 {
            width: 22em;
            height: 22em;
            animation: counterClockwiseRotate 40s linear infinite;
        }
        .ring-1 .orbit-node {
            animation: clockwiseRotate 40s linear infinite;
        }
        .ring-1 > li:nth-of-type(1) { transform: rotate(72deg)  translate(11em) rotate(-72deg); }
        .ring-1 > li:nth-of-type(2) { transform: rotate(144deg) translate(11em) rotate(-144deg); }
        .ring-1 > li:nth-of-type(3) { transform: rotate(216deg) translate(11em) rotate(-216deg); }
        .ring-1 > li:nth-of-type(4) { transform: rotate(288deg) translate(11em) rotate(-288deg); }
        .ring-1 > li:nth-of-type(5) { transform: rotate(360deg) translate(11em) rotate(-360deg); }

        /* Ring 2 (Terdalam - 4 Item, Diameter 13.6em, Radius 6.8em) */
        .ring-2 {
            width: 13.6em;
            height: 13.6em;
            animation: clockwiseRotate 32s linear infinite;
        }
        .ring-2 .orbit-node {
            animation: counterClockwiseRotate 32s linear infinite;
        }
        .ring-2 > li:nth-of-type(1) { transform: rotate(45deg)  translate(6.8em) rotate(-45deg); }
        .ring-2 > li:nth-of-type(2) { transform: rotate(135deg) translate(6.8em) rotate(-135deg); }
        .ring-2 > li:nth-of-type(3) { transform: rotate(225deg) translate(6.8em) rotate(-225deg); }
        .ring-2 > li:nth-of-type(4) { transform: rotate(315deg) translate(6.8em) rotate(-315deg); }

        /* ================= PUSAT ORBIT (LOGO UNIDA GONTOR) ================= */
        .orbit-wrap > li.orbit-center {
            z-index: 10;
            pointer-events: auto;
            width: 6.2em;
            height: 6.2em;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 30%, #ffffff 0%, #eff6ff 100%);
            border: 2.5px solid #ffffff;
            box-shadow:
                0 12px 28px -6px rgba(30, 58, 138, 0.24),
                0 0 0 6px rgba(219, 234, 254, 0.55);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            cursor: pointer;
            transition: transform 300ms ease-in-out, box-shadow 300ms ease-in-out;
        }

        .orbit-wrap > li.orbit-center:hover {
            transform: translate(-50%, -50%) scale(1.08);
            box-shadow:
                0 16px 34px -6px rgba(37, 99, 235, 0.32),
                0 0 0 8px rgba(191, 219, 254, 0.7);
        }

        .orbit-center__logo {
            width: 3.3em;
            height: 3.3em;
            object-fit: contain;
            transition: transform 500ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        .orbit-wrap > li.orbit-center:hover .orbit-center__logo {
            transform: rotate(360deg);
        }

        .orbit-center__text {
            font-size: 8.5px;
            font-weight: 800;
            letter-spacing: 0.06em;
            color: #1e3a8a;
            margin-top: 3px;
            line-height: 1;
        }

        /* Panel Info Detail di Bawah Orbit */
        .orbit-spotlight-bar {
            margin-top: 16px;
            padding: 14px 20px;
            border-radius: 16px;
            background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
            border: 1px solid #dbeafe;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        @keyframes clockwiseRotate {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }

        @keyframes counterClockwiseRotate {
            0%   { transform: rotate(0deg); }
            100% { transform: rotate(-360deg); }
        }

        @media (max-width: 768px) {
            .orbit-wrap {
                font-size: 11.5px;
            }
        }

        @media (max-width: 480px) {
            .orbit-wrap {
                font-size: 8.5px;
            }
            .orbit-pill {
                font-size: 8px;
                padding: 1.5px 6px;
            }
        }
    </style>

    <div class="dashboard-ambient-canvas py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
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

                    {{-- Card 2: Bakat Dominan Terakhir --}}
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

                    {{-- Card 3: Refleksi Diri --}}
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

                {{-- ================= 3. PETUNJUK PENGISIAN (3D GLOSSY + KARAKTER MUSLIM SETENGAH BADAN) ================= --}}
                <div class="mb-6" style="text-align: center;">
                    <h2 style="font-size: 25px; font-weight: 800; color: #1e3a8a; margin: 0 0 4px 0;">
                        Petunjuk Pengisian Kuesioner
                    </h2>
                    <p style="font-size: 13.5px; color: #64748b; margin: 0;">
                        Perhatikan tiga hal sederhana berikut sebelum memulai asesmen agar hasil pemetaan bakatmu akurat.
                    </p>
                </div>

                    <div class="tips-grid-3d">
                        {{-- Tips 1: Biru --}}
                        <div class="tips-card tips-card-blue">
                            <div class="tip-gloss"></div>
                            <div class="tip-char-glow"></div>

                            <div class="tip-content-3d">
                                <span class="tip-badge-3d" style="background-color: #dbeafe; color: #1d4ed8;">
                                    TIPS 01
                                </span>
                                <h3 style="font-size: 15.5px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0; line-height: 1.35;">
                                    Baca Pernyataan dengan Saksama
                                </h3>
                                <p style="font-size: 12.5px; color: #475569; line-height: 1.6; margin: 0;">
                                    Pahami setiap butir pernyataan kompetensi sebelum memilih jawaban agar menangkap konteks tiap aspek.
                                </p>
                            </div>

                            <div class="tip-char-stage">
                                <img
                                    src="{{ asset('img/1.png') }}"
                                    alt="Karakter Muslimah Membaca"
                                    class="tip-char-img"
                                    onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,' + encodeURIComponent(`<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 120 180'><defs><radialGradient id='h1' cx='45%' cy='30%' r='65%'><stop offset='0%' stop-color='#93C5FD'/><stop offset='100%' stop-color='#2563EB'/></radialGradient><radialGradient id='s1' cx='40%' cy='35%' r='60%'><stop offset='0%' stop-color='#FFF1E6'/><stop offset='100%' stop-color='#F5C4A7'/></radialGradient></defs><path d='M20 140 C24 92, 40 80, 60 80 C80 80, 96 92, 100 140 Z' fill='#DBEAFE'/><path d='M32 46 C32 16, 88 16, 88 46 C90 74, 88 96, 76 110 C64 120, 44 118, 32 104 C25 94, 30 66, 32 46 Z' fill='url(#h1)'/><ellipse cx='60' cy='50' rx='17' ry='20' fill='url(#s1)'/><circle cx='53' cy='48' r='2.3' fill='#1E293B'/><circle cx='67' cy='48' r='2.3' fill='#1E293B'/><path d='M54 58 Q60 63 66 58' stroke='#BE4B62' stroke-width='2.2' fill='none' stroke-linecap='round'/><rect x='34' y='88' width='52' height='36' rx='6' fill='#FFFFFF' stroke='#2563EB' stroke-width='2.5'/></svg>`);"
                                >
                            </div>
                        </div>

                        {{-- Tips 2: Hijau Emerald --}}
                        <div class="tips-card tips-card-green">
                            <div class="tip-gloss"></div>
                            <div class="tip-char-glow"></div>

                            <div class="tip-content-3d">
                                <span class="tip-badge-3d" style="background-color: #d1fae5; color: #047857;">
                                    TIPS 02
                                </span>
                                <h3 style="font-size: 15.5px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0; line-height: 1.35;">
                                    Jawab Jujur Sesuai Kondisi Diri
                                </h3>
                                <p style="font-size: 12.5px; color: #475569; line-height: 1.6; margin: 0;">
                                    Pilih tingkat keyakinan yang mencerminkan dirimu saat ini untuk menjaga akurasi bobot <em>Certainty Factor</em>.
                                </p>
                            </div>

                            <div class="tip-char-stage">
                                <img
                                    src="{{ asset('img/2.png') }}"
                                    alt="Karakter Muslimah Jujur"
                                    class="tip-char-img"
                                    onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,' + encodeURIComponent(`<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 120 180'><defs><radialGradient id='h2' cx='45%' cy='30%' r='65%'><stop offset='0%' stop-color='#6EE7B7'/><stop offset='100%' stop-color='#059669'/></radialGradient><radialGradient id='s2' cx='40%' cy='35%' r='60%'><stop offset='0%' stop-color='#FFF1E6'/><stop offset='100%' stop-color='#F5C4A7'/></radialGradient></defs><path d='M20 140 C24 92, 40 80, 60 80 C80 80, 96 92, 100 140 Z' fill='#D1FAE5'/><path d='M32 46 C32 16, 88 16, 88 46 C90 74, 88 96, 76 110 C64 120, 44 118, 32 104 C25 94, 30 66, 32 46 Z' fill='url(#h2)'/><ellipse cx='60' cy='50' rx='17' ry='20' fill='url(#s2)'/><circle cx='53' cy='48' r='2.3' fill='#1E293B'/><circle cx='67' cy='48' r='2.3' fill='#1E293B'/><path d='M54 58 Q60 63 66 58' stroke='#BE4B62' stroke-width='2.2' fill='none' stroke-linecap='round'/></svg>`);"
                                >
                            </div>
                        </div>

                        {{-- Tips 3: Ungu Violet --}}
                        <div class="tips-card tips-card-purple">
                            <div class="tip-gloss"></div>
                            <div class="tip-char-glow"></div>

                            <div class="tip-content-3d">
                                <span class="tip-badge-3d" style="background-color: #ede9fe; color: #6d28d9;">
                                    TIPS 03
                                </span>
                                <h3 style="font-size: 15.5px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0; line-height: 1.35;">
                                    Selesaikan Secara Konsisten
                                </h3>
                                <p style="font-size: 12.5px; color: #475569; line-height: 1.6; margin: 0;">
                                    Isi kuesioner dengan tenang hingga tuntas, lalu lanjutkan ke refleksi diri untuk memaknai potensimu.
                                </p>
                            </div>

                            <div class="tip-char-stage">
                                <img
                                    src="{{ asset('img/3.png') }}"
                                    alt="Karakter Muslimah Fokus"
                                    class="tip-char-img"
                                    onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,' + encodeURIComponent(`<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 120 180'><defs><radialGradient id='h3' cx='45%' cy='30%' r='65%'><stop offset='0%' stop-color='#C4B5FD'/><stop offset='100%' stop-color='#7C3AED'/></radialGradient><radialGradient id='s3' cx='40%' cy='35%' r='60%'><stop offset='0%' stop-color='#FFF1E6'/><stop offset='100%' stop-color='#F5C4A7'/></radialGradient></defs><path d='M20 140 C24 92, 40 80, 60 80 C80 80, 96 92, 100 140 Z' fill='#EDE9FE'/><path d='M32 46 C32 16, 88 16, 88 46 C90 74, 88 96, 76 110 C64 120, 44 118, 32 104 C25 94, 30 66, 32 46 Z' fill='url(#h3)'/><ellipse cx='60' cy='50' rx='17' ry='20' fill='url(#s3)'/><circle cx='53' cy='48' r='2.3' fill='#1E293B'/><circle cx='67' cy='48' r='2.3' fill='#1E293B'/><path d='M54 58 Q60 63 66 58' stroke='#BE4B62' stroke-width='2.2' fill='none' stroke-linecap='round'/></svg>`);"
                                >
                            </div>
                        </div>
                    </div>
                </div>

                
                {{-- ================= 4. PANDUAN URUTAN PENGISIAN (PROGRESS TIMELINE) ================= --}}
                <div class="dash-card p-6 md:p-8 mb-6">
                    <div class="timeline-section-header" style="display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 16px; width: 100%; margin-bottom: 24px;">
                        <div class="timeline-section-title-wrap" style="grid-column: 2; text-align: center;">
                            <h2 style="font-size: 25px; font-weight: 800; color: #1e3a8a; margin: 0 0 4px 0;">
                                Urutan Pengisian Pemetaan Bakat (Mulai dari Mana?)
                            </h2>
                            <p style="font-size: 13.5px; color: #64748b; margin: 0;">
                                Klik kartu untuk menelusuri alur tahapan secara berurutan, atau klik tombol di kanan kartu untuk langsung mengisi.
                            </p>
                        </div>

                        <a href="{{ route('talent.history') }}" class="history-link-btn" style="grid-column: 3; justify-self: end; margin-left: 0;">
                            <i class="fas fa-history text-xs"></i>
                            <span>Cek History Pengisian</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>

                    <div class="timeline-list" id="talentTimeline">
                        <div class="timeline-track" aria-hidden="true">
                            <div class="timeline-progress-fill" id="timelineProgressFill" style="height: 0px;"></div>
                        </div>

                        {{-- Langkah 1 --}}
                        <div class="timeline-item is-active" data-step="0">
                            <div class="timeline-node">1</div>
                            <div class="step-flow-card">
                                <div class="step-flow-info">
                                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-bottom: 4px;">
                                        <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0;">
                                            Penelusuran Bakat
                                        </h3>
                                        <span style="font-size: 10.5px; font-weight: 700; padding: 2px 9px; border-radius: 9999px; background-color: #dbeafe; color: #1d4ed8;">
                                            Mulai di Sini
                                        </span>
                                    </div>
                                    <p style="font-size: 12.5px; color: #475569; line-height: 1.55; margin: 0;">
                                        <strong>Tahap wajib pertama.</strong> Jawab kuesioner 15 kompetensi dasar untuk memetakan potensi awalmu.
                                    </p>
                                </div>
                                <a href="{{ route('talent.search') }}" class="step-flow-action" style="background-color: #eff6ff; color: #2563eb;">
                                    <span>Isi Sekarang</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>

                        {{-- Langkah 2 --}}
                        <div class="timeline-item" data-step="1">
                            <div class="timeline-node">2</div>
                            <div class="step-flow-card">
                                <div class="step-flow-info">
                                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-bottom: 4px;">
                                        <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0;">
                                            Pengembangan Bakat
                                        </h3>
                                        <span style="font-size: 10.5px; font-weight: 700; padding: 2px 9px; border-radius: 9999px; background-color: #f1f5f9; color: #475569;">
                                            Lanjutan
                                        </span>
                                    </div>
                                    <p style="font-size: 12.5px; color: #475569; line-height: 1.55; margin: 0;">
                                        Lengkapi evaluasi kecerdasan majemuk untuk memperdalam arah minat dan pengembangan diri.
                                    </p>
                                </div>
                                <a href="{{ route('talent.development') }}" class="step-flow-action" style="background-color: #eef2ff; color: #3730a3;">
                                    <span>Buka Tahap 2</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>

                        {{-- Langkah 3 --}}
                        <div class="timeline-item" data-step="2">
                            <div class="timeline-node">3</div>
                            <div class="step-flow-card">
                                <div class="step-flow-info">
                                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-bottom: 4px;">
                                        <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0;">
                                            Portofolio
                                        </h3>
                                        <span style="font-size: 10.5px; font-weight: 700; padding: 2px 9px; border-radius: 9999px; background-color: #f1f5f9; color: #475569;">
                                            Pendukung
                                        </span>
                                    </div>
                                    <p style="font-size: 12.5px; color: #475569; line-height: 1.55; margin: 0;">
                                        Catat atau unggah pengalaman organisasi, lomba, maupun prestasi sebagai data pendukung.
                                    </p>
                                </div>
                                <a href="{{ route('talent.portofolio') }}" class="step-flow-action" style="background-color: #eef2ff; color: #3730a3;">
                                    <span>Buka Tahap 3</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>

                        {{-- Langkah 4 --}}
                        <div class="timeline-item" data-step="3">
                            <div class="timeline-node">4</div>
                            <div class="step-flow-card">
                                <div class="step-flow-info">
                                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-bottom: 4px;">
                                        <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0;">
                                            Hasil Rekomendasi
                                        </h3>
                                        <span style="font-size: 10.5px; font-weight: 700; padding: 2px 9px; border-radius: 9999px; background-color: #ecfdf5; color: #047857;">
                                            Analisis CF
                                        </span>
                                    </div>
                                    <p style="font-size: 12.5px; color: #475569; line-height: 1.55; margin: 0;">
                                        Cek grafik <em>Radar Chart</em>, 3 potensi tertinggi, dan daftar UKM dengan persentase kecocokan tertinggi.
                                    </p>
                                </div>
                                <a href="{{ route('talent.hasil') }}" class="step-flow-action" style="background-color: #ecfdf5; color: #059669;">
                                    <span>Lihat Hasil</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>

                        {{-- Langkah 5 --}}
                        <div class="timeline-item" data-step="4">
                            <div class="timeline-node">5</div>
                            <div class="step-flow-card">
                                <div class="step-flow-info">
                                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-bottom: 4px;">
                                        <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0;">
                                            Refleksi Diri
                                        </h3>
                                        <span style="font-size: 10.5px; font-weight: 700; padding: 2px 9px; border-radius: 9999px; background-color: #fffbeb; color: #b45309;">
                                            Penutup
                                        </span>
                                    </div>
                                    <p style="font-size: 12.5px; color: #475569; line-height: 1.55; margin: 0;">
                                        Jawab 10 pertanyaan refleksi pemaknaan bakat setelah memahami hasil rekomendasimu.
                                    </p>
                                </div>
                                <a href="{{ route('talent.refleksi') }}" class="step-flow-action" style="background-color: #fffbeb; color: #d97706;">
                                    <span>Isi Refleksi</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ================= 5. KERANGKA ILMIAH, BIOPSIKOSOSIAL-SPIRITUAL & 15 KOMPETENSI ================= --}}
                <div class="dash-card p-6 md:p-8">

                    {{-- Header Section 5 --}}
                    <div style="text-align: center; margin-bottom: 24px;">
                        {{-- <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 9999px; font-size: 11.5px; font-weight: 800; background-color: #eff6ff; color: #1d4ed8; border: 1px solid #dbeafe; margin-bottom: 10px;">
                            <i class="fas fa-layer-group"></i> Kerangka Ilmiah Sistem Pakar
                        </span> --}}
                        <h2 style="font-size: 25px; font-weight: 800; color: #1e3a8a; margin: 0 0 8px 0;">
                            Integrasi Biopsikososial-Spiritual, Certainty Factor &amp; 15 Kompetensi UNIDA Gontor
                        </h2>
                        <p style="font-size: 13.5px; color: #64748b; line-height: 1.65; max-width: 760px; margin: 0 auto;">
                            Pemetaan bakat dirancang secara holistik dengan memadukan kondisi internal mahasiswa, perhitungan kepastian pakar, serta standar kecakapan masa depan yang selaras dengan nilai kepesantrenan.
                        </p>
                    </div>

                    {{-- Lapisan 1: Alur Logika 3 Pilar Sistem (Kartu Menyatu Gaya 16Personalities) --}}
                    <div class="framework-flow-grid">
                        {{-- Pilar 1: Fondasi Input --}}
                        <div class="framework-col framework-col-green">
                            <div class="framework-col-head">
                                {{-- <span class="framework-step-label" style="color: #047857;">
                                    1. Input &amp; Filter (Fondasi)
                                </span> --}}
                                <h3 class="framework-col-title">
                                    Diagnosis Biopsikososial-Spiritual
                                </h3>
                                <svg class="framework-col-chevron" viewBox="0 0 100 16" preserveAspectRatio="none" aria-hidden="true">
                                    <polygon points="0,4 50,16 100,4 100,16 0,16" fill="#ffffff" />
                                </svg>
                            </div>
                            <div class="framework-col-body">
                                <p class="framework-col-desc">
                                    Berperan sebagai <strong>parameter diagnosis manusia secara utuh</strong> untuk membedah potensi alami (fitrah), kesiapan fisik, mental, interaksi sosial, serta nilai moral mahasiswa dari dalam diri.
                                </p>
                            </div>
                        </div>

                        {{-- Pilar 2: Mesin Penghitung --}}
                        <div class="framework-col framework-col-blue">
                            <div class="framework-col-head">
                                {{-- <span class="framework-step-label" style="color: #1d4ed8;">
                                    2. Mesin Penghitung (Proses)
                                </span> --}}
                                <h3 class="framework-col-title">
                                    Metode Certainty Factor
                                </h3>
                                <svg class="framework-col-chevron" viewBox="0 0 100 16" preserveAspectRatio="none" aria-hidden="true">
                                    <polygon points="0,4 50,16 100,4 100,16 0,16" fill="#ffffff" />
                                </svg>
                            </div>
                            <div class="framework-col-body">
                                <p class="framework-col-desc">
                                    Menggabungkan tingkat keyakinan jawabanmu pada setiap pernyataan dengan bobot standar pakar untuk menghasilkan <strong>persentase kecocokan</strong> yang terukur dan objektif.
                                </p>
                            </div>
                        </div>

                        {{-- Pilar 3: Output & Eksekusi --}}
                        <div class="framework-col framework-col-purple">
                            <div class="framework-col-head">
                                {{-- <span class="framework-step-label" style="color: #6d28d9;">
                                    3. Target &amp; Wadah Eksekusi
                                </span> --}}
                                <h3 class="framework-col-title">
                                    15 Kompetensi &amp; Rekomendasi UKM
                                </h3>
                                <svg class="framework-col-chevron" viewBox="0 0 100 16" preserveAspectRatio="none" aria-hidden="true">
                                    <polygon points="0,4 50,16 100,4 100,16 0,16" fill="#ffffff" />
                                </svg>
                            </div>
                            <div class="framework-col-body">
                                <p class="framework-col-desc">
                                    Menerjemahkan kecakapan abstrak pada <strong>15 kompetensi target</strong> ke dalam rekomendasi <strong>UKM konkret</strong> di UNIDA Gontor sebagai sarana latihan dan pengembangan diri nyata.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Lapisan 2: 4 Dimensi Biopsikososial-Spiritual (Gaya 16Personalities) --}}
                    <div class="bio-16p-wrapper">
                        {{-- Header Bar --}}
                        <div class="bio-16p-header">
                            <h3 style="font-size: 25px; font-weight: 800; color: #1e3a8a; margin: 0;">
                                Empat Dimensi Parameter Biopsikososial-Spiritual
                            </h3>
                            {{-- <span style="font-size: 12px; color: #64748b;">
                                Menjawab: <em>"Mahasiswa ini siap dan selaras di bidang apa?"</em>
                            </span> --}}
                        </div>

                        {{-- Area Utama 4 Dimensi --}}
                        <div class="bio-16p-stage">
                            {{-- Latar Belakang Geometris Pastel & Watermark Samar --}}
                            <div class="bio-16p-backdrop" aria-hidden="true">
                                <svg width="100%" height="100%" viewBox="0 0 1200 148" preserveAspectRatio="none">
                                    <polygon points="0,0 260,18 520,4 940,20 1200,2 1200,148 0,148" fill="#e9eef9" />
                                </svg>
                                <div class="bio-16p-watermark">HOLISTIK</div>
                            </div>

                            <div class="bio-dim-grid">
                                {{-- 1. Dimensi Biologis --}}
                                <div class="bio-dim-item">
                                    <div class="bio-dim-icon-wrap">
                                        <img
                                            src="{{ asset('img/bioo.png') }}"
                                            alt="Ikon Dimensi Biologis"
                                            class="bio-dim-icon-img"
                                            onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,' + encodeURIComponent(`<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 96 96'><circle cx='48' cy='48' r='36' fill='#FEE2E2'/><path d='M48 70C48 70 24 54.5 24 37.5C24 29.5 30.2 23.5 37.8 23.5C42.3 23.5 46.2 25.7 48 29.1C49.8 25.7 53.7 23.5 58.2 23.5C65.8 23.5 72 29.5 72 37.5C72 54.5 48 70 48 70Z' fill='#EF4444'/><path d='M32 45H41L44.5 37L49.5 53L53 45H64' stroke='#FFFFFF' stroke-width='3.2' stroke-linecap='round' stroke-linejoin='round' fill='none'/></svg>`);"
                                        >
                                        <span class="bio-dim-shadow"></span>
                                    </div>
                                    <div class="bio-dim-text">
                                        <h4 class="bio-dim-title" style="color: #dc2626;">Dimensi Biologis</h4>
                                        {{-- <span class="bio-dim-code">FISIK &bull; STAMINA</span> --}}
                                        <p class="bio-dim-desc">
                                            Mengukur kesiapan fisik, stamina, dan ketahanan tubuh—krusial untuk UKM dengan aktivitas fisik intensif seperti olahraga dan bela diri.
                                        </p>
                                    </div>
                                </div>

                                {{-- 2. Dimensi Psikologis --}}
                                <div class="bio-dim-item">
                                    <div class="bio-dim-icon-wrap">
                                        <img
                                            src="{{ asset('img/psiko.png') }}"
                                            alt="Ikon Dimensi Psikologis"
                                            class="bio-dim-icon-img"
                                            onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,' + encodeURIComponent(`<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 96 96'><circle cx='48' cy='48' r='36' fill='#DBEAFE'/><path d='M48 25C37.5 25 29 33.2 29 43.3C29 49.8 32.5 55.5 37.8 58.8V66C37.8 68.2 39.6 70 41.8 70H54.2C56.4 70 58.2 68.2 58.2 66V58.8C63.5 55.5 67 49.8 67 43.3C67 33.2 58.5 25 48 25Z' fill='#2563EB'/><path d='M41 74H55' stroke='#1D4ED8' stroke-width='3.5' stroke-linecap='round'/><path d='M48 34V47M42 41H54' stroke='#FFFFFF' stroke-width='3.2' stroke-linecap='round'/></svg>`);"
                                        >
                                        <span class="bio-dim-shadow"></span>
                                    </div>
                                    <div class="bio-dim-text">
                                        <h4 class="bio-dim-title" style="color: #d97706;">Dimensi Psikologis</h4>
                                        {{-- <span class="bio-dim-code">MINAT &bull; KOGNITIF</span> --}}
                                        <p class="bio-dim-desc">
                                            Menganalisis kecenderungan minat, pola pikir, kestabilan emosi, serta gaya belajar agar selaras dengan karakter mental mahasiswa.
                                        </p>
                                    </div>
                                </div>

                                {{-- 3. Dimensi Sosial --}}
                                <div class="bio-dim-item">
                                    <div class="bio-dim-icon-wrap">
                                        <img
                                            src="{{ asset('img/sos.png') }}"
                                            alt="Ikon Dimensi Sosial"
                                            class="bio-dim-icon-img"
                                            onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,' + encodeURIComponent(`<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 96 96'><circle cx='48' cy='48' r='36' fill='#FEF3C7'/><circle cx='37' cy='38' r='8' fill='#D97706'/><circle cx='59' cy='38' r='8' fill='#F59E0B'/><path d='M23 64C23 55.5 29.2 50 37 50C44.8 50 51 55.5 51 64' fill='#D97706'/><path d='M45 64C45 55.5 51.2 50 59 50C66.8 50 73 55.5 73 64' fill='#F59E0B'/></svg>`);"
                                        >
                                        <span class="bio-dim-shadow"></span>
                                    </div>
                                    <div class="bio-dim-text">
                                        <h4 class="bio-dim-title" style="color: #2563eb;">Dimensi Sosial</h4>
                                        {{-- <span class="bio-dim-code">INTERAKSI &bull; TIM</span> --}}
                                        <p class="bio-dim-desc">
                                            Mengevaluasi kemampuan berinteraksi, kerja sama tim (<em>teamwork</em>), jiwa kepemimpinan, dan adaptasi dalam berorganisasi maupun pengabdian.
                                        </p>
                                    </div>
                                </div>

                                {{-- 4. Dimensi Spiritual --}}
                                <div class="bio-dim-item">
                                    <div class="bio-dim-icon-wrap">
                                        <img
                                            src="{{ asset('img/spi.png') }}"
                                            alt="Ikon Dimensi Spiritual"
                                            class="bio-dim-icon-img"
                                            onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,' + encodeURIComponent(`<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 96 96'><circle cx='48' cy='48' r='36' fill='#D1FAE5'/><path d='M48 23C43 29 33 35 33 45H63C63 35 53 29 48 23Z' fill='#059669'/><rect x='31' y='47' width='34' height='22' rx='3' fill='#10B981'/><path d='M44 69V58C44 55.8 45.8 54 48 54C50.2 54 52 55.8 52 58V69H44Z' fill='#FFFFFF'/><circle cx='48' cy='19' r='2.5' fill='#059669'/></svg>`);"
                                        >
                                        <span class="bio-dim-shadow"></span>
                                    </div>
                                    <div class="bio-dim-text">
                                        <h4 class="bio-dim-title" style="color: #059669;">Dimensi Spiritual</h4>
                                        {{-- <span class="bio-dim-code">FITRAH &bull; MORAL</span> --}}
                                        <p class="bio-dim-desc">
                                            Menyelaraskan potensi bawaan (fitrah) dengan nilai moral serta etika kepesantrenan UNIDA Gontor agar prestasi tetap berlandaskan spiritualitas.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Lapisan 3: Mengapa 15 Kompetensi (Abstrak 16P + Watermark WHY? + Logo UNIDA Transparan + Karakter Muslim) --}}
                    <div class="why-15-banner">
                        {{-- Background Polos Abstrak Geometris --}}
                        <div class="why-15-bg" aria-hidden="true">
                            <svg width="100%" height="100%" viewBox="0 0 1200 320" preserveAspectRatio="none">
                                <polygon points="0,0 740,0 610,320 0,320" fill="#eef3fd" />
                                <polygon points="740,0 1200,0 1200,320 610,320" fill="#e4ecfb" />
                                <polygon points="0,235 460,265 890,220 1200,255 1200,320 0,320" fill="#dce6fa" opacity="0.65" />
                            </svg>
                        </div>

                        {{-- Watermark Tulisan "WHY?" --}}
                        <div class="why-15-watermark" aria-hidden="true">WHY?</div>

                        {{-- Logo UNIDA Transparan Besar (Simpan logo asli di public/img/logo-unida.png)
                        <img
                            src="{{ asset('img/logo-unida.png') }}"
                            alt=""
                            aria-hidden="true"
                            class="why-15-unida-logo"
                            onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,' + encodeURIComponent(`<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'><circle cx='100' cy='100' r='90' fill='none' stroke='#1E3A8A' stroke-width='8'/><circle cx='100' cy='100' r='74' fill='none' stroke='#1E3A8A' stroke-width='3' stroke-dasharray='8 6'/><path d='M100 36L116 68L152 73L126 98L132 134L100 117L68 134L74 98L48 73L84 68Z' fill='none' stroke='#1E3A8A' stroke-width='5'/><path d='M64 146Q100 162 136 146' fill='none' stroke='#1E3A8A' stroke-width='6' stroke-linecap='round'/></svg>`);"
                        > --}}

                        <div class="why-15-inner">
                            {{-- Sisi Kiri: Narasi --}}
                            <div class="why-15-narrative">
                                {{-- <span style="display: inline-block; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #2563eb; margin-bottom: 6px;">
                                    Standar Global &amp; Ekosistem Pondok
                                </span> --}}
                                <h3 style="font-size: 25px; font-weight: 800; color: #1e3a8a; margin: 0 0 12px 0;">
                                    Mengapa Harus 15 Kompetensi?
                                </h3>
                                <p style="font-size: 13.5px; color: #334155; line-height: 1.75; margin: 0 0 10px 0;">
                                    Ke-15 kompetensi ini berakar dari laporan <strong>World Economic Forum (WEF) – <em>The Future of Jobs Report 2020</em></strong> yang merumuskan 15 <em>soft skill</em> paling esensial untuk menghadapi tantangan masa depan.
                                </p>
                                <p style="font-size: 13.5px; color: #334155; line-height: 1.75; margin: 0;">
                                    <strong>UNIDA Gontor</strong> kemudian mengadaptasi dan mengembangkan ke-15 kompetensi global tersebut agar selaras dengan lingkungan pendidikan pesantren, sekaligus menjadikannya salah satu tolok ukur <strong>IPKs</strong> mahasiswa yang diwadahi melalui kegiatan <strong>UKM</strong>.
                                </p>
                            </div>

                            {{-- Sisi Kanan: Karakter Kartun Muslim (Simpan gambar PNG di public/img/why-muslim.png) --}}
                            <div class="why-15-char-stage">
                                <img
                                    src="{{ asset('img/why.png') }}"
                                    alt="Karakter Mahasiswa Muslim UNIDA Gontor"
                                    class="why-15-char-img"
                                    onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,' + encodeURIComponent(`<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 220 220'><defs><radialGradient id='skinW' cx='42%' cy='35%' r='60%'><stop offset='0%' stop-color='#FFF1E6'/><stop offset='100%' stop-color='#F5C4A7'/></radialGradient><linearGradient id='jasW' x1='0%' y1='0%' x2='100%' y2='100%'><stop offset='0%' stop-color='#1E3A8A'/><stop offset='100%' stop-color='#172554'/></linearGradient></defs><path d='M42 220 C48 158, 74 142, 110 142 C146 142, 172 158, 178 220 Z' fill='url(#jasW)'/><path d='M94 142 L110 178 L126 142 Z' fill='#FFFFFF'/><path d='M106 146 L114 146 L112 174 L108 174 Z' fill='#2563EB'/><ellipse cx='110' cy='96' rx='26' ry='30' fill='url(#skinW)'/><path d='M82 76 L138 76 L134 55 C122 48, 98 48, 86 55 Z' fill='#0F172A'/><circle cx='100' cy='94' r='3' fill='#0F172A'/><circle cx='120' cy='94' r='3' fill='#0F172A'/><path d='M102 108 Q110 115 118 108' stroke='#9A3412' stroke-width='2.6' fill='none' stroke-linecap='round'/><circle cx='168' cy='62' r='18' fill='#DBEAFE' stroke='#2563EB' stroke-width='2.5'/><text x='168' y='69' text-anchor='middle' font-family='sans-serif' font-weight='900' font-size='20' fill='#1D4ED8'>?</text></svg>`);"
                                >
                            </div>
                        </div>
                    </div>

                    {{-- Daftar 15 Kompetensi Dasar (Konsep Orbit Mengelilingi UNIDA Gontor) --}}
                    <div class="orbit-section-wrap">
                        <div class="orbit-header">
                            <h4 style="font-size: 25px; font-weight: 800; color: #1e3a8a; margin: 0 0 4px 0;">
                                Orbit 15 Ranah Kompetensi Dasar UNIDA Gontor
                            </h4>
                            {{-- <p style="font-size: 13px; color: #64748b; margin: 0;">
                                Arahkan kursor atau klik salah satu <em>bubble</em> kompetensi yang mengorbit untuk memperlambat putaran dan melihat penjelasannya.
                            </p> --}}
                        </div>

                        @php
                            $ring0Items = [
                                ['no' => '01', 'nama' => 'Seni & Estetika', 'icon' => 'fa-palette', 'bg' => '#fdf2f8', 'border' => '#f9a8d4', 'accent' => '#db2777', 'desc' => 'Kepekaan rasa keindahan, kreativitas visual, kaligrafi, musik, maupun seni pertunjukan.'],
                                ['no' => '02', 'nama' => 'Sosial & Pelayanan', 'icon' => 'fa-hands-helping', 'bg' => '#fff7ed', 'border' => '#fdba74', 'accent' => '#ea580c', 'desc' => 'Keikhlasan melayani sesama, kerja bakti, dan keaktifan dalam kegiatan kemasyarakatan.'],
                                ['no' => '03', 'nama' => 'Olahraga & Jasmani', 'icon' => 'fa-running', 'bg' => '#fef2f2', 'border' => '#fca5a5', 'accent' => '#dc2626', 'desc' => 'Kebugaran fisik, sportivitas, ketangkasan bela diri, dan permainan beregu.'],
                                ['no' => '04', 'nama' => 'Teknologi & Digital', 'icon' => 'fa-laptop-code', 'bg' => '#ecfeff', 'border' => '#67e8f9', 'accent' => '#0891b2', 'desc' => 'Penguasaan perangkat digital, pemrograman, multimedia, dan literasi teknologi.'],
                                ['no' => '05', 'nama' => 'Kepedulian Kemanusiaan', 'icon' => 'fa-heart', 'bg' => '#fff1f2', 'border' => '#fda4af', 'accent' => '#e11d48', 'desc' => 'Empati tinggi terhadap isu sosial, lingkungan, dan aksi relawan kemanusiaan.'],
                                ['no' => '06', 'nama' => 'Bisnis & Kewirausahaan', 'icon' => 'fa-store', 'bg' => '#f0fdfa', 'border' => '#5eead4', 'accent' => '#0d9488', 'desc' => 'Jiwa kemandirian ekonomi, membaca peluang usaha, dan pengelolaan unit bisnis.'],
                            ];

                            $ring1Items = [
                                ['no' => '07', 'nama' => 'Bahasa & Komunikasi', 'icon' => 'fa-comments', 'bg' => '#f0f9ff', 'border' => '#7dd3fc', 'accent' => '#0284c7', 'desc' => 'Kecakapan berbicara di depan publik, retorika, dan penguasaan bahasa asing.'],
                                ['no' => '08', 'nama' => 'Organisasi & Manajerial', 'icon' => 'fa-sitemap', 'bg' => '#f5f3ff', 'border' => '#c4b5fd', 'accent' => '#7c3aed', 'desc' => 'Perencanaan program kerja, tata kelola kegiatan, dan koordinasi sumber daya.'],
                                ['no' => '09', 'nama' => 'Negosiasi & Diplomasi', 'icon' => 'fa-handshake', 'bg' => '#f0fdf4', 'border' => '#86efac', 'accent' => '#16a34a', 'desc' => 'Kemampuan membangun relasi, musyawarah mufakat, dan penyelarasan kepentingan.'],
                                ['no' => '10', 'nama' => 'Inovasi & Teknokratik', 'icon' => 'fa-lightbulb', 'bg' => '#fefce8', 'border' => '#fde047', 'accent' => '#ca8a04', 'desc' => 'Gagasan pembaruan kreatif dan rekayasa solusi praktis berbasis ilmu terapan.'],
                                ['no' => '11', 'nama' => 'Penelitian & Keilmuan', 'icon' => 'fa-microscope', 'bg' => '#eef2ff', 'border' => '#a5b4fc', 'accent' => '#4338ca', 'desc' => 'Rasa ingin tahu ilmiah, penulisan karya tulis, observasi, dan riset sistematis.'],
                            ];

                            $ring2Items = [
                                ['no' => '12', 'nama' => 'Kepemimpinan', 'icon' => 'fa-crown', 'bg' => '#eff6ff', 'border' => '#93c5fd', 'accent' => '#2563eb', 'desc' => 'Kemampuan mengambil keputusan, mengarahkan tim, dan bertanggung jawab dalam organisasi.'],
                                ['no' => '13', 'nama' => 'Akademik & Intelektual', 'icon' => 'fa-graduation-cap', 'bg' => '#eef2ff', 'border' => '#a5b4fc', 'accent' => '#4f46e5', 'desc' => 'Ketajaman analisis keilmuan, nalar kritis, serta semangat belajar berkelanjutan.'],
                                ['no' => '14', 'nama' => 'Spiritual & Dakwah', 'icon' => 'fa-mosque', 'bg' => '#ecfdf5', 'border' => '#6ee7b7', 'accent' => '#059669', 'desc' => 'Penghayatan nilai keislaman, akhlak pesantren, serta syiar dakwah yang menyejukkan.'],
                                ['no' => '15', 'nama' => 'Mandiri & Ketahanan Diri', 'icon' => 'fa-shield-alt', 'bg' => '#fffbeb', 'border' => '#fcd34d', 'accent' => '#d97706', 'desc' => 'Kemandirian hidup berasrama, ketangguhan mental, dan manajemen diri.'],
                            ];
                        @endphp

                        <div class="orbit" id="kompetensiOrbit">
                            <ul class="orbit-wrap">
                                {{-- Pusat Orbit: Logo UNIDA Gontor --}}
                                <li class="orbit-center" title="Pusat Kompetensi UNIDA Gontor">
                                    <img
                                        src="{{ asset('img/logo-unida.png') }}"
                                        alt="Logo UNIDA Gontor"
                                        class="orbit-center__logo"
                                        onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,' + encodeURIComponent(`<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 120 120'><circle cx='60' cy='60' r='52' fill='#EFF6FF' stroke='#1E3A8A' stroke-width='5'/><circle cx='60' cy='60' r='42' fill='none' stroke='#2563EB' stroke-width='2' stroke-dasharray='5 4'/><path d='M60 24L70 44L92 47L76 62L80 84L60 73L40 84L44 62L28 47L50 44Z' fill='#2563EB' opacity='0.85'/></svg>`);"
                                    >
                                    <span class="orbit-center__text">UNIDA GONTOR</span>
                                </li>

                                {{-- Ring 0 (Terluar - 6 Kompetensi) --}}
                                <li>
                                    <ul class="ring-0">
                                        @foreach ($ring0Items as $item)
                                            <li>
                                                <div
                                                    class="orbit-node"
                                                    data-no="{{ $item['no'] }}"
                                                    data-nama="{{ $item['nama'] }}"
                                                    data-desc="{{ $item['desc'] }}"
                                                    data-accent="{{ $item['accent'] }}"
                                                    style="--bg-soft: {{ $item['bg'] }}; --ring-border: {{ $item['border'] }}; --accent: {{ $item['accent'] }};"
                                                >
                                                    <i class="orbit-icon fas {{ $item['icon'] }}"></i>
                                                    <span class="orbit-pill">
                                                        <strong style="color: {{ $item['accent'] }};">{{ $item['no'] }}</strong> &bull; {{ $item['nama'] }}
                                                    </span>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>

                                {{-- Ring 1 (Tengah - 5 Kompetensi) --}}
                                <li>
                                    <ul class="ring-1">
                                        @foreach ($ring1Items as $item)
                                            <li>
                                                <div
                                                    class="orbit-node"
                                                    data-no="{{ $item['no'] }}"
                                                    data-nama="{{ $item['nama'] }}"
                                                    data-desc="{{ $item['desc'] }}"
                                                    data-accent="{{ $item['accent'] }}"
                                                    style="--bg-soft: {{ $item['bg'] }}; --ring-border: {{ $item['border'] }}; --accent: {{ $item['accent'] }};"
                                                >
                                                    <i class="orbit-icon fas {{ $item['icon'] }}"></i>
                                                    <span class="orbit-pill">
                                                        <strong style="color: {{ $item['accent'] }};">{{ $item['no'] }}</strong> &bull; {{ $item['nama'] }}
                                                    </span>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>

                                {{-- Ring 2 (Terdalam - 4 Kompetensi) --}}
                                <li>
                                    <ul class="ring-2">
                                        @foreach ($ring2Items as $idx => $item)
                                            <li>
                                                <div
                                                    class="orbit-node {{ $idx === 0 ? 'is-selected' : '' }}"
                                                    data-no="{{ $item['no'] }}"
                                                    data-nama="{{ $item['nama'] }}"
                                                    data-desc="{{ $item['desc'] }}"
                                                    data-accent="{{ $item['accent'] }}"
                                                    style="--bg-soft: {{ $item['bg'] }}; --ring-border: {{ $item['border'] }}; --accent: {{ $item['accent'] }};"
                                                >
                                                    <i class="orbit-icon fas {{ $item['icon'] }}"></i>
                                                    <span class="orbit-pill">
                                                        <strong style="color: {{ $item['accent'] }};">{{ $item['no'] }}</strong> &bull; {{ $item['nama'] }}
                                                    </span>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                            </ul>
                        </div>

                        {{-- Panel Info Detail Saat Bubble Disorot / Diklik --}}
                        <div class="orbit-spotlight-bar" id="orbitSpotlightBar">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <span id="orbitSpotBadge" style="padding: 5px 12px; border-radius: 9999px; background-color: #2563eb; color: #ffffff; font-size: 11.5px; font-weight: 800;">
                                    KOMPETENSI 12
                                </span>
                                <strong id="orbitSpotTitle" style="font-size: 14.5px; color: #0f172a;">
                                    Kepemimpinan
                                </strong>
                            </div>
                            <p id="orbitSpotDesc" style="font-size: 13px; color: #475569; margin: 0; flex: 1 1 320px;">
                                Kemampuan mengambil keputusan, mengarahkan tim, dan bertanggung jawab dalam organisasi.
                            </p>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>    

    <script>
        document.querySelectorAll('.tips-card').forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                const rotateX = ((y / rect.height) - 0.5) * -14;
                const rotateY = ((x / rect.width) - 0.5) * 14;

                card.style.setProperty('--gx', `${(x / rect.width) * 100}%`);
                card.style.setProperty('--gy', `${(y / rect.height) * 100}%`);
                card.style.transform = `translateY(-6px) rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg)`;
            });

            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
            });
        });
        // Progress Timeline: Hover Blur Sibling & Sequential Auto-Scroll
        const timelineList = document.getElementById('talentTimeline');
        const timelineFill = document.getElementById('timelineProgressFill');

        if (timelineList) {
            const items = Array.from(timelineList.querySelectorAll('.timeline-item'));

            const setActiveStep = (activeIndex) => {
                items.forEach((item, idx) => {
                    item.classList.toggle('is-completed', idx < activeIndex);
                    item.classList.toggle('is-active', idx === activeIndex);
                });

                if (timelineFill && items.length > 1) {
                    const percent = (activeIndex / (items.length - 1)) * 100;
                    timelineFill.style.height = `${percent}%`;
                }
            };

            items.forEach((item, index) => {
                // Efek fokus hover: kartu yang disorot tajam, yang lain blur
                item.addEventListener('mouseenter', () => {
                    timelineList.classList.add('has-hovered');
                    item.classList.add('is-hovered');
                });

                item.addEventListener('mouseleave', () => {
                    item.classList.remove('is-hovered');
                    if (!timelineList.querySelector('.timeline-item.is-hovered')) {
                        timelineList.classList.remove('has-hovered');
                    }
                });

                // Klik pada area kartu -> aktifkan langkah berikutnya + auto-scroll mulus berurutan
                item.addEventListener('click', (e) => {
                    // Jika tombol link aksi di kanan diklik, biarkan langsung membuka halamannya
                    if (e.target.closest('a.step-flow-action')) return;

                    const nextIndex = index + 1;
                    if (nextIndex < items.length) {
                        setActiveStep(nextIndex);
                        items[nextIndex].scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    } else {
                        // Jika sudah di langkah terakhir (5), tandai selesai & kembali fokus ke langkah 1
                        setActiveStep(0);
                        items[0].scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }
                });
            });
        }
      // Interaksi Spotlight & Perlambatan Halus Orbit 15 Kompetensi
        const orbitContainer = document.getElementById('kompetensiOrbit');
        const orbitNodes = document.querySelectorAll('.orbit-node');
        const spotBadge = document.getElementById('orbitSpotBadge');
        const spotTitle = document.getElementById('orbitSpotTitle');
        const spotDesc = document.getElementById('orbitSpotDesc');

        if (orbitContainer && orbitNodes.length) {
            let currentRate = 1;
            let targetRate = 1;

            const animateOrbitSpeed = () => {
                if (Math.abs(targetRate - currentRate) > 0.005) {
                    currentRate += (targetRate - currentRate) * 0.08;
                    orbitContainer.getAnimations({ subtree: true }).forEach(anim => {
                        anim.playbackRate = currentRate;
                    });
                }
                requestAnimationFrame(animateOrbitSpeed);
            };
            requestAnimationFrame(animateOrbitSpeed);

            const updateSpotlight = (node) => {
                orbitNodes.forEach(n => n.classList.remove('is-selected'));
                node.classList.add('is-selected');

                if (spotBadge && spotTitle && spotDesc) {
                    spotBadge.textContent = `KOMPETENSI ${node.dataset.no}`;
                    spotBadge.style.backgroundColor = node.dataset.accent || '#2563eb';
                    spotTitle.textContent = node.dataset.nama;
                    spotDesc.textContent = node.dataset.desc;
                }
            };

            orbitNodes.forEach(node => {
                node.addEventListener('mouseenter', () => {
                    targetRate = 0.25; // Melambat lembut (tidak berhenti total)
                    updateSpotlight(node);
                });
                node.addEventListener('mouseleave', () => {
                    targetRate = 1; // Kembali normal
                });
                node.addEventListener('click', () => updateSpotlight(node));
            });
        }
    </script>
</x-layouts.app>