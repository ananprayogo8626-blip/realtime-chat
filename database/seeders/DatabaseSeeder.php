<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'user1@test.com'],
            ['name' => 'User Satu', 'password' => 'password']
        );

        User::updateOrCreate(
            ['email' => 'user2@test.com'],
            ['name' => 'User Dua', 'password' => 'password']
        );
    }
}
