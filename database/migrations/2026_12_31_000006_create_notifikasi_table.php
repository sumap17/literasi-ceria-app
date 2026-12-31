<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tugas_kelas_id')->nullable()->constrained('tugas_kelas')->cascadeOnDelete();
            $table->string('penerima', 20)->default('semua'); // siswa, guru, orang_tua, semua
            $table->string('jenis', 30)->default('tugas_baru'); // tugas_baru, pengingat, terlambat, prestasi
            $table->string('judul');
            $table->string('pesan');
            $table->boolean('sudah_dibaca')->default(false)->index();
            $table->boolean('terkirim_fcm')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};
