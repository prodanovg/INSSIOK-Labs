<?php

namespace Database\Factories;
use App\Enums\FeedbackStatusEnum;
use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Feedback>
 */
class FeedbackFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'author_name' => $this->faker->name(),
            'comment' => $this->faker->sentence(),
            'score' => $this->faker->numberBetween(1, 10),
            'status' => FeedbackStatusEnum::NEW->value,
            'course_id' => Course::factory(),
        ];
    }
}
