<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $email = env('ADMIN_EMAIL', 'admin@example.com');
        $user = User::firstOrCreate(
            ['email' => $email],
            ['name' => 'Administrator', 'password' => Hash::make(env('ADMIN_PASSWORD', 'password'))]
        );

        $role = Role::firstWhere('name', 'admin');
        if ($role) $user->roles()->syncWithoutDetaching($role->id);
    }
}
