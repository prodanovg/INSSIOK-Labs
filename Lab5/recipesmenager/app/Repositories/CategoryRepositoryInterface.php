<?php

namespace App\Repositories;

use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface CategoryRepositoryInterface
{
    public function all(): Collection;

    public function paginateWithSearch(?string $search): LengthAwarePaginator;

    public function find(int $id): Category;

    public function create(array $data): Category;

    public function update(int   $id, array $data): Category;

    public function delete(int $id): bool;
}
