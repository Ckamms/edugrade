<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Subject;
use App\Models\Grade;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalSubjects = Subject::count();
        $totalProfessors = User::where('role', 'professor')->count();
        $totalGrades = Grade::count();
        
        $recentStudents = Student::latest()->take(5)->get();
        $recentGrades = Grade::with(['student', 'subject'])
                             ->latest()
                             ->take(10)
                             ->get();

        return view('dashboard', compact(
            'totalStudents',
            'totalSubjects',
            'totalProfessors',
            'totalGrades',
            'recentStudents',
            'recentGrades'
        ));
    }
}