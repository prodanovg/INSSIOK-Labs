<?php

namespace App\Repositories\CourseRepository;

use App\Repositories\CourseRepository\CourseRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use App\Models\Course;

class CourseRepository implements CourseRepositoryInterface
{

    public function all(): Collection
    {
        // TODO: Implement all() method.
        return Course::all();
    }

    public function find(int $id): Course
    {
        // TODO: Implement find() method.
        return Course::query()->findOrFail($id);
    }

    public function create(array $data): Course
    {
        // TODO: Implement create() method.
        return Course::query()->create($data);
    }

    public function update(Course $course, array $data): Course
    {
        // TODO: Implement update() method.
        $course->update($data);
        return $course;
    }

    public function delete(Course $course): bool
    {
        // TODO: Implement delete() method.
        return $course->delete();
    }

    public function search(string $term): Collection
    {
        // TODO: Implement search() method.
        return Course::query()
            ->where('title', 'like', "%{$term}%")
            ->orWhere('category', 'like', "%{$term}%")
            ->get();
    }
}
