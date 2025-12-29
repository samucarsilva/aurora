<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{

    /**
     * Define the model's default state.
     */

    public function definition(): array
    {
       $title = fake()->unique()->sentence(3);

        return [
            'title' => $title,
            'description' => fake()->paragraph(3),
            'is_published' => fake()->boolean(80),
        ];
    }

}