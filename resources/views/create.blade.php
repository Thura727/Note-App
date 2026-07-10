@extends('notes.layout.master')
@section('title' , 'create page')
@section('content')

    <div class="container">
        <h1  class="mt-4">Create Note</h1>

        <form action="{{ route('notes.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>

            <div class="mb-3">
                <label for="content" class="form-label">Content</label>
                <textarea class="form-control" id="content" name="content" rows="5" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Save Note</button>
        </form>

@endsection
