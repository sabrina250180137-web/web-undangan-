<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@ourwedding.id'],
            [
                'name' => 'Administrator OurWedding',
                'phone' => '081234567890',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'quota' => 99,
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'customer@ourwedding.id'],
            [
                'name' => 'Andi & Sinta',
                'phone' => '081298765432',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'quota' => 0,
                'is_active' => true,
            ]
        );

        $this->call([
            TemplateSeeder::class,
        ]);
    }
}
