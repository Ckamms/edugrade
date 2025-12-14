@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Grades</h1>
        <a href="{{ route('grades.create') }}" class="btn btn-primary">Add New Grade</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Subject</th>
                        <th>Midterm Grade</th>
                        <th>Final Grade</th>
                        <th>Overall Grade</th>
                        <th>Numerical Equivalent</th>
                        <th>Remarks</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($grades as $grade)
                        <tr>
                            <td>{{ $grade->student->student_id }}</td>
                            <td>{{ $grade->student->full_name }}</td>
                            <td>{{ $grade->subject->subject_code }}</td>
                            <td>{{ $grade->midterm_grade ?? 'N/A' }}</td>
                            <td>{{ $grade->final_grade ?? 'N/A' }}</td>
                            <td>{{ $grade->overall_grade ?? 'N/A' }}</td>
                            <td>{{ $grade->numerical_grade ?? 'N/A' }}</td>
                            <td>
                                @php
                                    $badgeColor = 'secondary';
                                    if ($grade->remarks == 'Passed') {
                                        $badgeColor = 'success';
                                    } elseif ($grade->remarks == 'Failed') {
                                        $badgeColor = 'danger';
                                    } elseif ($grade->remarks == 'Conditional') {
                                        $badgeColor = 'warning';
                                    } elseif (in_array($grade->remarks, ['Incomplete', 'Dropped'])) {
                                        $badgeColor = 'secondary';
                                    }
                                @endphp
                                <span class="badge bg-{{ $badgeColor }}">
                                    {{ $grade->remarks ?? 'Incomplete' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('grades.edit', $grade) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('grades.destroy', $grade) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">No grades found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            
            {{ $grades->links() }}
        </div>
    </div>

    <!-- Grading Scale Reference -->
    <div class="card mt-4">
        <div class="card-header">
            <h5>Grading Scale Reference</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>Grade</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>1.0</td><td>99-100%</td></tr>
                            <tr><td>1.1</td><td>98%</td></tr>
                            <tr><td>1.2</td><td>97%</td></tr>
                            <tr><td>1.3</td><td>96%</td></tr>
                            <tr><td>1.4</td><td>95%</td></tr>
                            <tr><td>1.5</td><td>94%</td></tr>
                            <tr><td>1.6</td><td>93%</td></tr>
                            <tr><td>1.7</td><td>92%</td></tr>
                            <tr><td>1.8</td><td>91%</td></tr>
                            <tr><td>1.9</td><td>90%</td></tr>
                            <tr><td>2.0</td><td>87-89%</td></tr>
                            <tr><td>2.1</td><td>86%</td></tr>
                            <tr><td>2.2</td><td>85%</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>Grade</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>2.3</td><td>84%</td></tr>
                            <tr><td>2.4</td><td>83%</td></tr>
                            <tr><td>2.5</td><td>82%</td></tr>
                            <tr><td>2.6</td><td>81%</td></tr>
                            <tr><td>2.7</td><td>80%</td></tr>
                            <tr><td>2.8</td><td>79%</td></tr>
                            <tr><td>2.9</td><td>78%</td></tr>
                            <tr><td>3.0</td><td>75-77%</td></tr>
                            <tr><td>4.0</td><td>Conditional</td></tr>
                            <tr><td>5.0</td><td>Failed</td></tr>
                            <tr><td>INC</td><td>Incomplete</td></tr>
                            <tr><td>DRP</td><td>Dropped</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="alert alert-info mt-3">
                <strong>Grading Criteria:</strong><br>
                • Mid-term Exam/Final Exam: 30%<br>
                • Performance Task: 40%<br>
                • Written Output: 30%<br><br>
                <strong>Overall Grade Distribution:</strong><br>
                • Mid-term Grade: 50%<br>
                • Final Grade: 50%
            </div>
        </div>
    </div>
</div>
@endsection