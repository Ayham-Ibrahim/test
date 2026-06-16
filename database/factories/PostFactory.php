<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    protected $model = Post::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence, // Random sentence for title
            'content' => $this->faker->paragraph, // Random paragraph for content
            'published_at' => $this->faker->dateTimeBetween('-1 year', 'now'), // Random date within the past year
            'category_id' => Category::factory(),
        ];
    }
}
