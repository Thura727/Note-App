@extends('notes.layout.master')
@section('title' , 'index page')
@section('content')

<div class="container mt-3">
    <div class="row">
    @foreach ($notes as $note)
        <div class="col-md-4 mb-4">
            <div class="card shadow-lg border-0 rounded-4 h-100">

                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">{{ $note->title }}</h5>
                </div>

                <div class="card-body d-flex flex-column">
                    <p class="card-text text-muted">
                        {{ Str::limit($note->content, 120) }}
                    </p>

                    <div class="mt-auto">
                        <a href="{{ route('notes.show', $note->id) }}"
                           class="btn btn-primary btn-sm">
                            Show
                        </a>

                        <a href="{{ route('notes.edit', $note->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('notes.destroy', $note->id) }}"
                              method="POST"
                              class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this note?')">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card-footer text-muted small">
                    Created: {{ $note->created_at->format('d M Y') }}
                </div>

            </div>
        </div>
    @endforeach
</div>
</div>

@endsection
