<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('code', 50)->unique();
            $table->decimal('total_amount', 15, 2);
            $table->decimal('service_fee', 12, 2)->default(0);
            $table->enum('status', ['unpaid', 'paid', 'expired', 'cancelled'])->default('unpaid');
            $table->dateTime('expired_at');
            $table->timestamps();

            $table->index(['status', 'expired_at'], 'payment_groups_status_exp_idx');
            $table->index('user_id', 'payment_groups_user_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_groups');
    }
};
