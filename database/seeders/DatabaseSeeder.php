<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |---------------------------------------
        | AKUN PAKAR / ADMIN
        |---------------------------------------
        */
        User::create([
            'name' => 'jojo',
            'email' => 'jojo@example.com',
            'password' => Hash::make('jojo123'),
            // kalau BELUM pakai role, baris ini aman dihapus
            // 'role' => 'admin',
        ]);

        /*
        |---------------------------------------
        | AKUN USER / PASIEN (UNTUK TESTING)
        |---------------------------------------
        */
        User::create([
            'name' => 'User Pasien',
            'email' => 'user@example.com',
            'password' => Hash::make('user123'),
            // 'role' => 'user',
        ]);

        /*
        |---------------------------------------
        | SEEDER DATA SISTEM PAKAR
        |---------------------------------------
        */
        $this->call([
            GejalaSeeder::class,
            PenyakitSeeder::class,
            RuleSeeder::class,
        ]);

        // Info di terminal
        $this->command->info('Seeder berhasil dijalankan!');
        $this->command->info('Admin  : pakar@example.com | pakar123');
        $this->command->info('User   : user@example.com  | user123');
    }
}
