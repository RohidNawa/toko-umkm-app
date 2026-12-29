<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_product_sales_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->date('summary_date');
            $table->unsignedInteger('qty_sold')->default(0);
            $table->decimal('gross_revenue', 15, 2)->default(0);
            $table->timestamps();

            $table->unique(['product_id', 'summary_date'], 'daily_prod_sales_unique');
            $table->index(['store_id', 'summary_date'], 'daily_prod_sales_store_date_idx');
            $table->index(['store_id', 'category_id', 'summary_date'], 'daily_prod_sales_cat_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_product_sales_summaries');
    }
};
