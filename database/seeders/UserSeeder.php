<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'operator', 'user'] as $role) {
            (new User)->forceFill([
                'name' => ucfirst($role),
                'email' => "$role@example.com",
                'password' => $role.'123',
                'role' => $role,
            ])->save();
        }
    }
}