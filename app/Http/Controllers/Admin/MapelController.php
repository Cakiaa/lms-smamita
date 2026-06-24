<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MapelController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with('instructor')
            ->withCount(['enrollments', 'quizzes', 'assignments']);

        if ($s = $request->string('search')->value()) {
            $query->where(fn ($q) =>
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('meta_title', 'like', "%{$s}%")
            );
        }
        if ($request->filled('guru')) {
            $query->where('instructor_id', $request->guru);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $mapel    = $query->orderBy('title')->paginate(20)->withQueryString();
        $teachers = User::whereHas('roles', fn ($q) => $q->where('name', User::TEACHER))
            ->orderBy('name')->get(['id', 'name']);

        return view('admin.mapel.index', compact('mapel', 'teachers'));
    }

    public function create()
    {
        $teachers = $this->teacherList();
        return view('admin.mapel.form', compact('teachers'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug']    = Str::slug($data['title']) . '-' . Str::random(5);
        $data['is_free'] = true;
        $data['price']   = 0;
        $data['level']   = 'beginner';

        Course::create($data);

        return redirect()->route('admin.mapel.index')
            ->with('status', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit(Course $mapel)
    {
        $teachers = $this->teacherList();
        return view('admin.mapel.form', compact('mapel', 'teachers'));
    }

    public function update(Request $request, Course $mapel)
    {
        $data = $this->validated($request);
        $mapel->update($data);

        return redirect()->route('admin.mapel.index')
            ->with('status', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(Course $mapel)
    {
        $mapel->delete();
        return back()->with('status', 'Mata pelajaran dihapus.');
    }

    /** Halaman ringkasan guru pengajar & mapel yang diampu */
    public function guru(Request $request)
    {
        $teachers = User::whereHas('roles', fn ($q) => $q->where('name', User::TEACHER))
            ->with(['taughtCourses' => fn ($q) => $q->withCount(['enrollments', 'quizzes'])])
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.$request->search.'%'))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.mapel.guru', compact('teachers'));
    }

    private function teacherList()
    {
        return User::whereHas('roles', fn ($q) => $q->where('name', User::TEACHER))
            ->orderBy('name')->get(['id', 'name', 'nis_nip']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title'             => 'required|string|max:200',
            'meta_title'        => 'nullable|string|max:20',
            'instructor_id'     => 'nullable|exists:users,id',
            'short_description' => 'nullable|string|max:500',
            'status'            => 'required|in:published,draft',
        ]);
    }
}
