<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Hendika',
            'email' => 'hendika@yahoo.com',
            'password' => Hash::make('Pass4321-'),
            'role' => 'admin',
            'status' => 'aktif',
            'keterangan' => 'Admin utama sistem',
        ]);
    }
}
