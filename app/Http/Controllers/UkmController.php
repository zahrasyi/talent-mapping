<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class UkmController extends Controller
{
    public function index()
    {
        $mapKompetensi = [
            'h01' => 'Bakat Kepemimpinan',
            'h02' => 'Bakat Akademik & Intelektual',
            'h03' => 'Bakat Seni & Estetika',
            'h04' => 'Bakat Bahasa & Komunikasi',
            'h05' => 'Bakat Organisasi & Manajerial',
            'h06' => 'Bakat Sosial & Pelayanan',
            'h07' => 'Bakat Olahraga & Kesehatan Jasmani',
            'h08' => 'Bakat Teknologi & Digital',
            'h09' => 'Bakat Negosiasi & Diplomasi',
            'h10' => 'Bakat Spiritual & Dakwah',
            'h11' => 'Bakat Inovasi & Teknokratik',
            'h12' => 'Bakat Penelitian & Keilmuan',
            'h13' => 'Bakat Kepedulian Sosial & Kemanusiaan',
            'h14' => 'Bakat Bisnis & Kewirausahaan',
            'h15' => 'Bakat Mandiri & Ketahanan Diri',
        ];

        // Sesuaikan 'ukms' dengan nama tabel UKM di database kamu
        $semuaUkm = DB::table('ukms')->orderBy('nama_ukm', 'asc')->get()->map(function ($ukm) use ($mapKompetensi) {
            $bakatList = [];

            foreach ($mapKompetensi as $kode => $namaBakat) {
                $bobot = floatval($ukm->$kode ?? 0);
                if ($bobot > 0) {
                    $bakatList[] = [
                        'nama' => $namaBakat,
                        'bobot' => $bobot,
                    ];
                }
            }

            // Urutkan otomatis dari kecocokan bobot tertinggi (1 -> 0.8 -> 0.5)
            usort($bakatList, fn($a, $b) => $b['bobot'] <=> $a['bobot']);

            $ukm->bakat_relevan = array_column($bakatList, 'nama');
            return $ukm;
        });

        $ukmPutri = $semuaUkm->filter(function ($item) {
            return str_contains(strtoupper($item->kategori ?? ''), 'PUTRI');
        });

        $ukmPutra = $semuaUkm->filter(function ($item) {
            return str_contains(strtoupper($item->kategori ?? ''), 'PUTRA');
        });

        return view('bakat.ukm.index', compact('ukmPutri', 'ukmPutra'));
    }
}