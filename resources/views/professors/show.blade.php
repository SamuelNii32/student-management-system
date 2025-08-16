@extends('layouts.admin')

@section('content')
    <div class="row">
        <div class="col">
            <h1 class="display-2">Professor Details</h1>
            <a href="{{ route('professors.index') }}" class="btn btn-secondary mb-3">← Back to Professors</a>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $professor->name }}</h5>
                    <p class="card-text">
                        <strong>Email:</strong> {{ $professor->email }}<br>
                        <strong>Department:</strong> {{ $professor->department }}<br>
                        <strong>Assigned Course:</strong> 
                        @if($professor->course)
                            <a href="{{ route('courses.show', $professor->course->id) }}" class="badge bg-primary text-decoration-none">
                                {{ $professor->course->name }}
                            </a>
                        @else
                            <span class="text-muted">No course assigned</span>
                        @endif
                    </p>
                    <div class="d-flex gap-2">
                        <a href="{{ route('professors.edit', $professor->id) }}" class="btn btn-primary">Edit</a>
                        <form action="{{ route('professors.destroy', $professor->id) }}" method="POST" class="d-inline" 
                              onsubmit="return confirm('Are you sure you want to delete this professor?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
