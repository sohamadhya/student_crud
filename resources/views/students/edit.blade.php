@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-warning">
        <h4>Edit Student</h4>
    </div>

    <div class="card-body">

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('students.update', $student->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" value="{{ $student->name }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ $student->email }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ $student->phone }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Course</label>
                <input type="text" name="course" class="form-control" value="{{ $student->course }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Current Photo</label><br>
                @if($student->photo)
                    <img src="/photos/{{ $student->photo }}" width="80" class="rounded border mb-2">
                @endif
                <input type="file" name="photo" class="form-control mt-2">
            </div>

            <button class="btn btn-primary">Update</button>
        </form>

    </div>
</div>
@endsection
