<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel service_orders sebagai inti layanan perbaikan Masagi.
     */
    public function up(): void
    {
        Schema::create('service_orders', function (Blueprint $table) {
            $table->id();

            $table->string('receipt_code')->unique();
            // contoh: MC-LTP-06-2026-001

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('device_id')
                ->constrained('devices')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('service_advisor_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('technician_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('service_type')->default('pemeriksaan');
            // pemeriksaan / service / perbaikan / instalasi

            $table->string('service_location')->default('toko');
            // toko / onsite

            $table->text('complaint');
            // keluhan customer

            $table->text('accessories_snapshot')->nullable();
            // salinan kelengkapan saat layanan dibuat

            $table->text('initial_condition_snapshot')->nullable();
            // salinan kondisi awal saat layanan dibuat

            $table->string('status')->default('pemeriksaan')->index();
            // pemeriksaan
            // menunggu_persetujuan
            // disetujui
            // perbaikan_servis
            // siap_diambil
            // selesai
            // batal
            // tidak_dapat_diperbaiki

            $table->string('approval_status')->default('belum_perlu')->index();
            // belum_perlu / menunggu / disetujui / ditolak

            $table->decimal('estimated_cost', 12, 2)->nullable();
            $table->decimal('service_fee', 12, 2)->default(0);
            $table->decimal('sparepart_cost', 12, 2)->default(0);
            $table->decimal('total_cost', 12, 2)->default(0);

            $table->text('diagnosis_notes')->nullable();
            $table->text('work_notes')->nullable();
            $table->text('customer_confirmation_notes')->nullable();
            $table->text('internal_notes')->nullable();

            $table->timestamp('received_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('picked_up_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'created_at']);
            $table->index(['technician_id', 'status']);
        });
    }

    /**
     * Menghapus tabel service_orders.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_orders');
    }
};