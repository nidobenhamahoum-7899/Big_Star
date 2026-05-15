<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'tel' => '0555123456',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);
        
        // Create regular users
        $users = [
            [
                'name' => 'John Doe',
                'tel' => '0555123457',
                'email' => 'john@example.com',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ],
            [
                'name' => 'Jane Smith',
                'tel' => '0555123458',
                'email' => 'jane@example.com',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ],
            [
                'name' => 'Ahmed Benali',
                'tel' => '0555123459',
                'email' => 'ahmed@example.com',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ],
            [
                'name' => 'Fatima Zahra',
                'tel' => '0555123460',
                'email' => 'fatima@example.com',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ],
        ];
        
        foreach ($users as $user) {
            User::create($user);
        }
    }
}