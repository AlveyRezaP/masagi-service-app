<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel devices untuk menyimpan data perangkat customer.
     */
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('device_type')->index();
            // laptop / pc / printer / lainnya

            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->string('serial_number')->nullable()->index();

            $table->text('accessories')->nullable();
            // contoh: charger, tas, mouse, kabel power

            $table->text('initial_condition')->nullable();
            // kondisi fisik awal perangkat saat diterima

            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Menghapus tabel devices.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};