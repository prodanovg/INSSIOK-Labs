@extends('layout')

@section('content')
    <h1>Recipes</h1>

    <form method="GET" action="{{ route('recipes.index') }}">
        <label for="category_id">Filter by Category:</label>
        <select name="category_id" id="category_id">
            <option value="">All</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <button type="submit">Filter</button>
    </form>

    <a href="{{ route('recipes.create') }}">
        <button>Create Recipe</button>
    </a>

    <table border="1">
        <thead>
        <tr>
            <th>Name</th>
            <th>Category</th>
            <th>Created at</th>
            <th>Actions</th>
        </tr>
        </thead>

        <tbody>
        @foreach ($recipes as $recipe)
            <tr>
                <td>{{ $recipe->name }}</td>

                <td>
                    @if($recipe->category)
                        <a href="{{ route('categories.show', $recipe->category->id) }}">
                            {{ $recipe->category->name }}
                        </a>
                    @else
                        No category
                    @endif
                </td>

                <td>{{ $recipe->created_at }}</td>

                <td>
                    <a href="{{ route('recipes.show', $recipe->id) }}">View</a>
                    <a href="{{ route('recipes.edit', $recipe->id) }}">Edit</a>

                    <form action="{{ route('recipes.destroy', $recipe->id) }}"
                          method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $recipes->appends(request()->query())->links() }}
@endsection
