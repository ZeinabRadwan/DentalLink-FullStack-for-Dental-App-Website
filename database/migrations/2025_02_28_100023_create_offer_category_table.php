<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offer_category', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->decimal('discount_value', 12, 2)->nullable();
            $table->string('discount_type', 20)->nullable(); // percentage, fixed
            $table->timestamps();
        });

        Schema::table('offer_category', function (Blueprint $table) {
            $table->unique(['offer_id', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offer_category');
    }
};
