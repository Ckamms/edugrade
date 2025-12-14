@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Student Details</h1>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to List</a>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h4>Personal Information</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Student ID:</strong> {{ $student->student_id }}</p>
                    <p><strong>Full Name:</strong> {{ $student->full_name }}</p>
                    <p><strong>Email:</strong> {{ $student->email }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Course:</strong> {{ $student->course }}</p>
                    <p><strong>Year Level:</strong> {{ $student->year_level }}</p>
                    <p><strong>Created:</strong> {{ $student->created_at->format('M d, Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4>Grades</h4>
        </div>
        <div class="card-body">
            @if($student->grades->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>Subject Code</th>
                            <th>Subject Name</th>
                            <th>Prelim</th>
                            <th>Midterm</th>
                            <th>Final</th>
                            <th>Overall</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($student->grades as $grade)
                            <tr>
                                <td>{{ $grade->subject->subject_code }}</td>
                                <td>{{ $grade->subject->subject_name }}</td>
                                <td>{{ $grade->prelim_grade ?? 'N/A' }}</td>
                                <td>{{ $grade->midterm_grade ?? 'N/A' }}</td>
                                <td>{{ $grade->final_grade ?? 'N/A' }}</td>
                                <td>{{ $grade->overall_grade ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ $grade->remarks == 'Passed' ? 'success' : 'danger' }}">
                                        {{ $grade->remarks ?? 'Incomplete' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-center">No grades recorded yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection