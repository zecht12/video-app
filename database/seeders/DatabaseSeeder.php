<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Mediatama',
            'email' => 'admin@mediatama.com',
            'password' => Hash::make('00000'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Customer Test',
            'email' => 'customer@mediatama.com',
            'password' => Hash::make('00000'),
            'role' => 'customer',
        ]);
    }
}
