@extends('layout')

@section('content')
    <h1>Recipe Details</h1>

    <div>
        <strong>Name:</strong> {{ $recipe->name }}
    </div>

    <div>
        <strong>Description:</strong> {{ $recipe->description }}
    </div>

    <div>
        <strong>Ingredients:</strong>
        <ul>
            @foreach(explode(',', $recipe->ingredients) as $ingredient)
                <li>{{ trim($ingredient) }}</li>
            @endforeach
        </ul>
    </div>

    <div>
        <strong>Category:</strong> {{ $recipe->category->name ?? 'No Category' }}
    </div>

    <div>
        <strong>Created At:</strong> {{ $recipe->created_at }}
    </div>

    <br>

    <a href="{{ route('recipes.edit', $recipe) }}">Edit</a>
    <br>
    <a href="{{ route('recipes.index') }}">Back to Recipes</a>
@endsection
