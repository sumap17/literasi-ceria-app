<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_latihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('materi_belajar_id')->nullable()->constrained('materi_belajar')->nullOnDelete();
            $table->foreignId('tugas_kelas_id')->nullable()->constrained('tugas_kelas')->nullOnDelete();
            $table->string('mode_belajar', 20)->default('bebas');
            $table->unsignedTinyInteger('tingkat_kelas')->default(1)->index();
            $table->string('jenis_modul', 20)->index();
            $table->string('jenis_game', 40)->nullable();
            $table->string('nilai_target');
            $table->string('jawaban_siswa')->nullable();
            $table->decimal('skor_kepercayaan', 5, 2)->nullable();
            $table->boolean('apakah_benar')->default(false)->index();
            $table->unsignedTinyInteger('bintang_didapat')->default(0);
            $table->string('pesan_umpan_balik')->nullable();
            $table->timestamp('waktu_latihan')->useCurrent()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_latihan');
    }
};
