<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('payment_method', 50); // stripe, bank_transfer, cash, etc.
            $table->decimal('amount', 12, 2);
            $table->char('currency', 3)->default('EGP');
            $table->string('status', 30)->default('pending'); // pending, completed, failed, refunded, partially_refunded
            $table->string('external_id', 255)->nullable(); // gateway reference
            $table->json('metadata')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->index('order_id');
            $table->index(['status', 'payment_method']);
            $table->index('external_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
