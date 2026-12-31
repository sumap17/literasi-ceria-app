<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedTinyInteger('grade_level')->default(1);
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('target_letters', 60)->nullable();
            $table->string('module_type', 30)->default('semua'); // membaca, menulis, game, semua
            $table->unsignedTinyInteger('target_count')->default(3);
            $table->unsignedTinyInteger('completed_count')->default(0);
            $table->date('due_date')->nullable();
            $table->string('status', 20)->default('aktif'); // aktif, selesai
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
