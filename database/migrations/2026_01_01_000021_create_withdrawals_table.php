<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();
            $table->decimal('amount', 15, 2);
            $table->string('bank_name', 100);
            $table->string('account_number', 50);
            $table->string('account_holder', 255);
            $table->enum('status', ['pending', 'completed', 'rejected'])->default('pending');
            $table->string('reference_number', 100)->nullable();
            $table->string('proof_path', 255)->nullable();
            $table->text('notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('processed_at')->nullable();
            $table->timestamps();

            $table->index(['store_id', 'status'], 'withdrawals_store_status_idx');
            $table->index(['status', 'created_at'], 'withdrawals_status_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
    }
};
