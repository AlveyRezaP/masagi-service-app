<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel service_logs untuk menyimpan riwayat status layanan.
     */
    public function up(): void
    {
        Schema::create('service_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('service_order_id')
                ->constrained('service_orders')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('actor_type')->default('internal');
            // internal / customer / system

            $table->string('old_status')->nullable();
            $table->string('new_status')->nullable()->index();

            $table->string('title');
            $table->text('description')->nullable();

            $table->boolean('is_customer_visible')->default(true);
            // true = boleh tampil di tracking customer
            // false = hanya catatan internal

            $table->timestamps();

            $table->index(['service_order_id', 'created_at']);
        });
    }

    /**
     * Menghapus tabel service_logs.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_logs');
    }
};