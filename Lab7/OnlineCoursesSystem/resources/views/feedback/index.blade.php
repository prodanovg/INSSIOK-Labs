@extends('layouts.app')

@section('content')
    <h2>{{ $course->title }}</h2>

    <p><strong>Category:</strong> {{ $course->category }}</p>
    <p><strong>Difficulty:</strong> {{ $course->difficulty_level }}</p>
    <p><strong>Price:</strong> {{ $course->price }} €</p>

    <hr>

    <h4>Feedbacks</h4>

    @foreach($course->feedbacks as $feedback)
        <div class="card mb-2">
            <div class="card-body">
                <strong>{{ $feedback->author_name }}</strong>
                <p>{{ $feedback->comment }}</p>
                <span class="badge bg-secondary">{{ $feedback->status }}</span>
            </div>
        </div>
    @endforeach

    <hr>

    <h4>Add Feedback</h4>

    <form method="POST" action="{{ route('feedback.store') }}">
        @csrf
        <input type="hidden" name="course_id" value="{{ $course->id }}">

        <div class="mb-2">
            <input name="author_name" class="form-control" placeholder="Your name">
        </div>

        <div class="mb-2">
            <textarea name="comment" class="form-control" placeholder="Comment"></textarea>
        </div>

        <div class="mb-2">
            <input type="number" name="score" min="1" max="10" class="form-control" placeholder="Score (1–10)">
        </div>

        <button class="btn btn-primary">Submit</button>
    </form>
@endsection
