<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inference_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('data_point_id')->constrained()->cascadeOnDelete();
            $table->json('logic_rule');                 // Mantık seti (JSON)
            $table->text('inferred_result');            // "Potansiyel Araç Alıcısı"
            $table->unsignedTinyInteger('weight');      // 0–10 akademik ağırlık
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inference_rules');
    }
};
