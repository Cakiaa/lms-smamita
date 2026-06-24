<?php

namespace App\Http\Controllers;

use App\Models\QuranProgress;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuranProgressController extends Controller
{
    private function authorizeWriter(): void
    {
        $u = Auth::user();
        abort_unless($u->isTeacher() || $u->hasRole([User::SUPER_ADMIN, User::ADMIN]), 403);
    }

    private function authorizeOwner(QuranProgress $mengaji): void
    {
        $u = Auth::user();
        abort_unless(
            $mengaji->recorded_by === $u->id || $u->hasRole([User::SUPER_ADMIN, User::ADMIN]),
            403, 'Anda tidak memiliki izin untuk mengubah catatan ini.'
        );
    }

    /**
     * Guru/Admin: ringkasan progres terbaru semua siswa.
     * Satu baris per siswa — menampilkan catatan terakhir per kategori.
     */
    public function index(Request $request)
    {
        $this->authorizeWriter();

        $category = $request->input('category', '');

        // Subquery: id record terbaru per (student, category) — reused for both paginated list and totals
        $latestIdsAll = QuranProgress::select(DB::raw('MAX(id) as id'))
            ->groupBy('student_id', 'category')
            ->pluck('id');

        $progress = QuranProgress::with('student', 'recorder')
            ->whereIn('id', $latestIdsAll)
            ->when($category, fn ($q) => $q->where('category', $category))
            ->when($request->filled('search'), fn ($q) =>
                $q->whereHas('student', fn ($s) =>
                    $s->where('name', 'like', '%'.$request->search.'%')
                      ->orWhere('nis_nip', 'like', '%'.$request->search.'%')
                )
            )
            ->orderBy(
                User::select('name')->whereColumn('users.id', 'quran_progress.student_id')
            )
            ->paginate(30)
            ->withQueryString();

        $categories = QuranProgress::$categories;

        $categoryTotals = QuranProgress::whereIn('id', $latestIdsAll)
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        return view('mengaji.index', compact('progress', 'categories', 'category', 'categoryTotals'));
    }

    /** Guru/Admin: riwayat lengkap satu siswa */
    public function history(Request $request, User $student)
    {
        $this->authorizeWriter();

        $records = QuranProgress::with('recorder')
            ->where('student_id', $student->id)
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->latest('tanggal')
            ->paginate(20)
            ->withQueryString();

        $categories = QuranProgress::$categories;
        return view('mengaji.history', compact('student', 'records', 'categories'));
    }

    /** Guru/Admin: form tambah catatan progres */
    public function create(Request $request)
    {
        $this->authorizeWriter();

        $students   = User::whereHas('roles', fn ($q) => $q->where('name', User::STUDENT))
                          ->orderBy('name')->get(['id', 'name', 'nis_nip']);
        $categories = QuranProgress::$categories;
        $hints      = QuranProgress::$pencapaianHints;
        $selected   = $request->filled('student_id') ? User::find($request->student_id) : null;

        return view('mengaji.form', compact('students', 'categories', 'hints', 'selected'));
    }

    public function store(Request $request)
    {
        $this->authorizeWriter();

        $data = $request->validate([
            'student_id'  => 'required|exists:users,id',
            'category'    => 'required|in:iqra,tahsin,tahfidz',
            'pencapaian'  => 'required|string|max:200',
            'nilai'       => 'required|integer|min:0|max:100',
            'keterangan'  => 'nullable|string',
            'tanggal'     => 'required|date',
        ]);

        $data['recorded_by'] = Auth::id();
        QuranProgress::create($data);

        // Kembali ke riwayat siswa ini jika ada redirect request
        $redirect = $request->input('redirect_to') === 'history'
            ? route('mengaji.history', $data['student_id'])
            : route('mengaji.index');

        return redirect($redirect)->with('status', 'Progres mengaji berhasil dicatat.');
    }

    public function edit(QuranProgress $mengaji)
    {
        $this->authorizeOwner($mengaji);

        $students   = User::whereHas('roles', fn ($q) => $q->where('name', User::STUDENT))
                          ->orderBy('name')->get(['id', 'name', 'nis_nip']);
        $categories = QuranProgress::$categories;
        $hints      = QuranProgress::$pencapaianHints;

        return view('mengaji.form', compact('mengaji', 'students', 'categories', 'hints'));
    }

    public function update(Request $request, QuranProgress $mengaji)
    {
        $this->authorizeOwner($mengaji);

        $data = $request->validate([
            'student_id'  => 'required|exists:users,id',
            'category'    => 'required|in:iqra,tahsin,tahfidz',
            'pencapaian'  => 'required|string|max:200',
            'nilai'       => 'required|integer|min:0|max:100',
            'keterangan'  => 'nullable|string',
            'tanggal'     => 'required|date',
        ]);

        $mengaji->update($data);

        return redirect()->route('mengaji.history', $mengaji->student_id)
            ->with('status', 'Catatan progres berhasil diperbarui.');
    }

    public function destroy(QuranProgress $mengaji)
    {
        $this->authorizeOwner($mengaji);
        $studentId = $mengaji->student_id;
        $mengaji->delete();

        return back()->with('status', 'Catatan dihapus.');
    }

    /** Siswa: lihat progres mengaji sendiri */
    public function myProgress(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless($user->isStudent(), 403);

        $records = QuranProgress::with('recorder')
            ->where('student_id', $user->id)
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->latest('tanggal')
            ->paginate(20)
            ->withQueryString();

        // Progres terbaru per kategori — subquery agar tidak load semua rows
        $latestIds = QuranProgress::select(DB::raw('MAX(id) as id'))
            ->where('student_id', $user->id)
            ->groupBy('category')
            ->pluck('id');
        $latest = QuranProgress::whereIn('id', $latestIds)->get()->keyBy('category');

        $categories = QuranProgress::$categories;

        return view('mengaji.my-progress', compact('records', 'latest', 'categories'));
    }
}
