<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_store_sales_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete();
            $table->date('summary_date');
            $table->unsignedInteger('completed_orders_count')->default(0);
            $table->unsignedInteger('cancelled_orders_count')->default(0);
            $table->unsignedInteger('items_sold_count')->default(0);
            $table->decimal('gross_sales', 15, 2)->default(0);
            $table->decimal('discount_total', 15, 2)->default(0);
            $table->decimal('shipping_total', 15, 2)->default(0);
            $table->decimal('platform_fee_total', 15, 2)->default(0);
            $table->decimal('net_revenue', 15, 2)->default(0);
            $table->timestamps();

            $table->unique(['store_id', 'summary_date'], 'daily_store_sales_unique');
            $table->index('summary_date', 'daily_store_sales_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_store_sales_summaries');
    }
};
