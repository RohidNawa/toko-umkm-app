<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            $table->index(['product_id', 'is_active', 'stock'], 'product_variants_prod_act_stock_idx');
        });

        Schema::table('stock_movements', function (Blueprint $table) {
            $table->index(['store_id', 'movement_type', 'created_at'], 'stock_mov_store_type_created_idx');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->index(['store_id', 'status', 'completed_at'], 'orders_store_status_completed_idx');
            $table->index(['status', 'completed_at'], 'orders_status_completed_idx');
            $table->index(['store_id', 'cancelled_by', 'created_at'], 'orders_store_cancel_created_idx');
        });

        Schema::table('store_balance_ledgers', function (Blueprint $table) {
            $table->index(['store_id', 'type', 'created_at'], 'balance_ledger_store_type_created_idx');
        });

        Schema::table('withdrawals', function (Blueprint $table) {
            $table->index(['status', 'processed_at'], 'withdrawals_status_processed_idx');
        });
    }

    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropIndex('product_variants_prod_act_stock_idx');
        });

        Schema::table('stock_movements', function (Blueprint $table) {
            $table->dropIndex('stock_mov_store_type_created_idx');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_store_status_completed_idx');
            $table->dropIndex('orders_status_completed_idx');
            $table->dropIndex('orders_store_cancel_created_idx');
        });

        Schema::table('store_balance_ledgers', function (Blueprint $table) {
            $table->dropIndex('balance_ledger_store_type_created_idx');
        });

        Schema::table('withdrawals', function (Blueprint $table) {
            $table->dropIndex('withdrawals_status_processed_idx');
        });
    }
};
