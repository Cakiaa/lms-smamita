<?php

namespace App\Http\Controllers;

use App\Models\CapaianPembelajaran;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\TeacherJournal;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JurnalController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $journals = TeacherJournal::with('course', 'classroom')
            ->when(!$user->hasRole([User::SUPER_ADMIN, User::ADMIN]),
                fn ($q) => $q->where('teacher_id', $user->id)
            )
            ->latest('tanggal')->paginate(20);

        return view('teacher.jurnal.index', compact('journals'));
    }

    public function create()
    {
        $user       = Auth::user();
        $courses    = Course::where('instructor_id', $user->id)->where('status', 'published')->get();
        $classrooms = Classroom::whereHas('schedules', fn ($q) => $q->where('teacher_id', $user->id))->get();

        return view('teacher.jurnal.form', compact('courses', 'classrooms'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id'             => 'required|exists:courses,id',
            'classroom_id'          => 'nullable|exists:classrooms,id',
            'tanggal'               => 'required|date',
            'jam_pelajaran'         => 'required|integer|min:1|max:10',
            'topik_materi'          => 'required|string|max:255',
            'cp_ids'                => 'nullable|array',
            'cp_ids.*'              => 'exists:capaian_pembelajaran,id',
            'kegiatan_pendahuluan'  => 'nullable|string',
            'kegiatan_inti'         => 'nullable|string',
            'kegiatan_penutup'      => 'nullable|string',
            'catatan_refleksi'      => 'nullable|string',
            'hadir'                 => 'nullable|integer|min:0',
            'tidak_hadir'           => 'nullable|integer|min:0',
            'status'                => 'in:draft,submitted',
        ]);

        $data['teacher_id'] = Auth::id();

        TeacherJournal::create($data);

        return redirect()->route('jurnal.index')->with('status', 'Jurnal berhasil disimpan.');
    }

    public function show(TeacherJournal $jurnal)
    {
        $this->authorize($jurnal);
        $jurnal->load('teacher', 'course', 'classroom');
        $cpList = CapaianPembelajaran::whereIn('id', $jurnal->cp_ids ?? [])->get();
        return view('teacher.jurnal.show', compact('jurnal', 'cpList'));
    }

    public function edit(TeacherJournal $jurnal)
    {
        $this->authorize($jurnal);
        $user       = Auth::user();
        $courses    = Course::where('instructor_id', $user->id)->where('status', 'published')->get();
        $classrooms = Classroom::whereHas('schedules', fn ($q) => $q->where('teacher_id', $user->id))->get();
        $cpList     = CapaianPembelajaran::where('course_id', $jurnal->course_id)->orderBy('order')->get();

        return view('teacher.jurnal.form', compact('jurnal', 'courses', 'classrooms', 'cpList'));
    }

    public function update(Request $request, TeacherJournal $jurnal)
    {
        $this->authorize($jurnal);

        $data = $request->validate([
            'course_id'             => 'required|exists:courses,id',
            'classroom_id'          => 'nullable|exists:classrooms,id',
            'tanggal'               => 'required|date',
            'jam_pelajaran'         => 'required|integer|min:1|max:10',
            'topik_materi'          => 'required|string|max:255',
            'cp_ids'                => 'nullable|array',
            'cp_ids.*'              => 'exists:capaian_pembelajaran,id',
            'kegiatan_pendahuluan'  => 'nullable|string',
            'kegiatan_inti'         => 'nullable|string',
            'kegiatan_penutup'      => 'nullable|string',
            'catatan_refleksi'      => 'nullable|string',
            'hadir'                 => 'nullable|integer|min:0',
            'tidak_hadir'           => 'nullable|integer|min:0',
            'status'                => 'in:draft,submitted',
        ]);

        $jurnal->update($data);

        return redirect()->route('jurnal.index')->with('status', 'Jurnal diperbarui.');
    }

    public function destroy(TeacherJournal $jurnal)
    {
        $this->authorize($jurnal);
        $jurnal->delete();
        return back()->with('status', 'Jurnal dihapus.');
    }

    // ── Ajax: ambil CP berdasarkan course ─────────────────────────────────────
    public function cpByCourse(Course $course)
    {
        $list = CapaianPembelajaran::where('course_id', $course->id)
            ->orderBy('order')->get(['id', 'kode', 'deskripsi']);
        return response()->json($list);
    }

    private function authorize(TeacherJournal $jurnal): void
    {
        $user = Auth::user();
        if ($user->hasRole([User::SUPER_ADMIN, User::ADMIN])) return;
        if ($jurnal->teacher_id !== $user->id) abort(403);
    }
}
