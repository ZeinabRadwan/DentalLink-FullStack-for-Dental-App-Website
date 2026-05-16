<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_hero_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->string('eyebrow')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('primary_cta_text', 100)->nullable();
            $table->string('primary_cta_url', 500)->nullable();
            $table->string('secondary_cta_text', 100)->nullable();
            $table->string('secondary_cta_url', 500)->nullable();
            $table->string('background_image', 500)->nullable();
            $table->boolean('use_banner_as_background')->default(false);
            $table->boolean('show_stats')->default(true);
            $table->string('stat1_label', 80)->nullable();
            $table->string('stat2_label', 80)->nullable();
            $table->string('stat3_label', 80)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_hero_settings');
    }
};
