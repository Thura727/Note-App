@extends('notes.layout.master')

@section('title', 'Show Note')

@section('content')

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow-lg border-0 rounded-4">

                <div class="card-header bg-primary text-white">
                    <h2 class="mb-0">{{ $note->title }}</h2>
                </div>

                <div class="card-body">

                    <h5 class="text-muted mb-3">Note Details</h5>

                    <p class="card-text fs-5">
                        {{ $note->content }}
                    </p>

                    <hr>

                    <p class="text-muted">
                        <strong>Created:</strong>
                        {{ $note->created_at->format('d M Y, h:i A') }}
                    </p>

                    <p class="text-muted">
                        <strong>Updated:</strong>
                        {{ $note->updated_at->format('d M Y, h:i A') }}
                    </p>

                </div>

                <div class="card-footer">

                    <a href="{{ route('notes.index') }}"
                       class="btn btn-secondary">
                        Back
                    </a>

                    <a href="{{ route('notes.edit', $note->id) }}"
                       class="btn btn-warning">
                        Edit
                    </a>

                    <form action="{{ route('notes.destroy', $note->id) }}"
                          method="POST"
                          class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger"
                                onclick="return confirm('Are you sure you want to delete this note?')">
                            Delete
                        </button>
                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
