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
        Schema::create('reservations', function (Blueprint $table): void {
            $table->id();
            $table->string('folio')->unique();
            $table->foreignId('user_id')->constrained();
            $table->string('candidate_name');
            $table->foreignId('resource_id')->constrained();
            $table->foreignId('slot_id')->constrained('time_slots');
            $table->string('status', 20)->default('activa');
            $table->string('receipt_key')->nullable();
            // Solo puede contener el id de la franja mientras la reserva está activa.
            // El índice único permite muchos NULL (reservas canceladas) pero nunca dos activas.
            $table->foreignId('active_slot_id')->nullable()->unique()->constrained('time_slots');
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['resource_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
