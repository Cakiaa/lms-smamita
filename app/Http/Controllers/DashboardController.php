<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LoginHistory;
use App\Models\Quiz;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole([User::SUPER_ADMIN, User::ADMIN])) {
            return $this->admin($user);
        }
        if ($user->isTeacher()) {
            return $this->teacher($user);
        }
        return $this->student($user);
    }

    private function admin(User $user)
    {
        // Cache static stats for 5 minutes — these rarely change mid-session
        $stats = Cache::remember('admin_dashboard_stats', 300, function () {
            return [
                'users'    => User::count(),
                'teachers' => User::whereHas('roles', fn ($q) => $q->where('name', User::TEACHER))->count(),
                'students' => User::whereHas('roles', fn ($q) => $q->where('name', User::STUDENT))->count(),
                'courses'  => Course::count(),
                'classes'  => Classroom::count(),
            ];
        });
        $stats['online'] = User::where('is_online', true)->count();

        // Login 7 hari: 1 GROUP BY query instead of 7 individual COUNT queries
        $loginLabels = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->translatedFormat('D'));
        $loginRaw = LoginHistory::where('successful', true)
            ->where('logged_in_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(logged_in_at) as date, COUNT(*) as total')
            ->groupBy('date')
            ->pluck('total', 'date');
        $loginData = collect(range(6, 0))
            ->map(fn ($i) => $loginRaw[now()->subDays($i)->toDateString()] ?? 0);

        // Registrasi 6 bulan: 1 GROUP BY query instead of 6 individual COUNT queries
        $regLabels = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i)->translatedFormat('M Y'));
        $regRaw = User::where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->selectRaw('YEAR(created_at) as y, MONTH(created_at) as m, COUNT(*) as total')
            ->groupBy('y', 'm')
            ->get()
            ->keyBy(fn ($r) => "{$r->y}-{$r->m}");
        $regData = collect(range(5, 0))
            ->map(fn ($i) => $regRaw[now()->subMonths($i)->format('Y-n')]->total ?? 0);

        $recentUsers = User::with('roles')->latest()->take(6)->get();
        $onlineUsers = User::where('is_online', true)->latest('last_seen_at')->take(8)->get();

        return view('dashboard.admin', compact('user', 'stats', 'loginLabels', 'loginData', 'regLabels', 'regData', 'recentUsers', 'onlineUsers'));
    }

    private function teacher(User $user)
    {
        $courseIds = Course::where('instructor_id', $user->id)->pluck('id');
        $stats = [
            'active_courses' => $courseIds->count(),
            'students'       => Enrollment::whereIn('course_id', $courseIds)->distinct('user_id')->count('user_id'),
            'ungraded'       => AssignmentSubmission::whereHas('assignment', fn ($q) => $q->whereIn('course_id', $courseIds))
                                    ->where('status', 'submitted')->count(),
            'active_assignments' => Assignment::where('created_by', $user->id)
                                        ->where('deadline', '>=', now())->count(),
        ];
        $schedule = Schedule::where('teacher_id', $user->id)->with('course', 'classroom')->orderBy('day')->get();
        $courses = Course::where('instructor_id', $user->id)->withCount('enrollments')->get();

        return view('dashboard.teacher', compact('user', 'stats', 'schedule', 'courses'));
    }

    private function student(User $user)
    {
        $enrollments = Enrollment::where('user_id', $user->id)->with('course')->get();
        $stats = [
            'courses'      => $enrollments->count(),
            'avg_progress' => (int) round($enrollments->avg('progress') ?: 0),
            'quizzes'      => Quiz::whereIn('course_id', $enrollments->pluck('course_id'))->count(),
            'deadlines'    => Assignment::whereIn('course_id', $enrollments->pluck('course_id'))
                                ->where('deadline', '>=', now())->count(),
        ];
        $assignments = Assignment::whereIn('course_id', $enrollments->pluck('course_id'))
            ->where('deadline', '>=', now())->orderBy('deadline')->take(5)->get();
        $schedule = Schedule::whereIn('course_id', $enrollments->pluck('course_id'))->with('course')->get();

        return view('dashboard.student', compact('user', 'stats', 'enrollments', 'assignments', 'schedule'));
    }
}
