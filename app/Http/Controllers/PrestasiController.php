<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrestasiController extends Controller
{
    private function authorizeWriter(): void
    {
        $user = Auth::user();
        abort_unless(
            $user->isTeacher() || $user->hasRole([User::SUPER_ADMIN, User::ADMIN]),
            403
        );
    }

    private function authorizeEditor(Prestasi $prestasi): void
    {
        $user = Auth::user();
        abort_unless(
            $prestasi->recorded_by === $user->id || $user->hasRole([User::SUPER_ADMIN, User::ADMIN]),
            403, 'Anda tidak memiliki izin untuk mengubah prestasi ini.'
        );
    }

    /** Admin/Guru: daftar semua prestasi — Siswa: milik sendiri */
    public function index(Request $request)
    {
        /** @var User $user */
        $user    = Auth::user();
        $isAdmin = $user->hasRole([User::SUPER_ADMIN, User::ADMIN]);
        $isWriter = $isAdmin || $user->isTeacher();

        $query = Prestasi::with('student', 'recorder')
            ->when(!$isWriter, fn ($q) => $q->where('student_id', $user->id))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('level'),    fn ($q) => $q->where('level',    $request->level))
            ->when($request->filled('search') && $isWriter, fn ($q) =>
                $q->whereHas('student', fn ($s) =>
                    $s->where('name', 'like', '%'.$request->search.'%')
                )
            )
            ->latest('event_date');

        $prestasis  = $query->paginate(20)->withQueryString();
        $categories = Prestasi::$categories;
        $levels     = Prestasi::$levels;

        return view('prestasi.index', compact('prestasis', 'categories', 'levels', 'isWriter'));
    }

    public function create(Request $request)
    {
        $this->authorizeWriter();
        $students   = User::whereHas('roles', fn ($q) => $q->where('name', User::STUDENT))
                          ->orderBy('name')->get(['id', 'name', 'nis_nip']);
        $categories = Prestasi::$categories;
        $levels     = Prestasi::$levels;
        $selected   = $request->filled('student_id') ? User::find($request->student_id) : null;

        return view('prestasi.form', compact('students', 'categories', 'levels', 'selected'));
    }

    public function store(Request $request)
    {
        $this->authorizeWriter();
        $data = $request->validate([
            'student_id'  => 'required|exists:users,id',
            'category'    => 'required|in:'.implode(',', array_keys(Prestasi::$categories)),
            'level'       => 'required|in:'.implode(',', array_keys(Prestasi::$levels)),
            'title'       => 'required|string|max:200',
            'peringkat'   => 'nullable|string|max:50',
            'organizer'   => 'nullable|string|max:150',
            'event_date'  => 'required|date',
            'description' => 'nullable|string',
        ]);
        $data['recorded_by'] = Auth::id();
        Prestasi::create($data);

        return redirect()->route('prestasi.index')
            ->with('status', 'Prestasi berhasil dicatat.');
    }

    public function show(Prestasi $prestasi)
    {
        /** @var User $user */
        $user = Auth::user();
        $isWriter = $user->isTeacher() || $user->hasRole([User::SUPER_ADMIN, User::ADMIN]);
        abort_unless($isWriter || $prestasi->student_id === $user->id, 403);

        $prestasi->load('student', 'recorder');
        return view('prestasi.show', compact('prestasi'));
    }

    public function edit(Prestasi $prestasi)
    {
        $this->authorizeEditor($prestasi);
        $students   = User::whereHas('roles', fn ($q) => $q->where('name', User::STUDENT))
                          ->orderBy('name')->get(['id', 'name', 'nis_nip']);
        $categories = Prestasi::$categories;
        $levels     = Prestasi::$levels;

        return view('prestasi.form', compact('prestasi', 'students', 'categories', 'levels'));
    }

    public function update(Request $request, Prestasi $prestasi)
    {
        $this->authorizeEditor($prestasi);
        $data = $request->validate([
            'student_id'  => 'required|exists:users,id',
            'category'    => 'required|in:'.implode(',', array_keys(Prestasi::$categories)),
            'level'       => 'required|in:'.implode(',', array_keys(Prestasi::$levels)),
            'title'       => 'required|string|max:200',
            'peringkat'   => 'nullable|string|max:50',
            'organizer'   => 'nullable|string|max:150',
            'event_date'  => 'required|date',
            'description' => 'nullable|string',
        ]);
        $prestasi->update($data);

        return redirect()->route('prestasi.index')
            ->with('status', 'Prestasi berhasil diperbarui.');
    }

    public function destroy(Prestasi $prestasi)
    {
        $this->authorizeEditor($prestasi);
        $prestasi->delete();
        return back()->with('status', 'Prestasi dihapus.');
    }
}
