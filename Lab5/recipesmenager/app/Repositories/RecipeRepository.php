<?php

namespace App\Repositories;

use App\Models\Recipe;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class RecipeRepository implements RecipeRepositoryInterface
{
    public function all(): Collection
    {
        return Recipe::all();
    }

    public function paginateWithFilters(?string $search, ?int $categoryId, ?int $perPage = 10): LengthAwarePaginator
    {
        return Recipe::query()
            ->when($search, fn($query) =>
            $query->where('name', 'like', "%{$search}%")
            )
            ->when($categoryId, fn($query) =>
            $query->where('category_id', $categoryId)
            )
            ->latest()
            ->paginate($perPage);
    }

    public function find(int $id): Recipe
    {
        return Recipe::findOrFail($id);
    }

    public function create(array $data): Recipe
    {
        return Recipe::create($data);
    }

    public function update(int $id, array $data): Recipe
    {
        $recipe = Recipe::findOrFail($id);
        $recipe->update($data);
        return $recipe;
    }

    public function delete(int $id): bool
    {
        return Recipe::findOrFail($id)->delete();
    }

    public function getByCategory(int $categoryId): Collection
    {
        return Recipe::where('category_id', $categoryId)->get();
    }

    public function deleteByCategory(int $categoryId): bool
    {
        return Recipe::where('category_id', $categoryId)->delete() > 0;
    }
}
