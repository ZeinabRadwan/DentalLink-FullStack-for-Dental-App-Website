<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_hero_settings', function (Blueprint $table) {
            $table->string('side_image', 500)->nullable();
            $table->string('stat1_value', 40)->nullable();
            $table->string('stat2_value', 40)->nullable();
            $table->string('stat3_value', 40)->nullable();
            $table->string('stat4_value', 40)->nullable();
            $table->string('stat4_label', 80)->nullable();
        });

        Schema::table('home_why_settings', function (Blueprint $table) {
            $table->string('side_image', 500)->nullable();
            $table->string('mission_title')->nullable();
            $table->text('mission_body')->nullable();
            $table->string('vision_title')->nullable();
            $table->text('vision_body')->nullable();
            $table->string('impact_stat1_value')->nullable();
            $table->string('impact_stat1_label')->nullable();
            $table->string('impact_stat2_value')->nullable();
            $table->string('impact_stat2_label')->nullable();
            $table->string('impact_stat3_value')->nullable();
            $table->string('impact_stat3_label')->nullable();
            $table->string('impact_stat4_value')->nullable();
            $table->string('impact_stat4_label')->nullable();
        });

        Schema::table('home_testimonials', function (Blueprint $table) {
            $table->string('company_logo', 500)->nullable();
        });

        Schema::table('branches', function (Blueprint $table) {
            $table->string('whatsapp', 80)->nullable();
        });

        Schema::table('footer_settings', function (Blueprint $table) {
            $table->string('quote', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('home_hero_settings', function (Blueprint $table) {
            $table->dropColumn([
                'side_image',
                'stat1_value',
                'stat2_value',
                'stat3_value',
                'stat4_value',
                'stat4_label',
            ]);
        });

        Schema::table('home_why_settings', function (Blueprint $table) {
            $table->dropColumn([
                'side_image',
                'mission_title',
                'mission_body',
                'vision_title',
                'vision_body',
                'impact_stat1_value',
                'impact_stat1_label',
                'impact_stat2_value',
                'impact_stat2_label',
                'impact_stat3_value',
                'impact_stat3_label',
                'impact_stat4_value',
                'impact_stat4_label',
            ]);
        });

        Schema::table('home_testimonials', function (Blueprint $table) {
            $table->dropColumn('company_logo');
        });

        Schema::table('branches', function (Blueprint $table) {
            $table->dropColumn('whatsapp');
        });

        Schema::table('footer_settings', function (Blueprint $table) {
            $table->dropColumn('quote');
        });
    }
};
