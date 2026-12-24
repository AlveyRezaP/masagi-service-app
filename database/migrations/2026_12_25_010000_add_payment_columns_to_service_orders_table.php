<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('service_orders', function (Blueprint $table) {
            $table->string('payment_status')->default('belum_bayar')->after('total_cost');
            $table->string('payment_method')->nullable()->after('payment_status');
            $table->decimal('amount_paid', 15, 2)->default(0)->after('payment_method');
            $table->timestamp('paid_at')->nullable()->after('amount_paid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_orders', function (Blueprint $table) {
            $table->dropColumn([
                'payment_status',
                'payment_method',
                'amount_paid',
                'paid_at',
            ]);
        });
    }
};