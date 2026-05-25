<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'nama_lengkap' => 'Administrator',
            'email'        => 'admin@gmail.com',
            'password'     => Hash::make('admin123'),
            'no_hp'        => '081234567890',
            'role'         => 'admin',
            'id_admin'     => 'ADMIN001',
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);
    }
}