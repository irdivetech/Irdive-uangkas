<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::find(1);
        if ($admin) {
            $admin->update([
                'username' => 'admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]);
        } else {
            User::create([
                'name' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@irdive.tech',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'is_active' => true,
            ]);
        }
    }
}
