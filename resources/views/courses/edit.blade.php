@extends('layouts.admin')

@section('content')
    <div class="row">
        <div class="col">
            <h1 class="display-2">Edit Course</h1>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary mb-3">← Back to Courses</a>
        </div>
    </div>
    <div class="row">
        <div class="col-md-8">
            <form action="{{ route('courses.update', $course->id) }}" method="POST">
                @method('PUT')
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                        </ul>
                    </div>
                @endif
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Course Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $course->name) }}" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Course Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description', $course->description) }}</textarea>
                </div>
                <div class="mb-3">
                    <label for="professor_id" class="form-label">Professor</label>
                    <select class="form-control" id="professor_id" name="professor_id">
                        <option value="">Select a Professor (Optional)</option>
                        @foreach($professors as $professor)
                            <option value="{{ $professor->id }}" 
                                {{ old('professor_id', $course->professor_id) == $professor->id ? 'selected' : '' }}>
                                {{ $professor->name }} - {{ $professor->department }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Course</button>
                    <a href="{{ route('courses.show', $course->id) }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
