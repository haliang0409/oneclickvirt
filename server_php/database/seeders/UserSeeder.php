<?php

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        if (!User::where('username', 'admin')->exists()) {
            User::create([
                'username' => 'admin',
                'password' => Hash::make('Admin123!@#'),
                'user_type' => 'admin',
                'status' => 1,
                'level' => 99,
            ]);
        }
    }
}
