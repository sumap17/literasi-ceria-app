<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ModeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ParentReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TeacherAuthController;
use App\Http\Controllers\TeacherDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Web Literasi Ceria (Sesuai PRD & Mockup Figma LC 11/12/03)
|--------------------------------------------------------------------------
| - Siswa SD (Kelas 1–6) langsung mengakses seluruh pembelajaran TANPA login.
| - Orang Tua mengakses laporan perkembangan secara View-Only via token kelas.
| - Guru memiliki modul autentikasi lengkap (Login & Register) + Dashboard CRUD.
*/

// Beranda & Dual Mode (Dinamis dari MySQL)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/mode-kelas', [ModeController::class, 'kelas'])->name('mode.kelas');
Route::get('/mode-bebas', [ModeController::class, 'bebas'])->name('mode.bebas');

// 3 Modul Utama Interaktif (Dinamis + Filter + REST API + TTS/STT)
Route::get('/membaca', [ActivityController::class, 'membaca'])->name('aktivitas.membaca');
Route::get('/menulis', [ActivityController::class, 'menulis'])->name('aktivitas.menulis');
Route::get('/game', [ActivityController::class, 'game'])->name('aktivitas.game');

// Prestasi (+ Papan Peringkat Kelas), Laporan, Notifikasi, Pengaturan, & Akses Orang Tua (View-Only)
Route::get('/prestasi', [ActivityController::class, 'prestasi'])->name('prestasi');
Route::get('/laporan', [ActivityController::class, 'laporan'])->name('laporan');
Route::get('/pengaturan', [SettingsController::class, 'index'])->name('pengaturan');
Route::get('/orang-tua/{token}', [ParentReportController::class, 'show'])->name('orangtua.laporan');

Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifikasi.index');
Route::post('/notifikasi/{notification}/baca', [NotificationController::class, 'markRead'])->name('notifikasi.read');
Route::post('/notifikasi/baca-semua', [NotificationController::class, 'markAllRead'])->name('notifikasi.read_all');

// Portal Autentikasi Khusus Guru (Login & Register)
Route::get('/guru/masuk', [TeacherAuthController::class, 'showLogin'])->name('guru.login');
Route::post('/guru/masuk', [TeacherAuthController::class, 'login'])->name('guru.login.submit');
Route::get('/guru/daftar', [TeacherAuthController::class, 'showRegister'])->name('guru.register');
Route::post('/guru/daftar', [TeacherAuthController::class, 'register'])->name('guru.register.submit');

// Dashboard & CRUD Khusus Guru (Dilindungi middleware auth)
Route::middleware('auth')->group(function () {
    Route::get('/guru/dashboard', [TeacherDashboardController::class, 'index'])->name('guru.dashboard');
    Route::post('/guru/keluar', [TeacherAuthController::class, 'logout'])->name('guru.logout');

    Route::post('/guru/tugas', [TeacherDashboardController::class, 'storeAssignment'])->name('guru.tugas.store');
    Route::delete('/guru/tugas/{assignment}', [TeacherDashboardController::class, 'destroyAssignment'])->name('guru.tugas.destroy');
    Route::post('/guru/tugas/{assignment}/ingatkan', [TeacherDashboardController::class, 'sendReminder'])->name('guru.tugas.remind');

    Route::post('/guru/materi', [TeacherDashboardController::class, 'storeMaterial'])->name('guru.materi.store');
    Route::delete('/guru/materi/{material}', [TeacherDashboardController::class, 'destroyMaterial'])->name('guru.materi.destroy');
});
