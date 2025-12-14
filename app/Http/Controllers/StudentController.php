<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::latest()->paginate(10);
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'student_id' => 'required|unique:students,student_id',
                'first_name' => 'required|string|max:255',
                'middle_name' => 'nullable|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|email|unique:students,email',
                'course' => 'required|string|max:255',
                'year_level' => 'required|integer|min:1|max:5',
            ]);

            Student::create($validated);
            Log::info('Student created: ' . $validated['student_id']);

            return redirect()->route('students.index')
                           ->with('success', 'Student created successfully.');
        } catch (\Exception $e) {
            Log::error('Error creating student: ' . $e->getMessage());
            return back()->with('error', 'Error creating student: ' . $e->getMessage())
                       ->withInput();
        }
    }

    public function show(Student $student)
    {
        $student->load(['grades.subject', 'subjects']);
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        try {
            $validated = $request->validate([
                'student_id' => 'required|unique:students,student_id,' . $student->id,
                'first_name' => 'required|string|max:255',
                'middle_name' => 'nullable|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|email|unique:students,email,' . $student->id,
                'course' => 'required|string|max:255',
                'year_level' => 'required|integer|min:1|max:5',
            ]);

            $student->update($validated);
            Log::info('Student updated: ' . $student->student_id);

            return redirect()->route('students.index')
                           ->with('success', 'Student updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error updating student: ' . $e->getMessage());
            return back()->with('error', 'Error updating student: ' . $e->getMessage())
                       ->withInput();
        }
    }

    public function destroy(Student $student)
    {
        try {
            $studentId = $student->student_id;
            $student->delete();
            Log::info('Student deleted: ' . $studentId);

            return redirect()->route('students.index')
                           ->with('success', 'Student deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error deleting student: ' . $e->getMessage());
            return back()->with('error', 'Error deleting student: ' . $e->getMessage());
        }
    }
}