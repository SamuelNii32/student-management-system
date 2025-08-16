@extends('layouts.admin')

@section('content')
    <div class="row">
        <div class="col">
            <h1 class="display-2">Course Details</h1>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary mb-3">← Back to Courses</a>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $course->name }}</h5>
                    <p class="card-text">{{ $course->description }}</p>
                    <p class="card-text">
                        <strong>Professor:</strong> 
                        @if($course->professor)
                            <a href="{{ route('professors.show', $course->professor->id) }}" class="badge bg-success text-decoration-none">
                                {{ $course->professor->name }}
                            </a>
                        @else
                            <span class="text-muted">No professor assigned</span>
                        @endif
                    </p>
                    <p class="card-text">
                        <strong>Enrolled Students:</strong>
                        @if($course->students->count() > 0)
                            @foreach($course->students as $student)
                                <span class="badge bg-info me-1">{{ $student->name }}</span>
                            @endforeach
                        @else
                            <span class="text-muted">No students enrolled</span>
                        @endif
                    </p>
                    <div class="d-flex gap-2">
                        <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-primary">Edit</a>
                        <form action="{{ route('courses.trash', $course->id) }}" method="POST" class="d-inline" 
                              onsubmit="return confirm('Are you sure you want to delete this course?');">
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
