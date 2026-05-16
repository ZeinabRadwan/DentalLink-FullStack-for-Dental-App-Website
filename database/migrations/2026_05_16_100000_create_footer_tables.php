<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('footer_settings', function (Blueprint $table) {
            $table->id();
            $table->string('tagline')->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('email')->nullable();
            $table->string('address', 500)->nullable();
            $table->boolean('newsletter_enabled')->default(true);
            $table->string('newsletter_placeholder', 100)->default('email');
            $table->string('subscribe_button_text', 50)->default('SUBSCRIBE');
            $table->string('terms_url', 500)->nullable();
            $table->string('privacy_url', 500)->nullable();
            $table->string('copyright_text', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('footer_links', function (Blueprint $table) {
            $table->id();
            $table->string('section', 30);
            $table->string('label');
            $table->string('url', 500)->nullable();
            $table->string('platform', 30)->nullable();
            $table->boolean('is_highlight')->default(false);
            $table->string('status', 20)->default('active');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('footer_links');
        Schema::dropIfExists('footer_settings');
    }
};
