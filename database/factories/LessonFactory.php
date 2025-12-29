<?php

namespace Database\Factories;

use App\Models\Course;

use Illuminate\Database\Eloquent\Factories\Factory;

class LessonFactory extends Factory
{

    /**
     * Define the model's default state.
     */

    public function definition(): array
    {
        $type = fake()->randomElement(['text', 'video']);
        
        $videoSource = null;
        $content = '';

        if ($type === 'video') {
            $videoSource = 'upload';
            $content = 'videos/aurora/default-course.mp4';
        } else {
            $content = fake()->paragraphs(3, true);
        }

        return [
            'course_id' => Course::factory(), 
            'title' => fake()->sentence(4),
            'content' => $content,
            'type' => $type,
            'video_source' => $videoSource,
            'order' => fake()->numberBetween(1, 10),
        ];
    }

}