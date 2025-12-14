<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'subject_id',
        'midterm_exam',
        'midterm_performance',
        'midterm_written',
        'midterm_grade',
        'final_exam',
        'final_performance',
        'final_written',
        'final_grade',
        'overall_grade',
        'numerical_grade',
        'remarks',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}