<?php
namespace App\Repositories\FeedbackRepository;

use App\Models\Feedback;
use App\Repositories\FeedbackRepository\FeedbackRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class FeedbackRepository implements FeedbackRepositoryInterface
{

    public function all(): Collection
    {
        // TODO: Implement all() method.
        return Feedback::all();
    }

    public function find(int $id): Feedback
    {
        // TODO: Implement find() method.
        return Feedback::query()->findOrFail($id);
    }

    public function create(array $data): Feedback
    {
        // TODO: Implement create() method.
        return Feedback::query()->create($data);
    }

//    public function getByCourse(int $courseId, ?string $status = null): Collection
//    {
//        $query = feedback::where('course_id', $courseId);
//
//        if ($status) {
//            $query->where('status', $status);
//        }
//
//        return $query->get();
//    }
    public function filterByStatus(string $status): Collection
    {
        return Feedback::where('status', $status)->get();
    }

}
