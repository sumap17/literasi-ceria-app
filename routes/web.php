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

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/mode-kelas', [ModeController::class, 'kelas'])->name('mode.kelas');
Route::get('/mode-bebas', [ModeController::class, 'bebas'])->name('mode.bebas');

Route::get('/membaca', [ActivityController::class, 'membaca'])->name('aktivitas.membaca');
Route::get('/menulis', [ActivityController::class, 'menulis'])->name('aktivitas.menulis');
Route::get('/game', [ActivityController::class, 'game'])->name('aktivitas.game');

Route::get('/prestasi', [ActivityController::class, 'prestasi'])->name('prestasi');
Route::get('/laporan', [ActivityController::class, 'laporan'])->name('laporan');
Route::get('/pengaturan', [SettingsController::class, 'index'])->name('pengaturan');
Route::get('/orang-tua/{token}', [ParentReportController::class, 'show'])->name('orangtua.laporan');

Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifikasi.index');
Route::post('/notifikasi/{notification}/baca', [NotificationController::class, 'markRead'])->name('notifikasi.read');
Route::post('/notifikasi/baca-semua', [NotificationController::class, 'markAllRead'])->name('notifikasi.read_all');

Route::get('/guru/masuk', [TeacherAuthController::class, 'showLogin'])->name('guru.login');
Route::post('/guru/masuk', [TeacherAuthController::class, 'login'])->name('guru.login.submit');
Route::get('/guru/daftar', [TeacherAuthController::class, 'showRegister'])->name('guru.register');
Route::post('/guru/daftar', [TeacherAuthController::class, 'register'])->name('guru.register.submit');

Route::middleware('auth')->group(function () {
    Route::get('/guru/dashboard', [TeacherDashboardController::class, 'index'])->name('guru.dashboard');
    Route::post('/guru/keluar', [TeacherAuthController::class, 'logout'])->name('guru.logout');

    Route::post('/guru/tugas', [TeacherDashboardController::class, 'storeAssignment'])->name('guru.tugas.store');
    Route::delete('/guru/tugas/{assignment}', [TeacherDashboardController::class, 'destroyAssignment'])->name('guru.tugas.destroy');
    Route::post('/guru/tugas/{assignment}/ingatkan', [TeacherDashboardController::class, 'sendReminder'])->name('guru.tugas.remind');

    Route::post('/guru/materi', [TeacherDashboardController::class, 'storeMaterial'])->name('guru.materi.store');
    Route::delete('/guru/materi/{material}', [TeacherDashboardController::class, 'destroyMaterial'])->name('guru.materi.destroy');
});
