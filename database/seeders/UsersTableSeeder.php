<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('users')->insert([
            [
                'name' => 'Budi Manager',
                'email' => 'manager@gmail.com',
                'password' => Hash::make('password123'),
                'role' => 'manager',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Rina Staff PPIC',
                'email' => 'staff_ppic@gmail.com',
                'password' => Hash::make('password123'),
                'role' => 'staff_ppic',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Tono Staff Produksi',
                'email' => 'staff_produksi@gmail.com',
                'password' => Hash::make('password123'),
                'role' => 'staff_produksi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
