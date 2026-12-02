<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CaseStudyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ServiceHomeController;
use App\Http\Controllers\TalentController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UkmController;

/*
|--------------------------------------------------------------------------
| Public / Landing Page (Dipertahankan sementara)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('home.index');
})->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/about/{user}', [AboutController::class, 'show'])->name('about.show');
Route::get('/case-studies', [CaseStudyController::class, 'index'])->name('case-studies');
Route::get('/case-studies/{id}', [CaseStudyController::class, 'show'])->name('case-studies.show');
Route::get('/services', [ServiceHomeController::class, 'index'])->name('services');
Route::get('/services/{slug}', [ServiceHomeController::class, 'show'])->name('services.show');

/*
|--------------------------------------------------------------------------
| Authentication (Guest & Auth)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register.show');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');

    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Authenticated User Routes (Standalone Talent Mapping)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Dashboard Perkenalan (Onboarding)
    Route::get('/dashboard', [DashboardController::class, 'userDashboard'])->name('dashboard');
    Route::get('/dashboard/user', [DashboardController::class, 'userDashboard'])->name('dashboard.userDashboard');
    Route::get('/dashboard/user/chart-data', [DashboardController::class, 'userChartDashboard'])->name('dashboard.userChartDashboard');

    // Profile Mahasiswa
    Route::get('/profile', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/account', [UserProfileController::class, 'updateAccount'])->name('profile.update.account');

    // Modul Utama: Talent Mapping (Asesmen, Rekomendasi, Refleksi, History)
    Route::prefix('talent')->name('talent.')->group(function () {
        // 1. Penelusuran Bakat (Search Stage)
        Route::get('/search-stage', [TalentController::class, 'searchStage'])->name('search');
        Route::post('/save', [TalentController::class, 'saveStage'])->name('save');
        Route::get('/hasil', [TalentController::class, 'hasil'])->name('hasil');
        Route::post('/export-pdf/{id}', [TalentController::class, 'exportPdf'])->name('cetak_pdf_hasil');

        // 2. Pengembangan Bakat (Development / Aptitude Stage)
        Route::get('/development-stage', [TalentController::class, 'aptitudeStage'])->name('development');
        Route::post('/development-stage/save', [TalentController::class, 'saveAptitudePage'])->name('pengembangan.save');
        Route::get('/development-stage/hasil', [TalentController::class, 'hasilAptitude'])->name('pengembangan.hasil');
        Route::post('/export-pdf-aptitude/{id}', [TalentController::class, 'exportPdfAptitude'])->name('cetak_pdf_aptitude');

        // 3. Portofolio
        Route::get('/portofolio', [TalentController::class, 'portofolioStage'])->name('portofolio');
        Route::post('/portofolio/save', [TalentController::class, 'savePortofolioPage'])->name('portofolio.save');
        Route::get('/portofolio/hasil', [TalentController::class, 'hasilPortofolio'])->name('portofolio.hasil');

        // 4. Refleksi Diri
        Route::get('/refleksi', [TalentController::class, 'refleksi'])->name('refleksi');
        Route::post('/hitung-refleksi', [TalentController::class, 'hitungRefleksi'])->name('refleksi.hitung');
        Route::get('/hasil-refleksi', [TalentController::class, 'hasilRefleksi'])->name('refleksi.hasil');

        // 5. History Pengisian
        Route::get('/history', [TalentController::class, 'history'])->name('history');
        Route::get('/history/penelusuran', [TalentController::class, 'historyPenelusuran'])->name('history.penelusuran');
        Route::get('/history/refleksi', [TalentController::class, 'historyRefleksi'])->name('history.refleksi');
        Route::get('/history/pengembangan', [TalentController::class, 'historyPengembangan'])->name('history.pengembangan');
        Route::get('/history/portofolio', [TalentController::class, 'historyPortofolio'])->name('history.portofolio');

    });
    Route::get('/ukm', [UkmController::class, 'index'])->name('ukm.index');
});