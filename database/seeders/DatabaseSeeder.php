<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run every seeder in the correct order.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            UsersSeeder::class,
            CategoriesSeeder::class,
            TagsSeeder::class,
            PostsSeeder::class,
            CommentsSeeder::class,
            ContactMessagesSeeder::class,
            SubscribersSeeder::class,
            SettingsSeeder::class,
        ]);
    }
}
