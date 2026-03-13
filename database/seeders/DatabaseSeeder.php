<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Album;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Lensify',
            'email'    => 'admin@lensify.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        $user = User::create([
            'name'     => 'Demo User',
            'email'    => 'demo@lensify.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);

        Album::insert([
            ['user_id' => $user->id, 'name' => 'Liburan 2024',   'description' => 'Momen perjalanan seru',     'created_at' => now(), 'updated_at' => now()],
            ['user_id' => $user->id, 'name' => 'Foto Keluarga',  'description' => 'Momen bersama keluarga',   'created_at' => now(), 'updated_at' => now()],
            ['user_id' => $user->id, 'name' => 'Street Photo',   'description' => null,                        'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
