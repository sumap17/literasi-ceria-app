<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_materials', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('grade_level')->default(1);
            $table->string('category', 30); // huruf, suku_kata, kata, kalimat
            $table->string('letter', 4)->index();
            $table->string('title');
            $table->string('content_text');
            $table->string('phonetic_hint')->nullable();
            $table->string('example_sentence')->nullable();
            $table->unsignedSmallInteger('order_index')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_materials');
    }
};
