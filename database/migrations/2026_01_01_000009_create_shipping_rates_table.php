<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('courier_id')->constrained('couriers')->cascadeOnDelete();
            $table->unsignedInteger('origin_city_id');
            $table->unsignedInteger('destination_city_id');
            $table->decimal('cost_per_kg', 12, 2);
            $table->timestamps();

            $table->unique(['courier_id', 'origin_city_id', 'destination_city_id'], 'shipping_rates_route_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipping_rates');
    }
};
