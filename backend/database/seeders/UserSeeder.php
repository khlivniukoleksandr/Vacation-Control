<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (!User::where('email', 'admin@admin.com')->exists()) {
            User::factory()->create([
                'name' => 'Admin Admin',
                'email' => 'admin@admin.com',
                'password' => Hash::make('admin'),
                'role' => 'admin',
            ]);
        }
        if (!User::where('email', 'a@lemon-solutions.net')->exists()) {
            User::factory()->create([
                'name' => 'Alex Yuzefov',
                'email' => 'a@lemon-solutions.net',
                'password' => Hash::make('g777eHkX6P'),
                'role' => 'admin',
            ]);
        }
        if (!User::where('email', 'info@borscht.nl')->exists()) {
            User::factory()->create([
                'name' => 'Info borscht',
                'email' => 'a@lemon-solutions.net',
                'password' => Hash::make('f55hXkpl800'),
                'role' => 'admin',
            ]);
        }
    }
}