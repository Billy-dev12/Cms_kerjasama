<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Pastikan Anda mengimpor Model User
use Illuminate\Support\Facades\Hash; // Penting untuk meng-hash password

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek apakah user sudah ada untuk menghindari duplikasi
        if (User::where('email', 'admin@cms.test')->exists()) {
            return;
        }

        // Buat Akun Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@cms.test', // Email login Anda
            'password' => Hash::make('password'), // Password default: 'password'
            // Anda bisa menambahkan field lain jika ada (misal: 'role' => 'admin')
        ]);

        $this->command->info('Akun Admin telah berhasil dibuat: admin@cms.test / password');
    }
}