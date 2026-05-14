<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@qms.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Operator users
        $operators = [
            ['name' => 'Operator 1', 'email' => 'operator1@qms.test'],
            ['name' => 'Operator 2', 'email' => 'operator2@qms.test'],
            ['name' => 'Operator 3', 'email' => 'operator3@qms.test'],
        ];

        foreach ($operators as $operator) {
            User::create([
                'name' => $operator['name'],
                'email' => $operator['email'],
                'password' => bcrypt('password'),
                'role' => 'operator',
                'is_active' => true,
            ]);
        }
    }
}
