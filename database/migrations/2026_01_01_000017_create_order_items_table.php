<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->foreignId('product_variant_id')->constrained('product_variants')->restrictOnDelete();
            $table->string('product_name_snapshot', 255);
            $table->string('variant_snapshot', 150);
            $table->decimal('unit_price_snapshot', 15, 2);
            $table->unsignedInteger('weight_gram_snapshot');
            $table->unsignedInteger('qty');
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();

            $table->index('order_id', 'order_items_order_idx');
            $table->index('product_id', 'order_items_product_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
