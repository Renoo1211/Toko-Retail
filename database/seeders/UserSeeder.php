<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // buat 1 akun
        User::create([
            'name'     => 'Kasir',
            'email'    => 'admin@indoapril.com',
            'password' => Hash::make('admin123'),
        ]);
    }
}