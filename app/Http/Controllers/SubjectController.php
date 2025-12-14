<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::with('professor')->latest()->paginate(10);
        return view('subjects.index', compact('subjects'));
    }

    public function create()
    {
        $professors = User::where('role', 'professor')->get();
        return view('subjects.create', compact('professors'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'subject_code' => 'required|unique:subjects,subject_code',
                'subject_name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'units' => 'required|integer|min:1|max:10',
                'professor_id' => 'required|exists:users,id',
            ]);

            Subject::create($validated);
            Log::info('Subject created: ' . $validated['subject_code']);

            return redirect()->route('subjects.index')
                           ->with('success', 'Subject created successfully.');
        } catch (\Exception $e) {
            Log::error('Error creating subject: ' . $e->getMessage());
            return back()->with('error', 'Error creating subject: ' . $e->getMessage())
                       ->withInput();
        }
    }

    public function show(Subject $subject)
    {
        $subject->load(['professor', 'students', 'grades.student']);
        return view('subjects.show', compact('subject'));
    }

    public function edit(Subject $subject)
    {
        $professors = User::where('role', 'professor')->get();
        return view('subjects.edit', compact('subject', 'professors'));
    }

    public function update(Request $request, Subject $subject)
    {
        try {
            $validated = $request->validate([
                'subject_code' => 'required|unique:subjects,subject_code,' . $subject->id,
                'subject_name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'units' => 'required|integer|min:1|max:10',
                'professor_id' => 'required|exists:users,id',
            ]);

            $subject->update($validated);
            Log::info('Subject updated: ' . $subject->subject_code);

            return redirect()->route('subjects.index')
                           ->with('success', 'Subject updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error updating subject: ' . $e->getMessage());
            return back()->with('error', 'Error updating subject: ' . $e->getMessage())
                       ->withInput();
        }
    }

    public function destroy(Subject $subject)
    {
        try {
            $subjectCode = $subject->subject_code;
            $subject->delete();
            Log::info('Subject deleted: ' . $subjectCode);

            return redirect()->route('subjects.index')
                           ->with('success', 'Subject deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error deleting subject: ' . $e->getMessage());
            return back()->with('error', 'Error deleting subject: ' . $e->getMessage());
        }
    }
}