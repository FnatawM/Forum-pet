<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    protected $model = Post::class;
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(5),
            'content' => $this->faker->paragraph(),
            'image' => $this->faker->imageUrl(),
            'likes' => $this->faker->randomDigit(),
            'is_published' => $this->faker->boolean(),
            'category_id' => Category::all()->random()->id,
        ];
    }
}
