@extends('layout')

@section('content')
    <h1>{{ $category->name }} — Details</h1>

    <table border="1">
        <tr>
            <th>Name</th>
            <td>{{ $category->name }}</td>
        </tr>
    </table>

    <h2>Recipes</h2>

    <table border="1">
        <thead>
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Ingredients</th>
            <th>Actions</th>
        </tr>
        </thead>

        <tbody>
        @foreach ($recipes as $recipe)
            <tr>
                <td>{{ $recipe->name }}</td>
                <td>{{ $recipe->description }}</td>
                <td>{{ $recipe->ingredients }}</td>

                <td>
                    <a href="{{ route('recipes.show', $recipe->id) }}">View</a>
                    <a href="{{ route('recipes.edit', $recipe->id) }}">Edit</a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <br>

    <a href="{{ route('categories.index') }}">Back to Categories</a>
@endsection
