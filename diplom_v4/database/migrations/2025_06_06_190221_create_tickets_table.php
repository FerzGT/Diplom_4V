<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Запуск миграции.
     */
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            // Связь с сеансом
            $table->foreignId('screening_id')->constrained()->onDelete('cascade');

            // Связь с местом
            $table->foreignId('seat_id')->constrained()->onDelete('cascade');

            // Уникальный QR-код билета
            $table->string('qr_code')->unique();

            $table->timestamps();

            // Защита от бронирования одного места дважды на один сеанс
            $table->unique(['screening_id', 'seat_id']);
        });
    }

    /**
     * Откат миграции.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};