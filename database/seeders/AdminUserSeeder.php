<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'], // الايميل
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'), // الباسورد
                'email_verified_at' => now(),
                'is_admin' => true // هضيفها في الخطوة الجاية
            ]
        );
    }
}
