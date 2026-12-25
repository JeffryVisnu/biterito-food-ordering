<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('admin.password');

        if (blank($password)) {
            throw new RuntimeException('ADMIN_PASSWORD belum diisi. Isi dulu di file .env, lalu jalankan seeder lagi.');
        }

        DB::table('admins')->insert([
            'name' => 'Admin Biterito',
            'email' => config('admin.email'),
            'password' => Hash::make($password),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
