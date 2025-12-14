<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('grades', function (Blueprint $table) {
            // Remove prelim_grade column
            $table->dropColumn('prelim_grade');
            
            // Add new midterm component columns
            $table->decimal('midterm_exam', 5, 2)->nullable()->after('subject_id');
            $table->decimal('midterm_performance', 5, 2)->nullable()->after('midterm_exam');
            $table->decimal('midterm_written', 5, 2)->nullable()->after('midterm_performance');
            
            // Add new final component columns  
            $table->decimal('final_exam', 5, 2)->nullable()->after('midterm_grade');
            $table->decimal('final_performance', 5, 2)->nullable()->after('final_exam');
            $table->decimal('final_written', 5, 2)->nullable()->after('final_performance');
            
            // Add numerical grade column
            $table->decimal('numerical_grade', 2, 1)->nullable()->after('overall_grade');
        });
    }

    public function down(): void
    {
        Schema::table('grades', function (Blueprint $table) {
            // Reverse changes
            $table->dropColumn([
                'midterm_exam',
                'midterm_performance',
                'midterm_written',
                'final_exam',
                'final_performance',
                'final_written',
                'numerical_grade'
            ]);
            
            // Restore prelim_grade
            $table->decimal('prelim_grade', 5, 2)->nullable()->after('subject_id');
        });
    }
};