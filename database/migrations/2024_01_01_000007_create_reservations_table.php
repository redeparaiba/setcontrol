<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('reservable_type', 100);
            $table->unsignedBigInteger('reservable_id');
            $table->string('department', 255)->nullable();
            $table->text('purpose')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->enum('status', ['pending', 'confirmed', 'in_use', 'completed', 'cancelled'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('user_id');
            $table->index(['reservable_type', 'reservable_id']);
            $table->index(['start_date', 'end_date']);
            $table->index('deleted_at');

            // Índice composto para otimizar checkAvailability() e consultas de conflito
            $table->index(
                ['reservable_type', 'reservable_id', 'status', 'start_date', 'end_date'],
                'reservations_availability_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
