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
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['client_id']);
            $table->dropForeign(['master_id']);
            $table->dropForeign(['service_id']);

            $table->dropColumn(['client_id', 'master_id', 'service_id', 'status']);
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->foreignId('client_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('master_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('service_id')->constrained('services')->restrictOnDelete();
            

            $table->string('status')->default('pending');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['client_id']);
            $table->dropForeign(['master_id']);
            $table->dropForeign(['service_id']);

            $table->dropColumn(['client_id', 'master_id', 'service_id', 'status']);

            // Восстанавливаем старые колонки (если нужно, можно указать типы и ограничения)

            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('master_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending');
        });
    }
};
