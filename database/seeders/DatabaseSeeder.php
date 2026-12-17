<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Mengisi data awal aplikasi Masagi.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'super_admin',
                'label' => 'Super Admin',
                'description' => 'Mengelola seluruh data, user, master data, laporan, dan pengaturan aplikasi.',
            ],
            [
                'name' => 'kepala_toko',
                'label' => 'Kepala Toko',
                'description' => 'Memantau layanan, aktivitas teknisi, laporan, dan perkembangan pekerjaan.',
            ],
            [
                'name' => 'service_advisor',
                'label' => 'Service Advisor',
                'description' => 'Menerima customer, mencatat layanan, membuat resi, dan mencetak tanda terima.',
            ],
            [
                'name' => 'teknisi',
                'label' => 'Teknisi',
                'description' => 'Melihat tugas, mencatat pemeriksaan, memperbarui status, dan mencatat aktivitas teknisi.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']],
                $role
            );
        }

        $superAdminRole = Role::where('name', 'super_admin')->first();

        User::updateOrCreate(
            ['email' => 'admin@masagi.test'],
            [
                'role_id' => $superAdminRole->id,
                'name' => 'Super Admin',
                'password' => env('MASAGI_ADMIN_PASSWORD') ?: \Illuminate\Support\Str::random(32),
                'is_active' => true,
            ]
        );
    }
}