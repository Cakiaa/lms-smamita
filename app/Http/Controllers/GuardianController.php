<?php

namespace App\Http\Controllers;

use App\Http\Controllers\RaporController;
use App\Http\Controllers\ScheduleController;
use App\Models\Attendance;
use App\Models\ExtracurricularScore;
use App\Models\Prestasi;
use App\Models\QuizAttempt;
use App\Models\AssignmentSubmission;
use App\Models\QuranProgress;
use App\Models\Schedule;
use App\Models\SchoolBill;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class GuardianController extends Controller
{
    /**
     * Resolve the selected child AND all children in one query.
     * Returns [$child, $children] to avoid N+1 (children fetched once per request).
     */
    private function resolveChildAndSiblings(Request $request): array
    {
        /** @var User $guardian */
        $guardian = Auth::user();
        abort_unless($guardian instanceof User && $guardian->hasRole(User::GUARDIAN), 403);

        /** @var Collection $children */
        $children = $guardian->children()->get();
        abort_if($children->isEmpty(), 404, 'Belum ada siswa yang terhubung ke akun wali ini.');

        $studentId = (int) $request->input('student_id', $children->first()->id);
        $child     = $children->firstWhere('id', $studentId);
        abort_unless($child !== null, 403);

        return [$child, $children];
    }

    /** Rekap Kehadiran */
    public function attendance(Request $request)
    {
        [$child, $children] = $this->resolveChildAndSiblings($request);

        $month = $request->input('month');
        $year  = $request->input('year', date('Y'));

        $records = Attendance::with('session.course', 'session.classroom')
            ->where('user_id', $child->id)
            ->when($month, fn ($q) =>
                $q->whereHas('session', fn ($s) =>
                    $s->whereMonth('opens_at', $month)->whereYear('opens_at', $year)
                )
            )
            ->whereHas('session')
            ->orderByDesc('checked_in_at')
            ->paginate(20)
            ->withQueryString();

        $counts  = Attendance::where('user_id', $child->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $summary = [
            'present' => (int) ($counts['present'] ?? 0),
            'late'    => (int) ($counts['late']    ?? 0),
            'absent'  => (int) ($counts['absent']  ?? 0),
            'excused' => (int) ($counts['excused'] ?? 0),
            'sick'    => (int) ($counts['sick']    ?? 0),
            'total'   => (int) $counts->sum(),
        ];

        $statusLabels = ['present' => 'Hadir','late' => 'Terlambat','absent' => 'Tidak Hadir','excused' => 'Izin','sick' => 'Sakit'];
        $statusColors = ['present' => '#16a34a','late' => '#F97316','absent' => '#dc2626','excused' => '#0891b2','sick' => '#7c3aed'];

        return view('guardian.attendance', compact('child', 'children', 'records', 'summary', 'statusLabels', 'statusColors', 'month', 'year'));
    }

    /** Nilai Siswa */
    public function grades(Request $request)
    {
        [$child, $children] = $this->resolveChildAndSiblings($request);

        $submissions = AssignmentSubmission::with('assignment')
            ->where('user_id', $child->id)
            ->where('status', 'graded')
            ->orderByDesc('submitted_at')
            ->get();

        $attempts = QuizAttempt::with('quiz')
            ->where('user_id', $child->id)
            ->where('status', 'submitted')
            ->whereNotNull('score')
            ->orderByDesc('submitted_at')
            ->get();

        $ekskul = ExtracurricularScore::with('extracurricular')
            ->where('student_id', $child->id)
            ->orderByDesc('academic_year')
            ->orderBy('semester')
            ->get();

        $latestIds = QuranProgress::select(DB::raw('MAX(id) as id'))
            ->where('student_id', $child->id)
            ->groupBy('category')
            ->pluck('id');
        $mengaji = QuranProgress::with('recorder')->whereIn('id', $latestIds)->get();

        return view('guardian.grades', compact('child', 'children', 'submissions', 'attempts', 'ekskul', 'mengaji'));
    }

    /** Prestasi Siswa */
    public function achievements(Request $request)
    {
        [$child, $children] = $this->resolveChildAndSiblings($request);

        $prestasis = Prestasi::where('student_id', $child->id)
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->latest('event_date')
            ->paginate(20)
            ->withQueryString();

        $categories = Prestasi::$categories;

        return view('guardian.achievements', compact('child', 'children', 'prestasis', 'categories'));
    }

    /** Rapor Siswa (web) */
    public function rapor(Request $request)
    {
        [$child, $children] = $this->resolveChildAndSiblings($request);

        $semester     = (int) $request->input('semester', 1);
        $academicYear = $request->input('academic_year', $this->currentAcademicYear());

        $raporCtrl = app(RaporController::class);
        $data = $raporCtrl->gatherRaporDataPublic($child, $semester, $academicYear);

        return view('guardian.rapor', array_merge($data, compact('child', 'children', 'semester', 'academicYear')));
    }

    /** Rapor PDF */
    public function raporPdf(Request $request)
    {
        [$child] = $this->resolveChildAndSiblings($request);

        $semester     = (int) $request->input('semester', 1);
        $academicYear = $request->input('academic_year', $this->currentAcademicYear());

        $raporCtrl = app(RaporController::class);
        $data = $raporCtrl->gatherRaporDataPublic($child, $semester, $academicYear);

        $pdf = Pdf::loadView('rapor.pdf', array_merge(
            $data,
            ['student' => $child, 'semester' => $semester, 'academicYear' => $academicYear]
        ))->setPaper('a4', 'portrait');

        $filename = 'Rapor_'.str_replace(' ', '_', $child->name).'_Sem'.$semester.'_'.str_replace('/', '-', $academicYear).'.pdf';
        return $pdf->download($filename);
    }

    /** Tagihan SPP / Tagihan Sekolah Anak */
    public function tagihan(Request $request)
    {
        [$child, $children] = $this->resolveChildAndSiblings($request);

        $tagihan = SchoolBill::where('student_id', $child->id)
            ->when($request->filled('year'), fn ($q) => $q->where('year', $request->year))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get();

        $totalUnpaid = $tagihan->whereIn('status', ['unpaid', 'overdue'])->sum('amount');
        $types  = SchoolBill::$types;
        $months = SchoolBill::$months;
        $years  = $tagihan->pluck('year')->unique()->sort()->reverse()->values();

        return view('guardian.tagihan', compact('child', 'children', 'tagihan', 'totalUnpaid', 'types', 'months', 'years'));
    }

    /** Jadwal Pelajaran Anak */
    public function jadwal(Request $request)
    {
        [$child, $children] = $this->resolveChildAndSiblings($request);

        $classroomIds = $child->classrooms()->pluck('classrooms.id');
        $schedules = Schedule::with('course:id,title', 'teacher:id,name', 'classroom:id,name')
            ->whereIn('classroom_id', $classroomIds)
            ->orderByRaw("FIELD(day, 'mon','tue','wed','thu','fri','sat','sun')")
            ->orderBy('start_time')
            ->get()
            ->groupBy('day');

        $days = ScheduleController::$days;

        return view('guardian.jadwal', compact('child', 'children', 'schedules', 'days'));
    }

    private function currentAcademicYear(): string
    {
        $y = (int) date('Y');
        $m = (int) date('m');
        return $m >= 7 ? "{$y}/".($y + 1) : ($y - 1)."/{$y}";
    }
}
