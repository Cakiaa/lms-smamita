<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AttendanceController extends Controller
{
    // ── Student: lihat riwayat absensi sendiri ────────────────────────────────
    public function index()
    {
        $user = Auth::user();

        if ($user->isStudent()) {
            $records = Attendance::where('user_id', $user->id)
                ->with('session.classroom', 'session.course')
                ->latest()->paginate(20);
            return view('attendance.student', compact('records'));
        }

        // Guru / admin: pilih kelas dulu
        $classrooms = $this->teacherClassrooms($user);
        $sessions   = AttendanceSession::where('opened_by', $user->id)
            ->orWhereHas('classroom', fn ($q) =>
                $q->whereIn('id', $classrooms->pluck('id'))
            )
            ->with('classroom', 'course')
            ->latest()->paginate(20);

        return view('attendance.index', compact('sessions', 'classrooms'));
    }

    // ── Guru: form buka sesi absensi ──────────────────────────────────────────
    public function create()
    {
        $user       = Auth::user();
        $classrooms = $this->teacherClassrooms($user);
        $courses    = Course::where('instructor_id', $user->id)->where('status', 'published')->get();

        return view('attendance.create', compact('classrooms', 'courses'));
    }

    // ── Guru: simpan sesi & input absensi manual ──────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'classroom_id' => 'required|exists:classrooms,id',
            'course_id'    => 'nullable|exists:courses,id',
            'title'        => 'required|string|max:255',
            'tanggal'      => 'required|date',
        ]);

        $session = AttendanceSession::create([
            'classroom_id' => $request->classroom_id,
            'course_id'    => $request->course_id,
            'opened_by'    => Auth::id(),
            'title'        => $request->title,
            'method'       => 'manual',
            'qr_token'     => Str::random(32),
            'opens_at'     => $request->tanggal . ' 00:00:00',
            'closes_at'    => $request->tanggal . ' 23:59:59',
        ]);

        return redirect()->route('attendance.fill', $session);
    }

    // ── Guru: isi absensi per siswa ───────────────────────────────────────────
    public function fill(AttendanceSession $session)
    {
        $this->authorizeSession($session);

        $classroom = $session->classroom()->with('students')->firstOrFail();
        $existing  = $session->attendances()->pluck('status', 'user_id');

        return view('attendance.fill', compact('session', 'classroom', 'existing'));
    }

    // ── Guru: simpan absensi per siswa ────────────────────────────────────────
    public function saveFill(Request $request, AttendanceSession $session)
    {
        $this->authorizeSession($session);

        $statuses = $request->input('status', []); // [user_id => status]

        if (empty($statuses)) {
            return redirect()->route('attendance.show', $session)
                ->with('status', 'Absensi berhasil disimpan.');
        }

        $now  = now();
        $rows = collect($statuses)->map(fn ($status, $userId) => [
            'attendance_session_id' => $session->id,
            'user_id'               => (int) $userId,
            'status'                => $status,
            'checked_in_at'         => $now,
            'created_at'            => $now,
            'updated_at'            => $now,
        ])->values()->all();

        Attendance::upsert($rows, ['attendance_session_id', 'user_id'], ['status', 'checked_in_at', 'updated_at']);

        return redirect()->route('attendance.show', $session)
            ->with('status', 'Absensi berhasil disimpan.');
    }

    // ── Detail sesi ───────────────────────────────────────────────────────────
    public function show(AttendanceSession $session)
    {
        $this->authorizeSession($session);

        $attendances = $session->attendances()->with('user')->get();
        $summary     = $attendances->groupBy('status')->map->count();

        return view('attendance.show', compact('session', 'attendances', 'summary'));
    }

    // ── Hapus sesi ────────────────────────────────────────────────────────────
    public function destroy(AttendanceSession $session)
    {
        $this->authorizeSession($session);
        $session->delete();
        return back()->with('status', 'Sesi absensi dihapus.');
    }

    // ── Helpers ───────────────────────────────────────────────────────────────
    private function teacherClassrooms(User $user)
    {
        if ($user->hasRole([User::SUPER_ADMIN, User::ADMIN])) {
            return Classroom::all();
        }
        return Classroom::whereHas('schedules', fn ($q) => $q->where('teacher_id', $user->id))->get();
    }

    private function authorizeSession(AttendanceSession $session): void
    {
        $user = Auth::user();
        if ($user->hasRole([User::SUPER_ADMIN, User::ADMIN])) return;
        if ($session->opened_by !== $user->id) abort(403);
    }
}
