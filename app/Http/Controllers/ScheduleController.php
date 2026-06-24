<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Course;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public static array $days = [
        'mon' => 'Senin',
        'tue' => 'Selasa',
        'wed' => 'Rabu',
        'thu' => 'Kamis',
        'fri' => 'Jumat',
        'sat' => 'Sabtu',
    ];

    private function authorizeAdmin(): void
    {
        $user = Auth::user();
        abort_unless(
            $user instanceof User && $user->hasRole([User::SUPER_ADMIN, User::ADMIN]),
            403
        );
    }

    /** Data shared antara create() dan edit() */
    private function formData(): array
    {
        return [
            'classrooms' => Classroom::orderBy('name')->get(),
            'courses'    => Course::orderBy('title')->get(['id', 'title']),
            'teachers'   => User::whereHas('roles', fn ($q) => $q->where('name', User::TEACHER))
                               ->orderBy('name')->get(['id', 'name']),
            'days'       => self::$days,
        ];
    }

    /** Validasi shared antara store() dan update() */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'classroom_id' => 'required|exists:classrooms,id',
            'course_id'    => 'nullable|exists:courses,id',
            'teacher_id'   => 'nullable|exists:users,id',
            'day'          => 'required|in:mon,tue,wed,thu,fri,sat',
            'start_time'   => 'required|date_format:H:i',
            'end_time'     => 'required|date_format:H:i|after:start_time',
            'room'         => 'nullable|string|max:50',
        ]);
    }

    /** Admin: semua jadwal, difilter per kelas */
    public function index(Request $request)
    {
        /** @var User $user */
        $user    = Auth::user();
        $isAdmin = $user->hasRole([User::SUPER_ADMIN, User::ADMIN]);

        $classrooms        = Classroom::orderBy('name')->get(['id', 'name']);
        $selectedClassroom = $request->input('classroom_id', $classrooms->first()?->id);

        $schedules = Schedule::with('course:id,title', 'teacher:id,name', 'classroom:id,name')
            ->when($selectedClassroom, fn ($q) => $q->where('classroom_id', $selectedClassroom))
            ->orderByRaw("FIELD(day, 'mon','tue','wed','thu','fri','sat','sun')")
            ->orderBy('start_time')
            ->get()
            ->groupBy('day');

        $days = self::$days;

        return view('jadwal.index', compact('schedules', 'classrooms', 'selectedClassroom', 'isAdmin', 'days'));
    }

    /** Siswa/Guru: jadwal pribadi */
    public function mySchedule()
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->isStudent()) {
            $classroomIds = $user->classrooms()->pluck('classrooms.id');
            $schedules    = Schedule::with('course:id,title', 'teacher:id,name', 'classroom:id,name')
                ->whereIn('classroom_id', $classroomIds)
                ->orderByRaw("FIELD(day, 'mon','tue','wed','thu','fri','sat','sun')")
                ->orderBy('start_time')
                ->get()
                ->groupBy('day');
        } elseif ($user->isTeacher()) {
            $schedules = Schedule::with('course:id,title', 'classroom:id,name')
                ->where('teacher_id', $user->id)
                ->orderByRaw("FIELD(day, 'mon','tue','wed','thu','fri','sat','sun')")
                ->orderBy('start_time')
                ->get()
                ->groupBy('day');
        } else {
            return redirect()->route('jadwal.index');
        }

        $days = self::$days;
        return view('jadwal.my', compact('schedules', 'days', 'user'));
    }

    /** Kalender mingguan (semua role) */
    public function kalender(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $classroomFilter = $request->input('classroom');

        $query = Schedule::with('course:id,title', 'teacher:id,name', 'classroom:id,name');

        if ($classroomFilter) {
            $query->where('classroom_id', $classroomFilter);
        } elseif ($user instanceof User && $user->isStudent()) {
            $classroomIds = $user->classrooms()->pluck('classrooms.id');
            $query->whereIn('classroom_id', $classroomIds);
        } elseif ($user instanceof User && $user->isTeacher()) {
            $query->where('teacher_id', $user->id);
        }

        $schedules   = $query->orderBy('start_time')->get();
        $scheduleMap = $schedules->groupBy('day');

        $classrooms = Classroom::orderBy('name')->get(['id', 'name']);
        $isAdmin    = $user instanceof User && $user->hasRole([User::SUPER_ADMIN, User::ADMIN]);

        return view('jadwal.kalender', compact('scheduleMap', 'classrooms', 'isAdmin'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        return view('jadwal.form', $this->formData());
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();
        $data = $this->validatedData($request);
        Schedule::create($data);

        return redirect()->route('jadwal.index', ['classroom_id' => $data['classroom_id']])
            ->with('status', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Schedule $jadwal)
    {
        $this->authorizeAdmin();
        return view('jadwal.form', array_merge($this->formData(), compact('jadwal')));
    }

    public function update(Request $request, Schedule $jadwal)
    {
        $this->authorizeAdmin();
        $jadwal->update($this->validatedData($request));

        return redirect()->route('jadwal.index', ['classroom_id' => $jadwal->classroom_id])
            ->with('status', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $jadwal)
    {
        $this->authorizeAdmin();
        $jadwal->delete();

        return back()->with('status', 'Jadwal dihapus.');
    }
}
