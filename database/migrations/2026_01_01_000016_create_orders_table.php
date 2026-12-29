<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_group_id')->constrained('payment_groups')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();
            $table->string('order_number', 50)->unique();
            $table->enum('status', [
                'pending_payment', 'paid', 'processing', 'shipped',
                'completed', 'cancelled', 'complained', 'refunded',
            ])->default('pending_payment');
            $table->string('shipping_recipient_name', 255);
            $table->string('shipping_phone', 20);
            $table->string('shipping_province', 100);
            $table->unsignedInteger('shipping_city_id');
            $table->string('shipping_city_name', 100);
            $table->string('shipping_district', 100);
            $table->string('shipping_postal_code', 10);
            $table->text('shipping_detail_address');
            $table->string('courier_name', 100);
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->decimal('subtotal', 15, 2);
            $table->decimal('discount_total', 15, 2)->default(0);
            $table->decimal('platform_fee', 12, 2)->default(0);
            $table->decimal('net_amount', 15, 2);
            $table->text('buyer_note')->nullable();
            $table->enum('cancelled_by', ['buyer', 'seller', 'system'])->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->dateTime('processed_at')->nullable();
            $table->dateTime('shipped_at')->nullable();
            $table->dateTime('auto_complete_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->enum('completed_by', ['buyer', 'system', 'admin'])->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['store_id', 'status', 'created_at'], 'orders_store_status_created_idx');
            $table->index(['user_id', 'status'], 'orders_user_status_idx');
            $table->index(['status', 'auto_complete_at'], 'orders_status_autocomplete_idx');
            $table->index('payment_group_id', 'orders_payment_group_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
