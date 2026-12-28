<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@wanderlust.com',
            'password' => 'password',
        ])->assignRole('Super Admin');

        User::factory()->create([
            'name' => 'Nadia Rahman',
            'email' => 'editor@wanderlust.com',
        ])->assignRole('Editor');

        User::factory(3)->create()->each(fn (User $user) => $user->assignRole('Author'));
    }
}
