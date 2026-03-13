<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
        [
            'name'      => 'Administrator',
            'email'     => 'admin@hotel.com',
            'password'  => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true,
        ],
        [
            'name'      => 'Receptionist',
            'email'     => 'resepsionis@hotel.com',
            'password'  => Hash::make('res123'),
            'is_active' => true,
        ],
    ];

    foreach ($users as $user) {
        User::create($user);
    }
    }
}
