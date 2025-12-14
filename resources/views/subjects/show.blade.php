@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Subject Details</h1>
        <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Back to List</a>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h4>{{ $subject->subject_code }} - {{ $subject->subject_name }}</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Subject Code:</strong> {{ $subject->subject_code }}</p>
                    <p><strong>Subject Name:</strong> {{ $subject->subject_name }}</p>
                    <p><strong>Units:</strong> {{ $subject->units }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Professor:</strong> {{ $subject->professor->name }}</p>
                    <p><strong>Description:</strong> {{ $subject->description ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4>Enrolled Students & Grades</h4>
        </div>
        <div class="card-body">
            @if($subject->grades->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Student Name</th>
                            <th>Prelim</th>
                            <th>Midterm</th>
                            <th>Final</th>
                            <th>Overall</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subject->grades as $grade)
                            <tr>
                                <td>{{ $grade->student->student_id }}</td>
                                <td>{{ $grade->student->full_name }}</td>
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
                <p class="text-center">No students enrolled yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection