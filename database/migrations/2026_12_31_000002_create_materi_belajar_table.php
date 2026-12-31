<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materi_belajar', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('tingkat_kelas')->default(1)->index();
            $table->string('kategori', 30)->default('huruf')->index(); // huruf, suku_kata, kata, kalimat
            $table->string('huruf', 5)->index();
            $table->string('judul');
            $table->string('teks_materi');
            $table->string('cara_baca')->nullable();
            $table->text('contoh_kalimat')->nullable();
            $table->unsignedSmallInteger('urutan')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materi_belajar');
    }
};
