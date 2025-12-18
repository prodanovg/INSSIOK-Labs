<?php

namespace App\Repositories;

use App\Models\Recipe;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface RecipeRepositoryInterface
{
    public function all(): Collection;

    public function paginateWithFilters(?string $search, ?int $categoryId, int $perPage = 10): LengthAwarePaginator;

    public function find(int $id): Recipe;

    public function create(array $data): Recipe;

    public function update(int $id, array $data): Recipe;

    public function delete(int $id): bool;

    public function getByCategory(int $categoryId): Collection;

    public function deleteByCategory(int $categoryId): bool;
}
