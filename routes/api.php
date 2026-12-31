<?php

use App\Http\Controllers\Api\AssignmentApiController;
use App\Http\Controllers\Api\HandwritingApiController;
use App\Http\Controllers\Api\MaterialApiController;
use App\Http\Controllers\Api\NotificationApiController;
use App\Http\Controllers\Api\PracticeApiController;
use App\Http\Controllers\Api\ReportApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| REST API Literasi Ceria (Sesi 7, 11, 12, 13)
|--------------------------------------------------------------------------
| Menyediakan data dinamis dari MySQL & integrasi OpenCV + Vision Transformer (ViT).
*/

Route::get('/materi', [MaterialApiController::class, 'index'])->name('api.materi.index');
Route::get('/materi/{material}', [MaterialApiController::class, 'show'])->name('api.materi.show');

Route::get('/tugas', [AssignmentApiController::class, 'index'])->name('api.tugas.index');

Route::post('/latihan', [PracticeApiController::class, 'store'])->name('api.latihan.store');
Route::post('/menulis/prediksi', [HandwritingApiController::class, 'predict'])->name('api.menulis.prediksi');
Route::get('/laporan', [ReportApiController::class, 'summary'])->name('api.laporan.summary');

Route::get('/notifikasi', [NotificationApiController::class, 'index'])->name('api.notifikasi.index');
Route::patch('/notifikasi/{notification}/baca', [NotificationApiController::class, 'markAsRead'])->name('api.notifikasi.read');
Route::patch('/notifikasi/baca-semua', [NotificationApiController::class, 'markAllAsRead'])->name('api.notifikasi.read_all');

Route::get('/ai/status', [HandwritingApiController::class, 'status'])->name('api.ai.status');
