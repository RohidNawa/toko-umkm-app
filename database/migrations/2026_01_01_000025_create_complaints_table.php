<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained('orders')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();
            $table->string('issue_type', 100);
            $table->text('description');
            $table->string('expected_solution', 100);
            $table->enum('status', [
                'open', 'responded_by_seller', 'resolved_refund', 'resolved_seller',
            ])->default('open');
            $table->text('admin_note')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['store_id', 'status'], 'complaints_store_status_idx');
            $table->index('status', 'complaints_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
