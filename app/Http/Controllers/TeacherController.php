<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\AttendanceSession;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\TeacherJournal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherController extends Controller
{
    public function hub()
    {
        $user = Auth::user();
        if (!$user->isTeacher() && !$user->hasRole([\App\Models\User::SUPER_ADMIN, \App\Models\User::ADMIN])) {
            abort(403);
        }


        $teacher = $user;

        $courses    = Course::where('instructor_id', $teacher->id)->withCount('enrollments')->get();
        $classrooms = Classroom::whereHas('schedules', fn ($q) => $q->where('teacher_id', $teacher->id))
            ->withCount('students')->get();

        $pendingSubmissions = AssignmentSubmission::whereHas('assignment', fn ($q) =>
            $q->where('created_by', $teacher->id)
        )->where('status', 'submitted')->count();

        $recentJournals = TeacherJournal::where('teacher_id', $teacher->id)
            ->with('course', 'classroom')
            ->latest('tanggal')->limit(5)->get();

        $recentAttendance = AttendanceSession::where('opened_by', $teacher->id)
            ->with('classroom')->latest()->limit(5)->get();

        return view('teacher.hub', compact(
            'courses', 'classrooms', 'pendingSubmissions', 'recentJournals', 'recentAttendance'
        ));
    }
}
