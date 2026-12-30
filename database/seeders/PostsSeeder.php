<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = Tag::all();

        Post::factory(20)
            ->recycle(User::all())
            ->recycle(Category::all())
            ->create()
            ->each(fn (Post $post) => $post->tags()->attach($tags->random(3)));
    }
}
