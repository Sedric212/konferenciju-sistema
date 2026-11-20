<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['name' => 'Jonas', 'last_name' => 'Jonaitis', 'role' => 'admin'],
            ['name' => 'Petras', 'last_name' => 'Petraitis', 'role' => 'employee'],
            ['name' => 'Ona', 'last_name' => 'Onaite', 'role' => 'client'],
        ];

        foreach ($accounts as $account) {
            $role = Role::where('name', $account['role'])->firstOrFail();

            $user = User::firstOrCreate(
                ['email' => $account['role'] . '@example.com'],
                [
                    'name' => $account['name'],
                    'last_name' => $account['last_name'],
                    'password' => 'Slaptazodis123!',
                ]
            );

            $user->roles()->syncWithoutDetaching([$role->id]);
        }
    }
}