<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['Aarav Sharma', 'admin@utsavevents.in', 'Admin@12345', ['super-admin']],
            ['Priya Mehta', 'manager@utsavevents.in', 'Manager@12345', ['manager']],
            ['Rohan Verma', 'editor@utsavevents.in', 'Editor@12345', ['editor']],
            ['Neha Kapoor', 'support@utsavevents.in', 'Support@12345', ['support']],
        ];

        foreach ($users as [$name, $email, $password, $roles]) {
            $user = User::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => $password, 'phone' => '98765 43210', 'status' => true]
            );
            $user->roles()->sync(\App\Models\Role::whereIn('slug', $roles)->pluck('id'));
        }
    }
}
