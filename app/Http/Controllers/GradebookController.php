<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\User;
use App\Notifications\GeneralNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GradebookController extends Controller
{
    // ── Pilih kelas / mata pelajaran ──────────────────────────────────────────
    public function index()
    {
        /** @var User $user */
        $user       = Auth::user();
        $classrooms = $this->teacherClassrooms($user);
        $courses    = $this->teacherCourses($user);

        return view('teacher.nilai.index', compact('classrooms', 'courses'));
    }

    // ── Buku nilai per kursus ─────────────────────────────────────────────────
    public function course(Course $course)
    {
        /** @var User $user */
        $user = Auth::user();
        if (! ($user instanceof User && $user->hasRole([User::SUPER_ADMIN, User::ADMIN]))
            && $course->instructor_id !== $user->id) {
            abort(403);
        }

        $assignments = Assignment::where('course_id', $course->id)
            ->orderBy('created_at')->get();

        $students = $course->students()->orderBy('name')->get();

        $scores = AssignmentSubmission::whereIn('assignment_id', $assignments->pluck('id'))
            ->whereIn('user_id', $students->pluck('id'))
            ->get()
            ->mapWithKeys(fn ($s) => ["{$s->user_id}_{$s->assignment_id}" => $s]);

        return view('teacher.nilai.course', compact('course', 'assignments', 'students', 'scores'));
    }

    // ── Buku nilai per kelas ──────────────────────────────────────────────────
    public function classroom(Classroom $classroom)
    {
        /** @var User $user */
        $user = Auth::user();
        if (! ($user instanceof User && $user->hasRole([User::SUPER_ADMIN, User::ADMIN]))) {
            $ok = $classroom->schedules()->where('teacher_id', $user->id)->exists();
            if (! $ok) abort(403);
        }

        $assignments = Assignment::where('classroom_id', $classroom->id)
            ->orderBy('created_at')->get();

        $students = $classroom->students()->orderBy('name')->get();

        $scores = AssignmentSubmission::whereIn('assignment_id', $assignments->pluck('id'))
            ->whereIn('user_id', $students->pluck('id'))
            ->get()
            ->mapWithKeys(fn ($s) => ["{$s->user_id}_{$s->assignment_id}" => $s]);

        return view('teacher.nilai.classroom', compact('classroom', 'assignments', 'students', 'scores'));
    }

    // ── Input / ubah nilai satu siswa ─────────────────────────────────────────
    public function updateScore(Request $request, AssignmentSubmission $submission)
    {
        $request->validate([
            'score'    => 'required|numeric|min:0|max:100',
            'feedback' => 'nullable|string|max:1000',
        ]);

        $assignment = $submission->assignment;
        /** @var User $user */
        $user = Auth::user();

        if (! ($user instanceof User && $user->hasRole([User::SUPER_ADMIN, User::ADMIN]))
            && $assignment->created_by !== $user->id) {
            abort(403);
        }

        $submission->update([
            'score'    => $request->input('score'),
            'feedback' => $request->input('feedback'),
            'status'   => 'graded',
        ]);

        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'score' => $submission->score]);
        }

        return back()->with('status', 'Nilai disimpan.');
    }

    // ── Input nilai massal (JSON POST dari classroom view) ────────────────────
    public function bulkScore(Request $request)
    {
        $request->validate(['scores' => 'required|array']);

        /** @var User $user */
        $user    = Auth::user();
        $isAdmin = $user instanceof User && $user->hasRole([User::SUPER_ADMIN, User::ADMIN]);

        $items = collect($request->input('scores'))
            ->filter(fn ($i) => ! empty($i['submission_id']) && isset($i['score']));

        if ($items->isEmpty()) {
            return response()->json(['ok' => true]);
        }

        // Preload all submissions with assignment in one query — eliminates N+1
        $subs = AssignmentSubmission::with('assignment')
            ->whereIn('id', $items->pluck('submission_id')->filter()->values())
            ->get()
            ->keyBy('id');

        foreach ($items as $item) {
            $sub = $subs->get($item['submission_id']);
            if (! $sub) continue;

            if (! $isAdmin && $sub->assignment->created_by !== $user->id) continue;

            $sub->update([
                'score'    => $item['score'],
                'feedback' => $item['feedback'] ?? $sub->feedback,
                'status'   => 'graded',
            ]);
        }

        return response()->json(['ok' => true]);
    }

    // ── Input Nilai Massal per tugas ──────────────────────────────────────────
    public function bulkInput(Assignment $assignment)
    {
        /** @var User $user */
        $user = Auth::user();
        if (! ($user instanceof User && $user->hasRole([User::SUPER_ADMIN, User::ADMIN]))
            && $assignment->created_by !== $user->id) {
            abort(403);
        }

        $students = $assignment->course
            ? $assignment->course->students()->orderBy('name')->get(['users.id', 'users.name'])
            : collect();

        $submissions = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->get()
            ->keyBy('user_id');

        return view('teacher.nilai.bulk-input', compact('assignment', 'students', 'submissions'));
    }

    // ── Simpan nilai massal satu tugas ────────────────────────────────────────
    public function bulkInputSave(Request $request, Assignment $assignment)
    {
        /** @var User $user */
        $user = Auth::user();
        if (! ($user instanceof User && $user->hasRole([User::SUPER_ADMIN, User::ADMIN]))
            && $assignment->created_by !== $user->id) {
            abort(403);
        }

        $request->validate(['grades' => 'required|array', 'grades.*.score' => 'nullable|numeric|min:0|max:100']);

        $grades = collect($request->input('grades'))
            ->filter(fn ($d) => isset($d['score']) && $d['score'] !== '' && $d['score'] !== null);

        // Preload all students in one query — eliminates User::find() N+1 in loop
        $students = User::whereIn('id', $grades->keys())->get()->keyBy('id');

        DB::transaction(function () use ($grades, $assignment, $students) {
            foreach ($grades as $studentId => $data) {
                $score = $data['score'];

                $submission = AssignmentSubmission::firstOrCreate(
                    ['assignment_id' => $assignment->id, 'user_id' => $studentId],
                    ['submitted_at' => Carbon::now(), 'status' => 'graded']
                );
                $submission->update([
                    'score'    => $score,
                    'feedback' => $data['feedback'] ?? $submission->feedback,
                    'status'   => 'graded',
                ]);

                $student = $students->get($studentId);
                if ($student) {
                    $student->notify(new GeneralNotification(
                        'Tugas Dinilai',
                        "Tugas \"{$assignment->title}\" Anda sudah dinilai. Nilai: {$score}.",
                        route('assignments.show', $assignment)
                    ));
                }
            }
        });

        return back()->with('status', 'Nilai berhasil disimpan.');
    }

    // ── Helpers ───────────────────────────────────────────────────────────────
    private function teacherClassrooms(User $user): \Illuminate\Database\Eloquent\Collection
    {
        if ($user->hasRole([User::SUPER_ADMIN, User::ADMIN])) {
            return Classroom::withCount('students')->get();
        }
        return Classroom::whereHas('schedules', fn ($q) => $q->where('teacher_id', $user->id))
            ->withCount('students')->get();
    }

    private function teacherCourses(User $user): \Illuminate\Database\Eloquent\Collection
    {
        if ($user->hasRole([User::SUPER_ADMIN, User::ADMIN])) {
            return Course::withCount('enrollments')->get();
        }
        return Course::where('instructor_id', $user->id)->withCount('enrollments')->get();
    }
}
