@extends('layouts.app')

@section('content')
    <h2>Feedback Detail</h2>

    <p><strong>Author:</strong> {{ $feedback->author_name }}</p>
    <p>{{ $feedback->comment }}</p>
    <p><strong>Score:</strong> {{ $feedback->score }}</p>
    <p><strong>Status:</strong> {{ $feedback->status }}</p>
@endsection
