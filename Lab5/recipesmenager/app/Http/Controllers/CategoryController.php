<?php

namespace App\Http\Controllers;

use App\Http\Requests\Category\CategoryStoreRequest;
use App\Http\Requests\Category\CategoryUpdateRequest;
use App\Repositories\CategoryRepositoryInterface;
use App\Repositories\RecipeRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected CategoryRepositoryInterface $categoryRepository;
    protected RecipeRepositoryInterface $recipeRepository;

    public function __construct(
        CategoryRepositoryInterface $categoryRepository,
        RecipeRepositoryInterface $recipeRepository
    ) {
        $this->categoryRepository = $categoryRepository;
        $this->recipeRepository = $recipeRepository;
    }

    public function index(Request $request)
    {
        $categories = $this->categoryRepository->paginateWithSearch(
            search: $request->get('search')
        );

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(CategoryStoreRequest $request): RedirectResponse
    {
        $this->categoryRepository->create($request->validated());

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function show(int $id)
    {
        $category = $this->categoryRepository->find($id);
        $recipes = $this->recipeRepository->getByCategory($id);

        return view('categories.show', compact('category', 'recipes'));
    }

    public function edit(int $id)
    {
        $category = $this->categoryRepository->find($id);

        return view('categories.edit', compact('category'));
    }

    public function update(CategoryUpdateRequest $request, int $id): RedirectResponse
    {
        $this->categoryRepository->update($id, $request->validated());

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->recipeRepository->deleteByCategory($id);
        $this->categoryRepository->delete($id);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
