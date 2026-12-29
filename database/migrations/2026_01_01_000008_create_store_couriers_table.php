<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_couriers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete();
            $table->foreignId('courier_id')->constrained('couriers')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['store_id', 'courier_id'], 'store_couriers_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_couriers');
    }
};
