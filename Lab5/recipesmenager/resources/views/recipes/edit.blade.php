@extends('layout')

@section('content')
    <h1>Edit Recipe</h1>

    <form method="POST" action="{{ route('recipes.update', $recipe) }}">
        @csrf
        @method('PUT')

        <div>
            <label for="name">Recipe Name:</label>
            <input type="text" name="name" id="name"
                   value="{{ old('name', $recipe->name) }}">
            @error('name')
            <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="description">Description:</label>
            <textarea name="description" id="description">{{ old('description', $recipe->description) }}</textarea>
            @error('description')
            <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="ingredients">Ingredients (comma separated):</label>
            <input type="text" name="ingredients" id="ingredients"
                   value="{{ old('ingredients', $recipe->ingredients) }}">
            @error('ingredients')
            <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="category_id">Category:</label>
            <select name="category_id" id="category_id">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $recipe->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
            <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit">Update Recipe</button>
    </form>

    <a href="{{ route('recipes.index') }}">Back to Recipes</a>
@endsection
