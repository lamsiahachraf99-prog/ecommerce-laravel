<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Orders created before this migration are treated as unpaid cash on delivery.
            $table->string('payment_method')->default('cod')->after('status');
            // unpaid / paid / failed
            $table->string('payment_status')->default('unpaid')->after('payment_method');
            // Gateway reference only (never card data).
            $table->string('payment_reference')->nullable()->after('payment_status');
            $table->timestamp('paid_at')->nullable()->after('payment_reference');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'payment_status', 'payment_reference', 'paid_at']);
        });
    }
};
