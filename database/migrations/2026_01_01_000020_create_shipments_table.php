<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained('orders')->cascadeOnDelete();
            $table->string('courier_name', 100);
            $table->string('tracking_number', 100);
            $table->text('notes')->nullable();
            $table->dateTime('shipped_at');
            $table->timestamps();

            $table->index('tracking_number', 'shipments_tracking_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
