<?php

namespace App\Http\Controllers;

use App\Http\Requests\Recipe\RecipeStoreRequest;
use App\Http\Requests\Recipe\RecipeUpdateRequest;
use App\Repositories\CategoryRepositoryInterface;
use App\Repositories\RecipeRepositoryInterface;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    protected RecipeRepositoryInterface $recipes;
    protected CategoryRepositoryInterface $categories;

    public function __construct(
        RecipeRepositoryInterface $recipes,
        CategoryRepositoryInterface $categories
    ) {
        $this->recipes = $recipes;
        $this->categories = $categories;
    }

    public function index(Request $request)
    {
        $recipes = $this->recipes->paginateWithFilters(
            search: $request->get('search'),
            categoryId: $request->get('category_id'),
            perPage: 10
        );

        $categories = $this->categories->all();

        return view('recipes.index', compact('recipes', 'categories'));
    }

    public function create()
    {
        $categories = $this->categories->all();
        return view('recipes.create', compact('categories'));
    }

    public function store(RecipeStoreRequest $request)
    {
        $this->recipes->create($request->validated());

        return redirect()
            ->route('recipes.index')
            ->with('success', 'Recipe created successfully.');
    }

    public function show($id)
    {
        $recipe = $this->recipes->find($id);
        return view('recipes.show', compact('recipe'));
    }

    public function edit($id)
    {
        $recipe = $this->recipes->find($id);
        $categories = $this->categories->all();

        return view('recipes.edit', compact('recipe', 'categories'));
    }

    public function update(RecipeUpdateRequest $request, string $id)
    {

        $this->recipes->update($id, $request->validated());

        return redirect()
            ->route('recipes.index')
            ->with('success', 'Recipe updated successfully.');
    }

    public function destroy($id)
    {
        $this->recipes->delete($id);

        return redirect()
            ->route('recipes.index')
            ->with('success', 'Recipe deleted successfully.');
    }
}
