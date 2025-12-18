<?php

namespace App\Repositories\FeedbackRepository;
use App\Models\Feedback;
use Illuminate\Database\Eloquent\Collection;

interface FeedbackRepositoryInterface
{
    public function all(): Collection;

    public function find(int $id): Feedback;

    public function create(array $data): Feedback;

//    public function getByCourse(int $courseId, ?string $status = null): Collection;

    public function filterByStatus(string $status): Collection;

}
