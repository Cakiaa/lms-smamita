<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\User;
use App\Notifications\GeneralNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isStudent()) {
            $courseIds    = $user->courses()->pluck('courses.id');
            $classroomIds = $user->classrooms()->pluck('classrooms.id');

            $assignments = Assignment::with(['course', 'classroom',
                'submissions' => fn ($q) => $q->where('user_id', $user->id),
            ])
                ->where(function ($q) use ($courseIds, $classroomIds) {
                    $q->whereIn('course_id', $courseIds)
                      ->orWhereIn('classroom_id', $classroomIds);
                })
                ->latest('deadline')
                ->paginate(12);
        } elseif ($user->isTeacher()) {
            $assignments = Assignment::with(['course',
                'submissions',
            ])
                ->where('created_by', $user->id)
                ->withCount(['submissions', 'submissions as ungraded_count' => fn ($q) => $q->where('status', 'submitted')])
                ->latest()
                ->paginate(12);
        } else {
            $assignments = Assignment::with('course')
                ->withCount(['submissions', 'submissions as ungraded_count' => fn ($q) => $q->where('status', 'submitted')])
                ->latest()
                ->paginate(12);
        }

        return view('assignments.index', compact('assignments'));
    }

    public function show(Assignment $assignment)
    {
        $user = auth()->user();
        $assignment->load('course', 'classroom');

        if ($user->isStudent()) {
            $submission = $assignment->submissions()->where('user_id', $user->id)->first();
            return view('assignments.show', compact('assignment', 'submission'));
        }

        // Load all submissions keyed by user_id for O(1) lookup
        $submissionsMap = $assignment->submissions()
            ->with('user')
            ->get()
            ->keyBy('user_id');

        // Build full target student roster
        $targetStudents = collect();
        if ($assignment->classroom_id && $assignment->classroom) {
            $targetStudents = $assignment->classroom->students()->orderBy('name')->get();
        } elseif ($assignment->course_id && $assignment->course) {
            $targetStudents = $assignment->course->students()->orderBy('name')->get();
        }

        // If no explicit target, fall back to just listing submitters
        if ($targetStudents->isEmpty()) {
            $targetStudents = $submissionsMap->map->user->values();
        }

        return view('assignments.show', compact('assignment', 'submissionsMap', 'targetStudents'));
    }

    public function submit(Request $request, Assignment $assignment)
    {
        $user = auth()->user();

        $request->validate([
            'file'  => 'nullable|file|max:20480|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,jpg,jpeg,png',
            'notes' => 'nullable|string|max:2000',
        ]);

        if (! $assignment->isOpen()) {
            return back()->with('error', 'Tugas belum dibuka. Silakan tunggu waktu pembukaan.');
        }

        $existing = $assignment->submissions()->where('user_id', $user->id)->first();

        if ($existing && $existing->status === 'graded' && ! $assignment->allow_revision) {
            return back()->with('error', 'Pengumpulan ulang tidak diizinkan untuk tugas ini.');
        }

        $filePath = $existing?->file_path;
        if ($request->hasFile('file')) {
            if ($filePath) Storage::disk('public')->delete($filePath);
            $filePath = $request->file('file')->store('assignments', 'public');
        }

        if (! $filePath && ! $request->filled('notes')) {
            return back()->withErrors(['file' => 'Upload file atau isi catatan minimal satu.']);
        }

        $revisionCount = $existing?->revision_count ?? 0;
        if ($existing && $existing->status === 'revision') {
            $revisionCount++;
        }

        AssignmentSubmission::updateOrCreate(
            ['assignment_id' => $assignment->id, 'user_id' => $user->id],
            [
                'file_path'      => $filePath,
                'notes'          => $request->notes,
                'status'         => 'submitted',
                'revision_count' => $revisionCount,
                'submitted_at'   => now(),
                'score'          => null,
                'feedback'       => null,
            ]
        );

        // Notifikasi ke guru pengampu
        $teacher = $assignment->course?->instructor
            ?? ($assignment->classroom?->schedules()->latest()->first()?->teacher ?? null);
        if ($teacher && $teacher->id !== $user->id) {
            $teacher->notify(new GeneralNotification(
                'Tugas Baru Dikumpulkan',
                "{$user->name} mengumpulkan tugas \"{$assignment->title}\".",
                route('assignments.show', $assignment)
            ));
        }

        return back()->with('status', 'Tugas berhasil dikumpulkan.');
    }

    // ── Guru: form buat tugas / LKPD / ujian harian ──────────────────────────
    public function create()
    {
        $user       = Auth::user();
        $courses    = Course::where('instructor_id', $user->id)->where('status', 'published')->get();
        $classrooms = Classroom::whereHas('schedules', fn ($q) => $q->where('teacher_id', $user->id))->get();

        return view('teacher.penugasan.create', compact('courses', 'classrooms'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        abort_unless($user->isTeacher() || $user->hasRole([User::SUPER_ADMIN, User::ADMIN]), 403);

        $data = $request->validate([
            'course_id'      => 'nullable|exists:courses,id',
            'classroom_id'   => 'nullable|exists:classrooms,id',
            'title'          => 'required|string|max:255',
            'type'           => 'required|in:tugas,lkpd,ujian_harian',
            'description'    => 'nullable|string',
            'max_score'      => 'required|numeric|min:1|max:100',
            'open_at'        => 'nullable|date',
            'deadline'       => 'nullable|date|after_or_equal:open_at',
            'allow_revision' => 'nullable|boolean',
            'durasi_menit'   => 'nullable|integer|min:5|max:300',
            'attachment'     => 'nullable|file|max:20480|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip',
        ]);

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('assignments/attachments', 'public');
        }

        $data['created_by']   = $user->id;
        $data['allow_revision'] = $request->boolean('allow_revision');

        Assignment::create($data);

        return redirect()->route('assignments.index')->with('status', ucfirst($data['type']) . ' berhasil dibuat.');
    }

    public function edit(Assignment $assignment)
    {
        $user = Auth::user();
        abort_unless(
            $assignment->created_by === $user->id || $user->hasRole([User::SUPER_ADMIN, User::ADMIN]),
            403
        );

        $courses    = Course::where('instructor_id', $user->id)->where('status', 'published')->get();
        $classrooms = Classroom::whereHas('schedules', fn ($q) => $q->where('teacher_id', $user->id))->get();

        return view('teacher.penugasan.create', compact('assignment', 'courses', 'classrooms'));
    }

    public function update(Request $request, Assignment $assignment)
    {
        $user = Auth::user();
        abort_unless(
            $assignment->created_by === $user->id || $user->hasRole([User::SUPER_ADMIN, User::ADMIN]),
            403
        );

        $data = $request->validate([
            'course_id'      => 'nullable|exists:courses,id',
            'classroom_id'   => 'nullable|exists:classrooms,id',
            'title'          => 'required|string|max:255',
            'type'           => 'required|in:tugas,lkpd,ujian_harian',
            'description'    => 'nullable|string',
            'max_score'      => 'required|numeric|min:1|max:100',
            'open_at'        => 'nullable|date',
            'deadline'       => 'nullable|date|after_or_equal:open_at',
            'allow_revision' => 'nullable|boolean',
            'durasi_menit'   => 'nullable|integer|min:5|max:300',
        ]);

        $data['allow_revision'] = $request->boolean('allow_revision');
        $assignment->update($data);

        return redirect()->route('assignments.index')->with('status', 'Berhasil diperbarui.');
    }

    public function destroy(Assignment $assignment)
    {
        $user = Auth::user();
        abort_unless(
            $assignment->created_by === $user->id || $user->hasRole([User::SUPER_ADMIN, User::ADMIN]),
            403
        );
        $assignment->delete();
        return back()->with('status', 'Dihapus.');
    }

    public function grade(Request $request, AssignmentSubmission $submission)
    {
        $user = auth()->user();
        abort_unless(
            $user->isTeacher() || $user->hasRole([User::SUPER_ADMIN, User::ADMIN]),
            403
        );

        $submission->loadMissing('assignment');
        abort_if(! $submission->assignment, 404);

        $request->validate([
            'score'    => 'required|numeric|min:0|max:' . $submission->assignment->max_score,
            'feedback' => 'nullable|string|max:5000',
            'status'   => 'required|in:graded,revision',
        ]);

        $submission->update([
            'score'    => $request->score,
            'feedback' => $request->feedback,
            'status'   => $request->status,
        ]);

        // Notifikasi ke siswa bahwa tugasnya sudah dinilai
        $student = $submission->user;
        if ($student) {
            $label  = $request->status === 'revision' ? 'perlu direvisi' : 'sudah dinilai';
            $student->notify(new GeneralNotification(
                'Tugas Dinilai',
                "Tugas \"{$submission->assignment->title}\" Anda {$label}. Nilai: {$request->score}.",
                route('assignments.show', $submission->assignment)
            ));
        }

        return back()->with('status', 'Penilaian berhasil disimpan.');
    }
}
