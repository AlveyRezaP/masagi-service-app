<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel customers untuk menyimpan data customer biasa dan instansi.
     */
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();

            $table->string('customer_type')->default('biasa')->index();
            // biasa / instansi

            $table->string('name');
            $table->string('phone', 30)->index();
            $table->string('email')->nullable();
            $table->text('address')->nullable();

            $table->string('institution_name')->nullable();
            $table->string('institution_contact_person')->nullable();
            $table->string('institution_phone', 30)->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Menghapus tabel customers.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};