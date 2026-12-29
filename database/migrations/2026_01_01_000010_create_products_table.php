<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('name', 255);
            $table->string('slug', 255)->unique();
            $table->string('sku', 100);
            $table->text('description');
            $table->enum('condition', ['new', 'used'])->default('new');
            $table->decimal('price', 15, 2);
            $table->enum('promo_type', ['fixed', 'percent'])->nullable();
            $table->decimal('promo_value', 15, 2)->nullable();
            $table->decimal('promo_price', 15, 2)->nullable();
            $table->dateTime('promo_start_at')->nullable();
            $table->dateTime('promo_end_at')->nullable();
            $table->unsignedInteger('weight_gram');
            $table->unsignedInteger('low_stock_threshold')->default(5);
            $table->unsignedInteger('min_order')->default(1);
            $table->enum('status', ['active', 'draft', 'archived', 'archived_by_admin'])->default('active');
            $table->text('moderation_note')->nullable();
            $table->unsignedBigInteger('views_count')->default(0);
            $table->unsignedBigInteger('total_sold')->default(0);
            $table->decimal('avg_rating', 3, 2)->default(0);
            $table->unsignedInteger('reviews_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['store_id', 'sku'], 'products_store_sku_unique');
            $table->index(['store_id', 'status'], 'products_store_status_idx');
            $table->index(['category_id', 'status'], 'products_category_status_idx');
            $table->index('total_sold', 'products_total_sold_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
