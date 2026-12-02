<?php

namespace App\Http\Controllers;

use App\Models\TalentReflection;
use App\Models\TalentResult;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function userDashboard()
    {
        $userId = Auth::id();

        // Ambil hasil asesmen bakat terakhir (kecualikan baris 'Selesai Refleksi')
        $latestResult = TalentResult::where('user_id', $userId)
            ->where(function ($query) {
                $query->whereNull('kategori_dominan')
                      ->orWhere('kategori_dominan', '!=', 'Selesai Refleksi');
            })
            ->latest()
            ->first();

        // Hitung total pengisian asesmen bakat (non-refleksi)
        $totalAsesmen = TalentResult::where('user_id', $userId)
            ->where(function ($query) {
                $query->whereNull('kategori_dominan')
                      ->orWhere('kategori_dominan', '!=', 'Selesai Refleksi');
            })
            ->count();

        // Hitung total catatan refleksi dari TalentResult ('Selesai Refleksi') + TalentReflection
        $refleksiDariResult = TalentResult::where('user_id', $userId)
            ->where('kategori_dominan', 'Selesai Refleksi')
            ->count();
        $refleksiDariTabel = TalentReflection::where('user_id', $userId)->count();
        $totalRefleksi = $refleksiDariResult + $refleksiDariTabel;

        // Hitung total UKM aktif dari tabel ukms
        try {
            $totalUkm = DB::table('ukms')->count();
        } catch (\Exception $e) {
            $totalUkm = 0;
        }

        return view('dashboard.user-dashboard', compact(
            'latestResult',
            'totalAsesmen',
            'totalRefleksi',
            'totalUkm'
        ));
    }
}