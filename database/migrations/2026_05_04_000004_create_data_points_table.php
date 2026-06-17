<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('platform_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('data_categories')->cascadeOnDelete();
            $table->string('data_name');                // "Pil Seviyesi"
            $table->text('description');                // Teknik açıklama
            $table->text('evidence_quote');             // Resmi sözleşmedeki kanıt
            $table->enum('collection_status', [
                'collected',     // Kesinlikle toplanıyor
                'not_collected', // Toplanmıyor
                'gray_area',     // Belirsiz / şüpheli
            ])->default('collected');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_points');
    }
};
