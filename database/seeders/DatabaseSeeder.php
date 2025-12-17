<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'username' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => 'pass1234',
            'role' => 'admin',
        ]);

        User::create([
            'username' => 'user',
            'email' => 'user@gmail.com',
            'password' => 'pass1234',
            'role' => 'user',
        ]);
    }
}
