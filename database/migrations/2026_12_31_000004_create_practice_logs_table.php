<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learning_material_id')->nullable()->constrained('learning_materials')->nullOnDelete();
            $table->foreignId('assignment_id')->nullable()->constrained('assignments')->nullOnDelete();
            $table->string('mode', 20)->default('bebas'); // kelas, bebas
            $table->unsignedTinyInteger('grade_level')->default(1);
            $table->string('module_type', 30); // membaca, menulis, game
            $table->string('game_type', 40)->nullable(); // tangkap_huruf, susun_kata, pasangkan, tebak_awal
            $table->string('target_value', 120);
            $table->string('submitted_value', 120)->nullable();
            $table->boolean('is_correct')->default(true);
            $table->unsignedTinyInteger('stars_earned')->default(1);
            $table->string('feedback_message');
            $table->timestamp('practiced_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_logs');
    }
};
