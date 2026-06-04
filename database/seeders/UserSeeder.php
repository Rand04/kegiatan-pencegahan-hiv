<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hanya akun admin — akun lain dibuat oleh admin lewat sistem
        User::create([
            'name'     => 'Admin Puskesmas',
            'email'    => 'admin@puskesmas.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);
    }
}
