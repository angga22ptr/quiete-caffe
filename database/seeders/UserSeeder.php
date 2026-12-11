<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@quietecaffe.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'kasir@quietecaffe.com'],
            [
                'name' => 'Kasir Quiete Caffe',
                'password' => Hash::make('Kasir123!'),
                'role' => 'kasir',
            ]
        );
    }
}