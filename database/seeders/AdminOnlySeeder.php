<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminOnlySeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@byzunash.com'],
            [
                'name' => 'Zunash Super Admin',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'avatar' => null,
            ]
        );
    }
}
