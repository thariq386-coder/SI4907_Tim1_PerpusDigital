<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder {
    public function run() {
        DB::table('users')->insert([
            [
                'name' => 'Admin Perpus',
                'email' => 'admin@perpus',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Koordinator Perpus',
                'email' => 'koor@perpus',
                'password' => Hash::make('password'),
                'role' => 'koordinator',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
