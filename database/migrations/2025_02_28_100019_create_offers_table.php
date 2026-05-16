<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique()->nullable();
            $table->string('type', 50)->default('percentage'); // percentage, fixed, bogo, etc.
            $table->decimal('value', 12, 2)->nullable();
            $table->json('config')->nullable(); // type-specific config
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('offers', function (Blueprint $table) {
            $table->index(['is_active', 'starts_at', 'ends_at']);
        });

        Schema::create('offer_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->decimal('discount_value', 12, 2)->nullable();
            $table->string('discount_type', 20)->nullable(); // percentage, fixed
            $table->timestamps();
        });

        Schema::table('offer_product', function (Blueprint $table) {
            $table->unique(['offer_id', 'product_id']);
            $table->index('offer_id');
            $table->index('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offer_product');
        Schema::dropIfExists('offers');
    }
};
