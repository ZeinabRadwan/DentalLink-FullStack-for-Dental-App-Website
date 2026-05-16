<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('cancelled_at')->nullable()->after('customer_phone');
            $table->text('cancellation_reason')->nullable()->after('cancelled_at');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->unsignedInteger('quantity_fulfilled')->default(0)->after('total_price');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['cancelled_at', 'cancellation_reason']);
        });
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('quantity_fulfilled');
        });
    }
};
