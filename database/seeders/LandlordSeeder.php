<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LandlordSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'John Landlord',
                'email' => 'landlord1@example.com',
                'password' => Hash::make('password'),
                'role' => 'landlord',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Maria Landlord',
                'email' => 'landlord2@example.com',
                'password' => Hash::make('password'),
                'role' => 'landlord',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
