<?php

namespace App\Http\Controllers;

use App\Models\AssignmentSubmission;
use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\ExtracurricularScore;
use App\Models\Prestasi;
use App\Models\QuizAttempt;
use App\Models\QuranProgress;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use ZipArchive;

class RaporController extends Controller
{
    private function authorizeStaff(): void
    {
        $u = Auth::user();
        abort_unless(
            $u instanceof User && ($u->isTeacher() || $u->hasRole([User::SUPER_ADMIN, User::ADMIN])),
            403
        );
    }

    /** Daftar siswa yang bisa dibuatkan rapor */
    public function index(Request $request)
    {
        $this->authorizeStaff();

        $classrooms = Classroom::orderBy('name')->get();
        $selectedClassroom = $request->input('classroom_id');

        $students = User::whereHas('roles', fn ($q) => $q->where('name', User::STUDENT))
            ->when($selectedClassroom, fn ($q) =>
                $q->whereHas('classrooms', fn ($c) => $c->where('classrooms.id', $selectedClassroom))
            )
            ->when($request->filled('search'), fn ($q) =>
                $q->where('name', 'like', '%'.$request->search.'%')
                  ->orWhere('nis_nip', 'like', '%'.$request->search.'%')
            )
            ->with('classrooms')
            ->orderBy('name')
            ->paginate(30)
            ->withQueryString();

        return view('rapor.index', compact('students', 'classrooms', 'selectedClassroom'));
    }

    /** Tampilan rapor web untuk 1 siswa */
    public function show(Request $request, User $student)
    {
        $this->authorizeStaff();
        $this->ensureIsStudent($student);

        $semester      = (int) $request->input('semester', 1);
        $academicYear  = $request->input('academic_year', $this->currentAcademicYear());

        $data = $this->gatherRaporData($student, $semester, $academicYear);

        return view('rapor.show', array_merge($data, compact('student', 'semester', 'academicYear')));
    }

    /** Generate PDF rapor */
    public function pdf(Request $request, User $student)
    {
        $this->authorizeStaff();
        $this->ensureIsStudent($student);

        $semester     = (int) $request->input('semester', 1);
        $academicYear = $request->input('academic_year', $this->currentAcademicYear());

        $data = $this->gatherRaporData($student, $semester, $academicYear);

        $pdf = Pdf::loadView('rapor.pdf', array_merge($data, compact('student', 'semester', 'academicYear')))
            ->setPaper('a4', 'portrait');

        $filename = 'Rapor_'.str_replace(' ', '_', $student->name).'_Sem'.$semester.'_'.str_replace('/', '-', $academicYear).'.pdf';

        return $pdf->download($filename);
    }

    /** Export rapor semua siswa satu kelas menjadi ZIP berisi PDF per siswa */
    public function exportKelas(Request $request, Classroom $classroom)
    {
        $this->authorizeStaff();

        $semester     = (int) $request->input('semester', 1);
        $academicYear = $request->input('academic_year', $this->currentAcademicYear());

        $students = $classroom->students()->orderBy('name')->get();

        if ($students->isEmpty()) {
            return back()->with('error', 'Kelas tidak memiliki siswa.');
        }

        $zipPath = storage_path('app/tmp/rapor_kelas_'.$classroom->id.'_'.time().'.zip');
        @mkdir(dirname($zipPath), 0755, true);

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return back()->with('error', 'Gagal membuat file ZIP.');
        }

        foreach ($students as $student) {
            $data = $this->gatherRaporData($student, $semester, $academicYear);
            $pdf  = Pdf::loadView('rapor.pdf', array_merge($data, compact('student', 'semester', 'academicYear')))
                ->setPaper('a4', 'portrait');

            $filename = 'Rapor_'.str_replace(' ', '_', $student->name).'_Sem'.$semester.'.pdf';
            $zip->addFromString($filename, $pdf->output());
        }

        $zip->close();

        $zipName = 'Rapor_'.$classroom->name.'_Sem'.$semester.'_'.str_replace('/', '-', $academicYear).'.zip';

        return response()->download($zipPath, $zipName)->deleteFileAfterSend(true);
    }

    /* ── Private helpers ── */

    private function ensureIsStudent(User $student): void
    {
        abort_unless($student->hasRole(User::STUDENT), 404, 'User bukan siswa.');
    }

    private function currentAcademicYear(): string
    {
        $y = (int) date('Y');
        $m = (int) date('m');
        return $m >= 7 ? "{$y}/".($y + 1) : ($y - 1)."/{$y}";
    }

    public function gatherRaporDataPublic(User $student, int $semester, string $academicYear): array
    {
        return $this->gatherRaporData($student, $semester, $academicYear);
    }

    private function gatherRaporData(User $student, int $semester, string $academicYear): array
    {
        // ── Nilai Tugas (graded submissions) ──────────────────────────────────
        $submissions = AssignmentSubmission::with('assignment')
            ->where('user_id', $student->id)
            ->where('status', 'graded')
            ->whereNotNull('score')
            ->get();
        $avgTugas = $submissions->count() ? round($submissions->avg('score'), 1) : null;

        // ── Nilai Ujian (quiz attempts — best score per quiz) ─────────────────
        $attempts = QuizAttempt::with('quiz')
            ->where('user_id', $student->id)
            ->whereIn('status', ['submitted', 'graded'])
            ->whereNotNull('score')
            ->get()
            ->groupBy('quiz_id')
            ->map(fn ($g) => $g->sortByDesc('score')->first());
        $avgUjian = $attempts->count() ? round($attempts->avg('score'), 1) : null;

        // ── Nilai Ekskul ──────────────────────────────────────────────────────
        $ekskul = ExtracurricularScore::with('extracurricular')
            ->where('student_id', $student->id)
            ->where('academic_year', $academicYear)
            ->where('semester', $semester)
            ->get();

        // ── Absensi ────────────────────────────────────────────────────────────
        $counts = Attendance::where('user_id', $student->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $attendance = [
            'present' => (int) ($counts['present'] ?? 0),
            'late'    => (int) ($counts['late']    ?? 0),
            'absent'  => (int) ($counts['absent']  ?? 0),
            'sick'    => (int) ($counts['sick']    ?? 0),
            'excused' => (int) ($counts['excused'] ?? 0),
            'total'   => (int) $counts->sum(),
        ];
        $attendancePct = $attendance['total'] > 0
            ? round(($attendance['present'] + $attendance['late']) / $attendance['total'] * 100, 1)
            : 0;

        // ── Progres Mengaji ────────────────────────────────────────────────────
        $latestIds = QuranProgress::select(DB::raw('MAX(id) as id'))
            ->where('student_id', $student->id)
            ->groupBy('category')
            ->pluck('id');
        $mengaji = QuranProgress::whereIn('id', $latestIds)->get()->keyBy('category');

        // ── Prestasi ────────────────────────────────────────────────────────────
        $prestasi = Prestasi::where('student_id', $student->id)
            ->orderByDesc('event_date')
            ->limit(10)
            ->get();

        // ── Kelas ──────────────────────────────────────────────────────────────
        $classroom = $student->classrooms()->first();

        return compact(
            'submissions', 'avgTugas',
            'attempts', 'avgUjian',
            'ekskul',
            'attendance', 'attendancePct',
            'mengaji',
            'prestasi',
            'classroom'
        );
    }
}
