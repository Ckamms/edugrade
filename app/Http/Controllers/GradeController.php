<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GradeController extends Controller
{
    public function index()
    {
        $grades = Grade::with(['student', 'subject'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('grades.index', compact('grades'));
    }

    public function create()
    {
        $students = Student::all();
        $subjects = Subject::all();
        
        return view('grades.create', compact('students', 'subjects'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'student_id' => 'required|exists:students,id',
                'subject_id' => 'required|exists:subjects,id',
                'midterm_exam' => 'nullable|numeric|min:0|max:100',
                'midterm_performance' => 'nullable|numeric|min:0|max:100',
                'midterm_written' => 'nullable|numeric|min:0|max:100',
                'final_exam' => 'nullable|numeric|min:0|max:100',
                'final_performance' => 'nullable|numeric|min:0|max:100',
                'final_written' => 'nullable|numeric|min:0|max:100',
            ]);

            // Check for duplicate grade entry
            $existingGrade = Grade::where('student_id', $validated['student_id'])
                ->where('subject_id', $validated['subject_id'])
                ->first();

            if ($existingGrade) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'A grade record already exists for this student and subject.');
            }

            // Calculate all grades before saving
            $validated = $this->calculateGrades($validated);

            Grade::create($validated);
            Log::info('Grade created for student: ' . $validated['student_id']);

            return redirect()
                ->route('grades.index')
                ->with('success', 'Grade created successfully.');
                
        } catch (\Exception $e) {
            Log::error('Error creating grade: ' . $e->getMessage());
            return back()
                ->with('error', 'Error creating grade: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(Grade $grade)
    {
        $grade->load(['student', 'subject']);
        return view('grades.show', compact('grade'));
    }

    public function edit(Grade $grade)
    {
        $students = Student::all();
        $subjects = Subject::all();
        
        return view('grades.edit', compact('grade', 'students', 'subjects'));
    }

    public function update(Request $request, Grade $grade)
    {
        try {
            $validated = $request->validate([
                'student_id' => 'required|exists:students,id',
                'subject_id' => 'required|exists:subjects,id',
                'midterm_exam' => 'nullable|numeric|min:0|max:100',
                'midterm_performance' => 'nullable|numeric|min:0|max:100',
                'midterm_written' => 'nullable|numeric|min:0|max:100',
                'final_exam' => 'nullable|numeric|min:0|max:100',
                'final_performance' => 'nullable|numeric|min:0|max:100',
                'final_written' => 'nullable|numeric|min:0|max:100',
            ]);

            // Check for duplicate grade entry (excluding current grade)
            $existingGrade = Grade::where('student_id', $validated['student_id'])
                ->where('subject_id', $validated['subject_id'])
                ->where('id', '!=', $grade->id)
                ->first();

            if ($existingGrade) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'A grade record already exists for this student and subject.');
            }

            // Calculate all grades before updating
            $validated = $this->calculateGrades($validated);

            $grade->update($validated);
            Log::info('Grade updated for student: ' . $grade->student_id);

            return redirect()
                ->route('grades.index')
                ->with('success', 'Grade updated successfully.');
                
        } catch (\Exception $e) {
            Log::error('Error updating grade: ' . $e->getMessage());
            return back()
                ->with('error', 'Error updating grade: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(Grade $grade)
    {
        try {
            $grade->delete();
            Log::info('Grade deleted: ' . $grade->id);

            return redirect()
                ->route('grades.index')
                ->with('success', 'Grade deleted successfully.');
                
        } catch (\Exception $e) {
            Log::error('Error deleting grade: ' . $e->getMessage());
            return back()
                ->with('error', 'Error deleting grade: ' . $e->getMessage());
        }
    }

    /**
     * Calculate all grade components
     */
    private function calculateGrades(array $data)
    {
        // Calculate Midterm Grade (30% exam, 40% performance, 30% written)
        if (isset($data['midterm_exam']) && isset($data['midterm_performance']) && isset($data['midterm_written'])) {
            $data['midterm_grade'] = round(
                ($data['midterm_exam'] * 0.30) + 
                ($data['midterm_performance'] * 0.40) + 
                ($data['midterm_written'] * 0.30), 
                2
            );
        } else {
            $data['midterm_grade'] = null;
        }

        // Calculate Final Grade (30% exam, 40% performance, 30% written)
        if (isset($data['final_exam']) && isset($data['final_performance']) && isset($data['final_written'])) {
            $data['final_grade'] = round(
                ($data['final_exam'] * 0.30) + 
                ($data['final_performance'] * 0.40) + 
                ($data['final_written'] * 0.30), 
                2
            );
        } else {
            $data['final_grade'] = null;
        }

        // Calculate Overall Grade (50% midterm, 50% final)
        if ($data['midterm_grade'] !== null && $data['final_grade'] !== null) {
            $data['overall_grade'] = round(
                ($data['midterm_grade'] * 0.50) + 
                ($data['final_grade'] * 0.50), 
                2
            );

            // Convert to Numerical Grade (1.0 - 5.0 scale)
            $data['numerical_grade'] = $this->convertToNumericalGrade($data['overall_grade']);

            // Determine Remarks
            $data['remarks'] = $this->determineRemarks($data['numerical_grade']);
        } else {
            $data['overall_grade'] = null;
            $data['numerical_grade'] = null;
            $data['remarks'] = 'Incomplete';
        }

        return $data;
    }

    /**
     * Convert percentage to numerical grade (1.0 - 5.0 scale)
     */
    private function convertToNumericalGrade($percentage)
    {
        // Round to nearest integer for comparison
        $rounded = round($percentage);
        
        if ($rounded >= 99) return 1.0;
        if ($rounded == 98) return 1.1;
        if ($rounded == 97) return 1.2;
        if ($rounded == 96) return 1.3;
        if ($rounded == 95) return 1.4;
        if ($rounded == 94) return 1.5;
        if ($rounded == 93) return 1.6;
        if ($rounded == 92) return 1.7;
        if ($rounded == 91) return 1.8;
        if ($rounded == 90) return 1.9;
        if ($rounded >= 87 && $rounded <= 89) return 2.0;
        if ($rounded == 86) return 2.1;
        if ($rounded == 85) return 2.2;
        if ($rounded == 84) return 2.3;
        if ($rounded == 83) return 2.4;
        if ($rounded == 82) return 2.5;
        if ($rounded == 81) return 2.6;
        if ($rounded == 80) return 2.7;
        if ($rounded == 79) return 2.8;
        if ($rounded == 78) return 2.9;
        if ($rounded >= 75 && $rounded <= 77) return 3.0;
        if ($rounded >= 65 && $rounded < 75) return 4.0;
        return 5.0; // Below 65%
    }

    /**
     * Determine remarks based on numerical grade
     */
    private function determineRemarks($numericalGrade)
    {
        if ($numericalGrade === null) return 'Incomplete';
        if ($numericalGrade >= 1.0 && $numericalGrade <= 3.0) return 'Passed';
        if ($numericalGrade == 4.0) return 'Conditional';
        if ($numericalGrade == 5.0) return 'Failed';
        return 'Incomplete';
    }
}