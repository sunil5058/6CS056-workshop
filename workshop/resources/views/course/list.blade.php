@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<h1>Courses</h1>

<a href="{{ route('courses.create') }}" class="btn">
    Create Course
</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Duration</th>
            <th>Fee</th>
            <th>Difficulty</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($courses as $course)
            <tr>
                <td>{{ $course->id }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->duration }}</td>
                <td>Rs. {{ number_format($course->fee, 2) }}</td>
                <td>{{ $course->difficulty }}</td>

                <td>
                    <a href="{{ route('courses.show', $course) }}">
                        View
                    </a>

                    <a href="{{ route('courses.edit', $course) }}">
                        Edit
                    </a>

                    <form
                        action="{{ route('courses.destroy', $course) }}"
                        method="POST"
                        class="inline-form"
                        onsubmit="return confirm('Delete this course?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="danger">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No courses found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection