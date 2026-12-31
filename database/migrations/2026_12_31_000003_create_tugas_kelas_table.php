<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tugas_kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->nullOnDelete();
            $table->foreignId('guru_id')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->unsignedTinyInteger('tingkat_kelas')->default(1)->index();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('huruf_target', 60)->nullable();
            $table->string('jenis_modul', 30)->default('semua'); // semua, membaca, menulis, game
            $table->unsignedTinyInteger('jumlah_target')->default(3);
            $table->unsignedTinyInteger('jumlah_selesai')->default(0);
            $table->date('batas_waktu')->nullable();
            $table->string('status', 25)->default('belum_dikerjakan')->index(); // belum_dikerjakan, selesai, terlambat
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tugas_kelas');
    }
};
