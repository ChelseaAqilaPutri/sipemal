<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'peminjam@sipemal.test'],
            [
                'name' => 'Andi Wijaya',
                'password' => Hash::make('Peminjam123!'),
                'role' => 'peminjam',
            ]
        );
    }
}

