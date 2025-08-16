@extends('layouts.admin')

@section('content')
    <div class="row">
        <div class="col d-flex justify-content-between align-items-center">
            <h1 class="display-2">
                View all Professors
            </h1>
            <a href="{{ route('professors.create') }}" class="btn btn-success">Create New Professor</a>
        </div>
    </div>
    <div class="row">
        @foreach($professors as $professor)
        <div class="col-md-4 mb-3">
            <div class="card" style="width: 18rem;">
                <div class="card-body">
                    <h5 class="card-title">{{ $professor->name }}</h5>
                    <p class="card-text">
                        <strong>Email:</strong> {{ $professor->email }}<br>
                        <strong>Department:</strong> {{ $professor->department }}<br>
                        <strong>Course:</strong> 
                        @if($professor->course)
                            <span class="badge bg-primary">{{ $professor->course->name }}</span>
                        @else
                            <span class="text-muted">No course assigned</span>
                        @endif
                    </p>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('professors.show', $professor->id) }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ route('professors.edit', $professor->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('professors.destroy', $professor->id) }}" method="POST" class="d-inline" 
                              onsubmit="return confirm('Are you sure you want to delete this professor?');">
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
