<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_balance_ledgers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->restrictOnDelete();
            $table->foreignId('withdrawal_id')->nullable()->constrained('withdrawals')->restrictOnDelete();
            $table->enum('type', [
                'escrow_in', 'order_release', 'platform_fee', 'escrow_refund',
                'withdrawal_hold', 'withdrawal_completed', 'withdrawal_refund',
            ]);
            $table->enum('balance_type', ['pending', 'available']);
            $table->decimal('amount', 15, 2);
            $table->string('description', 255);
            $table->timestamp('created_at')->useCurrent();

            $table->index(['store_id', 'created_at'], 'balance_ledger_store_created_idx');
            $table->index(['order_id', 'type'], 'balance_ledger_order_type_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_balance_ledgers');
    }
};
