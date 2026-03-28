<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('difficulty_id')->constrained('service_difficulties')->cascadeOnDelete();
            $table->string('name');                          // 'Коррекция фигуры'
            $table->string('icon');                          // 'bi bi-heart-pulse'
            $table->text('description');
            $table->unsignedSmallInteger('duration');        // 120 (минуты)
            $table->unsignedInteger('price');               // 4500 (в копейках лучше!)
            $table->unsignedInteger('original_price')->nullable(); // 5000
            $table->boolean('is_active')->default(true);
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
