@extends('layouts.admin')

@section('content')
    <div class="row">
        <div class="col">
            <h1 class="display-2">Edit Professor</h1>
            <a href="{{ route('professors.index') }}" class="btn btn-secondary mb-3">← Back to Professors</a>
        </div>
    </div>
    <div class="row">
        <div class="col-md-8">
            <form action="{{ route('professors.update', $professor->id) }}" method="POST">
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
                    <label for="name" class="form-label">Professor Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $professor->name) }}" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $professor->email) }}" required>
                </div>
                <div class="mb-3">
                    <label for="department" class="form-label">Department</label>
                    <input type="text" class="form-control" id="department" name="department" value="{{ old('department', $professor->department) }}" required>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Professor</button>
                    <a href="{{ route('professors.show', $professor->id) }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
