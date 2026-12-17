<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel roles untuk menyimpan hak akses user internal Masagi.
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // contoh: super_admin
            $table->string('label'); // contoh: Super Admin
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel roles ketika rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};