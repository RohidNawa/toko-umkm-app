<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_group_id')->unique()->constrained('payment_groups')->restrictOnDelete();
            $table->enum('method', ['midtrans', 'manual_transfer']);
            $table->string('snap_token', 255)->nullable();
            $table->string('payment_url', 500)->nullable();
            $table->string('proof_path', 255)->nullable();
            $table->string('sender_name', 255)->nullable();
            $table->string('bank_name', 100)->nullable();
            $table->date('transfer_date')->nullable();
            $table->enum('status', [
                'pending', 'waiting_verification', 'paid',
                'expired', 'failed', 'rejected', 'cancelled',
            ])->default('pending');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('rejection_reason')->nullable();
            $table->json('raw_payload')->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->timestamps();

            $table->index('status', 'payments_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
