@extends('layouts.app')

@section('content')
    <h2>Edit Course</h2>

    <form method="POST" action="{{ route('courses.update', $course->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input
                type="text"
                name="title"
                class="form-control"
                value="{{ old('title', $course->title) }}"
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <input
                type="text"
                name="category"
                class="form-control"
                value="{{ old('category', $course->category) }}"
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Difficulty Level</label>
            <select name="difficulty_level" class="form-control">
                <option value="beginner" @selected($course->difficulty_level === 'beginner')>
                    Beginner
                </option>
                <option value="intermediate" @selected($course->difficulty_level === 'intermediate')>
                    Intermediate
                </option>
                <option value="advanced" @selected($course->difficulty_level === 'advanced')>
                    Advanced
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Price (€)</label>
            <input
                type="number"
                step="0.01"
                name="price"
                class="form-control"
                value="{{ old('price', $course->price) }}"
            >
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
