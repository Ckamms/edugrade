@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Grade</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('grades.update', $grade) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="student_id" class="form-label">Student</label>
                    <select class="form-control @error('student_id') is-invalid @enderror" 
                            id="student_id" name="student_id" required>
                        <option value="">Select Student</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" 
                                {{ old('student_id', $grade->student_id) == $student->id ? 'selected' : '' }}>
                                {{ $student->student_id }} - {{ $student->full_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('student_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="subject_id" class="form-label">Subject</label>
                    <select class="form-control @error('subject_id') is-invalid @enderror" 
                            id="subject_id" name="subject_id" required>
                        <option value="">Select Subject</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" 
                                {{ old('subject_id', $grade->subject_id) == $subject->id ? 'selected' : '' }}>
                                {{ $subject->subject_code }} - {{ $subject->subject_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('subject_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <h5 class="mt-4 mb-3">Midterm Grade Components</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="midterm_exam" class="form-label">Midterm Exam (30%)</label>
                        <input type="number" step="0.01" min="0" max="100" 
                               class="form-control @error('midterm_exam') is-invalid @enderror" 
                               id="midterm_exam" name="midterm_exam" 
                               value="{{ old('midterm_exam', $grade->midterm_exam) }}">
                        @error('midterm_exam')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="midterm_performance" class="form-label">Performance Task (40%)</label>
                        <input type="number" step="0.01" min="0" max="100" 
                               class="form-control @error('midterm_performance') is-invalid @enderror" 
                               id="midterm_performance" name="midterm_performance" 
                               value="{{ old('midterm_performance', $grade->midterm_performance) }}">
                        @error('midterm_performance')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="midterm_written" class="form-label">Written Output (30%)</label>
                        <input type="number" step="0.01" min="0" max="100" 
                               class="form-control @error('midterm_written') is-invalid @enderror" 
                               id="midterm_written" name="midterm_written" 
                               value="{{ old('midterm_written', $grade->midterm_written) }}">
                        @error('midterm_written')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <h5 class="mt-4 mb-3">Final Grade Components</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="final_exam" class="form-label">Final Exam (30%)</label>
                        <input type="number" step="0.01" min="0" max="100" 
                               class="form-control @error('final_exam') is-invalid @enderror" 
                               id="final_exam" name="final_exam" 
                               value="{{ old('final_exam', $grade->final_exam) }}">
                        @error('final_exam')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="final_performance" class="form-label">Performance Task (40%)</label>
                        <input type="number" step="0.01" min="0" max="100" 
                               class="form-control @error('final_performance') is-invalid @enderror" 
                               id="final_performance" name="final_performance" 
                               value="{{ old('final_performance', $grade->final_performance) }}">
                        @error('final_performance')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="final_written" class="form-label">Written Output (30%)</label>
                        <input type="number" step="0.01" min="0" max="100" 
                               class="form-control @error('final_written') is-invalid @enderror" 
                               id="final_written" name="final_written" 
                               value="{{ old('final_written', $grade->final_written) }}">
                        @error('final_written')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="alert alert-info">
                    <strong>Current Grades:</strong><br>
                    • Midterm Grade: {{ $grade->midterm_grade ?? 'Not calculated' }}<br>
                    • Final Grade: {{ $grade->final_grade ?? 'Not calculated' }}<br>
                    • Overall Grade: {{ $grade->overall_grade ?? 'Not calculated' }}%<br>
                    • Numerical Grade: {{ $grade->numerical_grade ?? 'Not calculated' }}<br>
                    • Remarks: {{ $grade->remarks ?? 'Incomplete' }}
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Grade</button>
                    <a href="{{ route('grades.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection