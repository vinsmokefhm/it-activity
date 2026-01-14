<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'admin@ptkd.co.id',
            ],
            [
                'name' => 'Admin IT',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}
