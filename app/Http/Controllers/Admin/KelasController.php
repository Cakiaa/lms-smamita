<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\User;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 25);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 25;

        $kelas = Classroom::with('homeroomTeacher')
            ->withCount('students')
            ->when($request->filled('search'), fn ($q) =>
                $q->where('name', 'like', '%' . $request->search . '%')
            )
            ->orderBy('name')
            ->paginate($perPage);

        return view('admin.kelas.index', compact('kelas'));
    }

    public function create()
    {
        $teachers = $this->teacherList();
        return view('admin.kelas.form', compact('teachers'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Classroom::create($data);
        return redirect()->route('admin.kelas.index')
            ->with('status', 'Kelas berhasil ditambahkan.');
    }

    public function edit(Classroom $kela)
    {
        $kela->load('students', 'homeroomTeacher');
        $teachers  = $this->teacherList();
        $allSiswa  = User::whereHas('roles', fn ($q) => $q->where('name', User::STUDENT))
            ->whereDoesntHave('classrooms', fn ($q) => $q->where('classrooms.id', $kela->id))
            ->orderBy('name')
            ->get(['id', 'name', 'nis_nip']);

        return view('admin.kelas.form', compact('kela', 'teachers', 'allSiswa'));
    }

    public function update(Request $request, Classroom $kela)
    {
        $data = $this->validated($request);
        $kela->update($data);
        return redirect()->route('admin.kelas.index')
            ->with('status', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Classroom $kela)
    {
        $kela->students()->detach();
        $kela->delete();
        return back()->with('status', 'Kelas dihapus.');
    }

    /** Tambah siswa ke kelas */
    public function addStudent(Request $request, Classroom $kela)
    {
        $request->validate(['student_id' => 'required|exists:users,id']);
        $kela->students()->syncWithoutDetaching([$request->student_id]);
        return back()->with('status', 'Siswa berhasil ditambahkan ke kelas.');
    }

    /** Keluarkan siswa dari kelas */
    public function removeStudent(Classroom $kela, User $student)
    {
        $kela->students()->detach($student->id);
        return back()->with('status', 'Siswa dikeluarkan dari kelas.');
    }

    private function teacherList()
    {
        return User::whereHas('roles', fn ($q) => $q->where('name', User::TEACHER))
            ->orderBy('name')->get(['id', 'name', 'nis_nip']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name'                => 'required|string|max:100',
            'code'                => 'nullable|string|max:20',
            'academic_year'       => 'nullable|string|max:20',
            'homeroom_teacher_id' => 'nullable|exists:users,id',
            'jurusan'             => 'nullable|string|max:100',
            'tipe_kelas'          => 'nullable|in:aktif,arsip',
        ]);
    }
}
