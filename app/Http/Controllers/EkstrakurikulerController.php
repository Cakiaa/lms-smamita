<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;
use App\Models\ExtracurricularScore;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EkstrakurikulerController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(Auth::user()->hasRole([User::SUPER_ADMIN, User::ADMIN]), 403);
    }

    private function authorizeStaff(): void
    {
        $u = Auth::user();
        abort_unless($u->isTeacher() || $u->hasRole([User::SUPER_ADMIN, User::ADMIN]), 403);
    }

    private function authorizePembina(Extracurricular $ekskul): void
    {
        $u       = Auth::user();
        $isAdmin = $u->hasRole([User::SUPER_ADMIN, User::ADMIN]);
        abort_unless($u->isTeacher() || $isAdmin, 403);
        // Jika ekskul punya pembina, hanya pembina itu atau admin yang boleh input nilai
        if ($ekskul->pembina_id !== null) {
            abort_unless($ekskul->pembina_id === $u->id || $isAdmin, 403,
                'Hanya pembina ekskul ini yang dapat menginput nilai.');
        }
    }

    /** Daftar ekskul — admin: kelola, guru/siswa: lihat saja */
    public function index()
    {
        /** @var User $user */
        $user    = Auth::user();
        $isAdmin = $user->hasRole([User::SUPER_ADMIN, User::ADMIN]);

        $ekskuls = Extracurricular::with('pembina')
            ->when(!$isAdmin, fn ($q) => $q->where('is_active', true))
            ->orderBy('name')
            ->paginate(20);

        return view('ekskul.index', compact('ekskuls', 'isAdmin'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        $teachers = User::whereHas('roles', fn ($q) => $q->where('name', User::TEACHER))
                        ->orderBy('name')->get(['id', 'name']);
        return view('ekskul.form', compact('teachers'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();
        $data = $request->validate([
            'name'        => 'required|string|max:100|unique:extracurriculars,name',
            'description' => 'nullable|string',
            'pembina_id'  => 'nullable|exists:users,id',
            'is_active'   => 'nullable|boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);
        Extracurricular::create($data);

        return redirect()->route('ekskul.index')
            ->with('status', 'Ekstrakulikuler berhasil ditambahkan.');
    }

    public function edit(Extracurricular $ekskul)
    {
        $this->authorizeAdmin();
        $teachers = User::whereHas('roles', fn ($q) => $q->where('name', User::TEACHER))
                        ->orderBy('name')->get(['id', 'name']);
        return view('ekskul.form', compact('ekskul', 'teachers'));
    }

    public function update(Request $request, Extracurricular $ekskul)
    {
        $this->authorizeAdmin();
        $data = $request->validate([
            'name'        => 'required|string|max:100|unique:extracurriculars,name,'.$ekskul->id,
            'description' => 'nullable|string',
            'pembina_id'  => 'nullable|exists:users,id',
            'is_active'   => 'nullable|boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);
        $ekskul->update($data);

        return redirect()->route('ekskul.index')
            ->with('status', 'Ekstrakulikuler berhasil diperbarui.');
    }

    public function destroy(Extracurricular $ekskul)
    {
        $this->authorizeAdmin();
        $ekskul->delete();
        return back()->with('status', 'Ekstrakulikuler dihapus.');
    }

    /** Form input nilai untuk satu ekskul — admin atau pembina ekskul tersebut */
    public function nilai(Request $request, Extracurricular $ekskul)
    {
        $this->authorizePembina($ekskul);

        $academic_year = $request->input('academic_year', date('Y').'/'.((int)date('Y')+1));
        $semester      = (int) $request->input('semester', 1);

        $students = User::whereHas('roles', fn ($q) => $q->where('name', User::STUDENT))
                        ->orderBy('name')
                        ->get(['id', 'name', 'nis_nip']);

        // Satu query untuk score + notes, di-extract pakai pluck
        $scores = ExtracurricularScore::where('extracurricular_id', $ekskul->id)
            ->where('academic_year', $academic_year)
            ->where('semester', $semester)
            ->get(['student_id', 'score', 'notes']);

        $existingScores = $scores->pluck('score', 'student_id')->toArray();
        $existing       = $scores->pluck('notes', 'student_id')->toArray();

        return view('ekskul.nilai', compact(
            'ekskul', 'students', 'existing', 'existingScores', 'academic_year', 'semester'
        ));
    }

    /** Simpan/perbarui nilai ekskul bulk */
    public function saveNilai(Request $request, Extracurricular $ekskul)
    {
        $this->authorizePembina($ekskul);

        $data = $request->validate([
            'academic_year' => 'required|string|max:10',
            'semester'      => 'required|in:1,2',
            'scores'        => 'nullable|array',
            'scores.*'      => 'nullable|integer|min:0|max:100',
            'notes'         => 'nullable|array',
            'notes.*'       => 'nullable|string|max:255',
        ]);

        foreach ($data['scores'] ?? [] as $studentId => $score) {
            if ($score === null) continue;
            ExtracurricularScore::updateOrCreate(
                [
                    'student_id'          => $studentId,
                    'extracurricular_id'  => $ekskul->id,
                    'academic_year'       => $data['academic_year'],
                    'semester'            => $data['semester'],
                ],
                [
                    'score' => (int) $score,
                    'notes' => $data['notes'][$studentId] ?? null,
                ]
            );
        }

        return redirect()->route('ekskul.nilai', [
                'ekskul'        => $ekskul,
                'academic_year' => $data['academic_year'],
                'semester'      => $data['semester'],
            ])
            ->with('status', 'Nilai ekstrakulikuler berhasil disimpan.');
    }

    /** Siswa: lihat nilai ekskul milik sendiri */
    public function myScores(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless($user->isStudent(), 403);

        $scores = ExtracurricularScore::with('extracurricular')
            ->where('student_id', $user->id)
            ->when($request->filled('academic_year'), fn ($q) => $q->where('academic_year', $request->academic_year))
            ->orderByDesc('academic_year')
            ->orderBy('semester')
            ->get();

        $years = ExtracurricularScore::where('student_id', $user->id)
            ->distinct()->orderByDesc('academic_year')->pluck('academic_year');

        return view('ekskul.my-scores', compact('scores', 'years'));
    }
}
