<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\StudentNote;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentNoteController extends Controller
{
    private function authorizeWriter(): void
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless(
            $user->isTeacher() || $user->hasRole([User::SUPER_ADMIN, User::ADMIN]),
            403
        );
    }

    private function authorizeOwner(StudentNote $note): void
    {
        /** @var User $user */
        $user = Auth::user();
        $isAdmin = $user->hasRole([User::SUPER_ADMIN, User::ADMIN]);
        abort_unless($note->written_by === $user->id || $isAdmin, 403);
    }

    /** Teacher/Admin: daftar semua catatan */
    public function index(Request $request)
    {
        $this->authorizeWriter();

        /** @var User $user */
        $user  = Auth::user();
        $isAdmin = $user->hasRole([User::SUPER_ADMIN, User::ADMIN]);

        $query = StudentNote::with('student', 'author')
            ->when(!$isAdmin, fn ($q) => $q->where('written_by', $user->id))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('search'), fn ($q) =>
                $q->whereHas('student', fn ($s) =>
                    $s->where('name', 'like', '%'.$request->search.'%')
                      ->orWhere('nis_nip', 'like', '%'.$request->search.'%')
                )
            )
            ->latest('happened_at');

        $notes = $query->paginate(20)->withQueryString();
        $categories = StudentNote::$categories;

        return view('student-notes.index', compact('notes', 'categories'));
    }

    /** Teacher/Admin: form buat catatan baru */
    public function create(Request $request)
    {
        $this->authorizeWriter();

        $students = User::whereHas('roles', fn ($q) => $q->where('name', User::STUDENT))
            ->orderBy('name')->get(['id', 'name', 'nis_nip']);

        $selectedStudent = $request->filled('student_id')
            ? User::find($request->student_id)
            : null;

        $categories = StudentNote::$categories;
        return view('student-notes.form', compact('students', 'selectedStudent', 'categories'));
    }

    /** Teacher/Admin: simpan catatan */
    public function store(Request $request)
    {
        $this->authorizeWriter();

        $data = $request->validate([
            'student_id'  => 'required|exists:users,id',
            'category'    => 'required|in:akademik,sikap,prestasi,konseling,kesehatan,lainnya',
            'title'       => 'required|string|max:200',
            'content'     => 'required|string',
            'happened_at' => 'required|date',
            'is_private'  => 'nullable|boolean',
        ]);

        $data['written_by'] = Auth::id();
        $data['is_private'] = $request->boolean('is_private');

        StudentNote::create($data);

        return redirect()->route('student-notes.index')
            ->with('status', 'Catatan berhasil disimpan.');
    }

    /** Teacher/Admin: detail catatan */
    public function show(StudentNote $studentNote)
    {
        /** @var User $user */
        $user = Auth::user();
        $isAdmin = $user->hasRole([User::SUPER_ADMIN, User::ADMIN]);

        if ($user->isStudent()) {
            abort_unless($studentNote->student_id === $user->id && !$studentNote->is_private, 403);
        } else {
            abort_unless($studentNote->written_by === $user->id || $isAdmin, 403);
        }

        $studentNote->load('student', 'author');
        return view('student-notes.show', compact('studentNote'));
    }

    /** Teacher/Admin: form edit */
    public function edit(StudentNote $studentNote)
    {
        $this->authorizeOwner($studentNote);

        $students = User::whereHas('roles', fn ($q) => $q->where('name', User::STUDENT))
            ->orderBy('name')->get(['id', 'name', 'nis_nip']);

        $categories = StudentNote::$categories;
        $note = $studentNote->load('student');
        return view('student-notes.form', compact('students', 'categories', 'note'));
    }

    /** Teacher/Admin: perbarui catatan */
    public function update(Request $request, StudentNote $studentNote)
    {
        $this->authorizeOwner($studentNote);

        $data = $request->validate([
            'student_id'  => 'required|exists:users,id',
            'category'    => 'required|in:akademik,sikap,prestasi,konseling,kesehatan,lainnya',
            'title'       => 'required|string|max:200',
            'content'     => 'required|string',
            'happened_at' => 'required|date',
            'is_private'  => 'nullable|boolean',
        ]);

        $data['is_private'] = $request->boolean('is_private');
        $studentNote->update($data);

        return redirect()->route('student-notes.index')
            ->with('status', 'Catatan berhasil diperbarui.');
    }

    /** Teacher/Admin: hapus catatan */
    public function destroy(StudentNote $studentNote)
    {
        $this->authorizeOwner($studentNote);
        $studentNote->delete();
        return back()->with('status', 'Catatan dihapus.');
    }

    /** Student: lihat catatan milik sendiri */
    public function myNotes(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless($user->isStudent(), 403);

        $notes = StudentNote::with('author')
            ->where('student_id', $user->id)
            ->where('is_private', false)
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->latest('happened_at')
            ->paginate(15)
            ->withQueryString();

        $categories = StudentNote::$categories;
        return view('student-notes.my-notes', compact('notes', 'categories'));
    }
}
