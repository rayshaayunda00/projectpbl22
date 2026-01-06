<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
{
    User::firstOrCreate(
        ['email' => 'admin@craft.com'], // cek data berdasarkan email
        [
            'name' => 'Poppy Admin',
            'phone' => '08123456789',
            'city' => 'Padang',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]
    );
}
}