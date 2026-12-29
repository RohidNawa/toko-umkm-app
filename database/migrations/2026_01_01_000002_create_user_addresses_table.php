<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('label', 100);
            $table->string('recipient_name', 255);
            $table->string('phone', 20);
            $table->string('province', 100);
            $table->unsignedInteger('city_id');
            $table->string('city_name', 100);
            $table->string('district', 100);
            $table->string('postal_code', 10);
            $table->text('detail_address');
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'is_default'], 'user_addresses_user_default_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_addresses');
    }
};
