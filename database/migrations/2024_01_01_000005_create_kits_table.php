<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kits', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191);
            $table->string('color', 50)->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['available', 'reserved', 'in_use', 'maintenance', 'unavailable'])->default('available');
            $table->boolean('return_same_day')->default(true);
            $table->string('photo', 255)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('status');
            $table->index('name');
            $table->index('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kits');
    }
};
