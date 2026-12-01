<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'AO Dana',
            'email' => 'ao@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'ao_dana',
        ]);

        User::create([
            'name' => 'Kepala Bidang Bisnis',
            'email' => 'kepala@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'kepala_bisnis',
        ]);
    }
}