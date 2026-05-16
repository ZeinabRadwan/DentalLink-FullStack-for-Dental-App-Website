<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_premium')->default(false)->after('is_featured');
            $table->index(['is_premium', 'is_active']);
        });

        // Products previously marked featured for storefront highlight → premium.
        if (Schema::hasColumn('products', 'is_featured')) {
            DB::table('products')->where('is_featured', true)->update(['is_premium' => true]);
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['is_premium', 'is_active']);
            $table->dropColumn('is_premium');
        });
    }
};
