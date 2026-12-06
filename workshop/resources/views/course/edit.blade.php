@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<h1>Edit Course</h1>

<form action="{{ route('courses.update', $course) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Course Name</label>

        <input
            type="text"
            name="name"
            value="{{ old('name', $course->name) }}"
            required
        >
    </div>

    <div class="form-group">
        <label>Duration</label>

        <input
            type="text"
            name="duration"
            value="{{ old('duration', $course->duration) }}"
            required
        >
    </div>

    <div class="form-group">
        <label>Fee</label>

        <input
            type="number"
            name="fee"
            step="0.01"
            min="0"
            value="{{ old('fee', $course->fee) }}"
            required
        >
    </div>

    <div class="form-group">
        <label>Difficulty</label>

        <select name="difficulty" required>
            @foreach(['Beginner', 'Intermediate', 'Advanced'] as $difficulty)
                <option
                    value="{{ $difficulty }}"
                    @selected(old('difficulty', $course->difficulty) === $difficulty)
                >
                    {{ $difficulty }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit">Update Course</button>

    <a href="{{ route('courses.index') }}">Cancel</a>
</form>

@endsection