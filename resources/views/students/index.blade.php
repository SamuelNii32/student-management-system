@extends('layouts.admin')

@section('content')
    <div class="row">
        <div class="col d-flex justify-content-between align-items-center">
            <h1 class="display-2">All Students</h1>
            <a href="{{ route('students.create') }}" class="btn btn-success">Create New Student</a>
        </div>
    </div>
    
    <div class="row">
        @forelse($students as $student)
            <div class="col-md-4 mb-3">
                <div class="card" style="width: 18rem;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $student->name }}</h5>
                        <p class="card-text">
                            <strong>Email:</strong> {{ $student->email }}
                        </p>
                        <p class="card-text">
                            <small class="text-muted">
                                <strong>Enrolled Courses:</strong> {{ $student->courses->count() }}
                                @if($student->courses->count() > 0)
                                    <br>
                                    @foreach($student->courses->take(2) as $course)
                                        <span class="badge bg-info me-1">{{ $course->name }}</span>
                                    @endforeach
                                    @if($student->courses->count() > 2)
                                        <span class="text-muted">+{{ $student->courses->count() - 2 }} more</span>
                                    @endif
                                @endif
                            </small>
                        </p>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="{{ route('students.show', $student->id) }}" class="btn btn-sm btn-info">View</a>
                            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('students.trash', $student->id) }}" method="POST" class="d-inline" 
                                  onsubmit="return confirm('Are you sure you want to delete this student?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    <h4>No Students Found</h4>
                    <p>There are no students in the system yet. <a href="{{ route('students.create') }}">Create the first student</a>.</p>
                </div>
            </div>
        @endforelse
    </div>
@endsection