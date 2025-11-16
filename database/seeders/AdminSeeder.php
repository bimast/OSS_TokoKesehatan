<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'bimastputra@gmail.com'],
            [
                'username' => 'Admin',
                'password' => Hash::make('Lucky_noob502929'),
                'role' => 'admin',
            ]
        );
    }
}
