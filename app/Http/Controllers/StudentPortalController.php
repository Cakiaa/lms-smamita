<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\MaterialProgress;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentPortalController extends Controller
{
    private function student(): User
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless($user instanceof User && $user->isStudent(), 403);
        return $user;
    }

    /** Kursus & progress saya */
    public function myCourses()
    {
        $student = $this->student();

        $enrollments = Enrollment::with('course.chapters.materials')
            ->where('user_id', $student->id)
            ->latest('enrolled_at')
            ->get();

        // Hitung progress per kursus dari material_progress
        $progressMap = MaterialProgress::where('user_id', $student->id)
            ->where('completed', true)
            ->pluck('material_id')
            ->flip(); // id => index (just for fast ->has())

        foreach ($enrollments as $enr) {
            $totalMaterials = $enr->course->chapters->flatMap->materials->count();
            if ($totalMaterials === 0) {
                $enr->progress_pct = 0;
            } else {
                $done = $enr->course->chapters->flatMap->materials
                    ->filter(fn ($m) => $progressMap->has($m->id))
                    ->count();
                $enr->progress_pct = round($done / $totalMaterials * 100);
            }
        }

        return view('student.my-courses', compact('enrollments'));
    }

    /** Tugas saya */
    public function myAssignments(Request $request)
    {
        $student = $this->student();

        $filter = $request->input('filter', 'all'); // all | pending | submitted | graded

        $submissions = AssignmentSubmission::with('assignment')
            ->where('user_id', $student->id)
            ->when($filter !== 'all', fn ($q) => $q->where('status', $filter))
            ->latest('submitted_at')
            ->paginate(20)
            ->withQueryString();

        // Tugas yang belum pernah dikumpulkan
        $pendingAssignments = Assignment::whereHas('course.enrollments', fn ($q) =>
                $q->where('user_id', $student->id)
            )
            ->whereDoesntHave('submissions', fn ($q) => $q->where('user_id', $student->id))
            ->where(fn ($q) =>
                $q->whereNull('deadline')->orWhere('deadline', '>=', now())
            )
            ->with('course:id,title')
            ->latest()
            ->get();

        return view('student.my-assignments', compact('submissions', 'pendingAssignments', 'filter'));
    }

    /** Nilai saya (quiz + tugas) */
    public function myGrades()
    {
        $student = $this->student();

        $quizAttempts = QuizAttempt::with('quiz.course')
            ->where('user_id', $student->id)
            ->whereIn('status', ['submitted', 'graded'])
            ->whereNotNull('score')
            ->latest('submitted_at')
            ->get()
            ->groupBy(fn ($a) => $a->quiz?->course?->title ?? 'Umum');

        $submissions = AssignmentSubmission::with('assignment.course')
            ->where('user_id', $student->id)
            ->where('status', 'graded')
            ->whereNotNull('score')
            ->latest('submitted_at')
            ->get()
            ->groupBy(fn ($s) => $s->assignment?->course?->title ?? 'Umum');

        return view('student.my-grades', compact('quizAttempts', 'submissions'));
    }
}
