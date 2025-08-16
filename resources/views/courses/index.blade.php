@extends('layouts.admin')

@section('content')
    <div class="row">
        <div class="col d-flex justify-content-between align-items-center">
            <h1 class="display-2">
                View all Courses
            </h1>
            <a href="{{ route('courses.create') }}" class="btn btn-success">Create New Course</a>
        </div>
    </div>
    <div class="row">
        @foreach($courses as $course)
        <div class="col-md-4 mb-3">
            <div class="card" style="width: 18rem;">
                <div class="card-body">
                    <h5 class="card-title">{{ $course->name }}</h5>
                    <p class="card-text">{{ Str::limit($course->description, 100) }}</p>
                    <p class="card-text">
                        <small class="text-muted">
                            <strong>Professor:</strong> 
                            @if($course->professor)
                                {{ $course->professor->name }}
                            @else
                                Not assigned
                            @endif
                        </small>
                    </p>
                    <p class="card-text">
                        <small class="text-muted">
                            <strong>Students:</strong> {{ $course->students->count() }} enrolled
                        </small>
                    </p>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('courses.show', $course->id) }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('courses.trash', $course->id) }}" method="POST" class="d-inline" 
                              onsubmit="return confirm('Are you sure you want to delete this course?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endsection
