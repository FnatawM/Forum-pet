<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Category::factory(100)->create();
        $tags = Tag::factory(100)->create();
        $posts = Post::factory(2000)->create();
        foreach ($posts as $post) {
            $tagIds = $tags->random()->pluck('id')->toArray();
            $post->tags()->attach($tagIds);
        }
    }
}
