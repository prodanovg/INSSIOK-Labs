<?php

namespace App\Observers;

use App\Models\Category;

class CategoryObserver
{
    /**
     * Handle the Category "created" event.
     */
    public function created(Category $category): void
    {
//        info("Category created: {$category->name}");
        \Log::channel('daily')->info("New category added: {$category->name}");

    }

    /**
     * Handle the Category "updated" event.
     */
    public function updated(Category $category): void
    {
//        info("Category updated: {$category->name}");
        $category->name = ucfirst(strtolower($category->name));

    }

    /**
     * Handle the Category "deleted" event.
     */
    public function deleted(Category $category): void
    {
//        info("Category deleted: {$category->name}");
        Log::channel('daily')->warning("Category deleted: {$category->name}");

    }

    /**
     * Handle the Category "restored" event.
     */
    public function restored(Category $category): void
    {
        //
    }

    /**
     * Handle the Category "force deleted" event.
     */
    public function forceDeleted(Category $category): void
    {
        //
    }
}
