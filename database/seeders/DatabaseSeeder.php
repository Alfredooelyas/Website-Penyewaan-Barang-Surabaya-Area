<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@sewa.test'],
            [
                'name' => 'Admin SewaSekitar',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Akun Pemilik
        User::updateOrCreate(
            ['email' => 'pemilik@sewa.test'],
            [
                'name' => 'Pemilik Barang',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        // Akun Penyewa
        User::updateOrCreate(
            ['email' => 'penyewa@sewa.test'],
            [
                'name' => 'Penyewa Barang',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );
    }
}
