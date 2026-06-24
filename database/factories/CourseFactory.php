<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);
        return [
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 99999),
            'short_description' => fake()->sentence(12),
            'description' => fake()->paragraphs(3, true),
            'objectives' => [fake()->sentence(), fake()->sentence(), fake()->sentence()],
            'prerequisites' => [fake()->sentence()],
            'level' => fake()->randomElement(['beginner', 'intermediate', 'advanced']),
            'duration_minutes' => fake()->numberBetween(60, 1200),
            'price' => fake()->randomElement([0, 0, 0, 150000, 250000]),
            'is_free' => fake()->boolean(70),
            'status' => fake()->randomElement(['draft', 'published', 'published']),
        ];
    }
}
