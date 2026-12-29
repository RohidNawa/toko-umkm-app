<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaint_evidences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('complaint_id')->constrained('complaints')->cascadeOnDelete();
            $table->string('image_path', 255);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('complaint_id', 'complaint_evidences_complaint_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaint_evidences');
    }
};
