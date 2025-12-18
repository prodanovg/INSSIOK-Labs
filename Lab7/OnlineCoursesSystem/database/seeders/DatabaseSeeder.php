<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Feedback;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        Course::factory()
            ->count(5)
            ->create()
            ->each(function ($course) {
                Feedback::factory()
                    ->count(3)
                    ->create([
                        'course_id' => $course->id,
                    ]);
            });
    }
}
