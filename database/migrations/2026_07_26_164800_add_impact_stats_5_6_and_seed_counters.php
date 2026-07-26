<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_why_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('home_why_settings', 'impact_stat5_value')) {
                $table->string('impact_stat5_value', 40)->nullable();
            }
            if (! Schema::hasColumn('home_why_settings', 'impact_stat5_label')) {
                $table->string('impact_stat5_label', 80)->nullable();
            }
            if (! Schema::hasColumn('home_why_settings', 'impact_stat6_value')) {
                $table->string('impact_stat6_value', 40)->nullable();
            }
            if (! Schema::hasColumn('home_why_settings', 'impact_stat6_label')) {
                $table->string('impact_stat6_label', 80)->nullable();
            }
        });

        if (Schema::hasTable('home_why_settings')) {
            DB::table('home_why_settings')->update([
                'impact_stat1_value' => '26',
                'impact_stat1_label' => 'Years Experience',
                'impact_stat2_value' => '18570+',
                'impact_stat2_label' => 'Customers',
                'impact_stat3_value' => '99%',
                'impact_stat3_label' => 'Customer Satisfaction',
                'impact_stat4_value' => '5+',
                'impact_stat4_label' => 'Official Brands',
                'impact_stat5_value' => '8400+',
                'impact_stat5_label' => 'Premium Products',
                'impact_stat6_value' => '10000+',
                'impact_stat6_label' => 'Orders Delivered',
            ]);
        }

        if (Schema::hasTable('home_hero_settings') && Schema::hasColumn('home_hero_settings', 'show_stats')) {
            DB::table('home_hero_settings')->update([
                'show_stats' => false,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('home_why_settings', function (Blueprint $table) {
            $cols = [];
            foreach (['impact_stat5_value', 'impact_stat5_label', 'impact_stat6_value', 'impact_stat6_label'] as $col) {
                if (Schema::hasColumn('home_why_settings', $col)) {
                    $cols[] = $col;
                }
            }
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
