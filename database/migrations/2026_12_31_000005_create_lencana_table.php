<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lencana', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 50)->unique();
            $table->string('nama');
            $table->string('deskripsi');
            $table->string('ikon', 16)->default('★');
            $table->string('jenis_syarat', 30); // stars, membaca, menulis, game, all_modules
            $table->unsignedInteger('nilai_syarat')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lencana');
    }
};
