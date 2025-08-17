<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Grade;
use App\Models\Absence;
use App\Models\Announcement;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_students' => User::whereHas('role', function($query) {
                $query->where('name', 'student');
            })->count(),
            'total_teachers' => User::whereHas('role', function($query) {
                $query->where('name', 'teacher');
            })->count(),
            'total_classes' => SchoolClass::count(),
            'total_subjects' => Subject::count(),
            'recent_grades' => Grade::with(['student', 'subject'])->latest()->take(5)->get(),
            'recent_absences' => Absence::with(['student'])->latest()->take(5)->get(),
            'recent_announcements' => Announcement::with(['teacher'])->latest()->take(5)->get(),
        ];

        return view('dashboard', compact('stats'));
    }

    public function studentDashboard()
    {
        $user = auth()->user();
        
        if (!$user->isStudent()) {
            return redirect()->route('dashboard');
        }

        $studentStats = [
            'grades' => $user->grades()->with('subject')->latest()->take(10)->get(),
            'absences' => $user->absences()->latest()->take(10)->get(),
            'class_schedule' => $user->schoolClass->schedules()->with('subject')->get(),
        ];

        return view('student.dashboard', compact('studentStats'));
    }

    public function teacherDashboard()
    {
        $user = auth()->user();
        
        if (!$user->isTeacher()) {
            return redirect()->route('dashboard');
        }

        $teacherStats = [
            'classes' => $user->schedules()->with(['schoolClass', 'subject'])->get(),
            'announcements' => $user->announcements()->latest()->take(10)->get(),
            'recent_grades' => Grade::whereHas('subject', function($query) use ($user) {
                $query->whereHas('schedules', function($q) use ($user) {
                    $q->where('teacher_id', $user->id);
                });
            })->with(['student', 'subject'])->latest()->take(10)->get(),
        ];

        return view('teacher.dashboard', compact('teacherStats'));
    }
}
