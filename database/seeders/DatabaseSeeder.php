<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@mail.com',
            'password' => Hash::make('admin1234'),
            'role' => 'admin'
        ]);

        // Akun Kepala Madrasah
        User::create([
            'name' => 'Kepala Madrasah',
            'email' => 'kepala@mail.com',
            'password' => Hash::make('kepala1234'), // Silakan ubah password default
            'role' => 'kepala_madrasah' // Role baru yang ditambahkan
        ]);
    }
}