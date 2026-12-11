<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name', 191);
            $table->text('description')->nullable();
            $table->string('serial_number', 100)->nullable();
            $table->string('brand', 100)->nullable();
            $table->string('model', 100)->nullable();
            $table->enum('status', ['available', 'reserved', 'in_use', 'maintenance', 'unavailable'])->default('available');
            $table->integer('quantity')->default(1);
            $table->integer('min_quantity')->default(0);
            $table->boolean('is_consumable')->default(false);
            $table->string('photo', 255)->nullable();
            $table->text('notes')->nullable();
            $table->date('acquisition_date')->nullable();
            $table->date('warranty_until')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('category_id');
            $table->index('status');
            $table->index('name');
            $table->index('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipments');
    }
};
