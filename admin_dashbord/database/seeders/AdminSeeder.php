<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'System Admin',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'type' => 'admin',
            'email' => 'admin@example.com',
        ]);
    }
}
