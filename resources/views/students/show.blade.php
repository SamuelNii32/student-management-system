@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Student Details</h4>
                        <a href="{{ route('students.index') }}" class="btn btn-outline-primary btn-sm">Back to Students</a>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Name:</strong></div>
                            <div class="col-sm-8">{{ $student->name }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Email:</strong></div>
                            <div class="col-sm-8">{{ $student->email }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Enrolled Courses:</strong></div>
                            <div class="col-sm-8">
                                @if($student->courses->count() > 0)
                                    @foreach($student->courses as $course)
                                        <a href="{{ route('courses.show', $course->id) }}" class="badge bg-primary text-decoration-none me-1 mb-1">
                                            {{ $course->name }}
                                            @if($course->professor)
                                                <small>(Prof. {{ $course->professor->name }})</small>
                                            @endif
                                        </a>
                                    @endforeach
                                @else
                                    <span class="text-muted">Not enrolled in any courses</span>
                                @endif
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary">Edit</a>
                            <form action="{{ route('students.trash', $student->id) }}" method="POST" class="d-inline" 
                                  onsubmit="return confirm('Are you sure you want to delete this student?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection