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
        Schema::create('service_difficulties', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 20)->unique();        // 'easy', 'medium', 'hard'
            $table->string('label');                      // 'Для здоровья', 'Курс из 5 сеансов'
            $table->string('icon');                       // 'bi bi-check-circle'
            $table->string('css_class', 20);             // 'easy', 'medium', 'hard'
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_difficulties');
    }
};
