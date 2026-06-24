<?php

namespace App\Http\Controllers;

use App\Models\Supervision;
use App\Models\SupervisionItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SupervisionController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(Auth::user()->hasRole([User::SUPER_ADMIN, User::ADMIN]), 403);
    }

    /** Admin: daftar semua supervisi — Teacher: daftar milik sendiri */
    public function index(Request $request)
    {
        /** @var User $user */
        $user    = Auth::user();
        $isAdmin = $user->hasRole([User::SUPER_ADMIN, User::ADMIN]);

        abort_unless($isAdmin || $user->isTeacher(), 403);

        $query = Supervision::with('supervised', 'supervisor')
            ->when(!$isAdmin, fn ($q) => $q->where('supervised_id', $user->id))
            ->when($request->filled('academic_year'), fn ($q) => $q->where('academic_year', $request->academic_year))
            ->when($request->filled('semester'),      fn ($q) => $q->where('semester',      $request->semester))
            ->when($request->filled('search') && $isAdmin, fn ($q) =>
                $q->whereHas('supervised', fn ($s) =>
                    $s->where('name', 'like', '%'.$request->search.'%')
                      ->orWhere('nis_nip', 'like', '%'.$request->search.'%')
                )
            )
            ->orderByDesc('academic_year')
            ->orderBy('semester')
            ->orderByDesc('supervisi_date');

        $supervisions = $query->paginate(20)->withQueryString();
        $years        = Supervision::distinct()->orderByDesc('academic_year')->pluck('academic_year');

        return view('supervisions.index', compact('supervisions', 'years', 'isAdmin'));
    }

    /** Admin: form buat supervisi baru */
    public function create(Request $request)
    {
        $this->authorizeAdmin();

        $teachers        = User::whereHas('roles', fn ($q) => $q->where('name', User::TEACHER))
                               ->orderBy('name')->get(['id', 'name', 'nis_nip']);
        $aspects         = Supervision::$aspects;
        $selectedTeacher = $request->filled('supervised_id') ? User::find($request->supervised_id) : null;

        return view('supervisions.form', compact('teachers', 'aspects', 'selectedTeacher'));
    }

    /** Admin: simpan supervisi + items */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'supervised_id'  => 'required|exists:users,id',
            'academic_year'  => 'required|string|max:10',
            'semester'       => 'required|in:1,2',
            'supervisi_date' => 'required|date',
            'status'         => 'required|in:draft,submitted',
            'overall_notes'  => 'nullable|string',
            'scores'         => 'required|array',
            'scores.*'       => 'required|integer|min:0|max:100',
            'item_notes'     => 'nullable|array',
            'item_notes.*'   => 'nullable|string',
        ]);

        // Cegah duplikat (1 guru, 1 tahun, 1 semester)
        $exists = Supervision::where('supervised_id', $data['supervised_id'])
            ->where('academic_year', $data['academic_year'])
            ->where('semester', $data['semester'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['semester' => 'Supervisi untuk guru ini di semester dan tahun ajaran yang sama sudah ada.'])->withInput();
        }

        $supervision = Supervision::create([
            'academic_year'  => $data['academic_year'],
            'semester'       => $data['semester'],
            'supervised_id'  => $data['supervised_id'],
            'supervisor_id'  => Auth::id(),
            'supervisi_date' => $data['supervisi_date'],
            'status'         => $data['status'],
            'overall_notes'  => $data['overall_notes'] ?? null,
        ]);

        foreach ($data['scores'] as $key => $score) {
            if (array_key_exists($key, Supervision::$aspects)) {
                SupervisionItem::create([
                    'supervision_id' => $supervision->id,
                    'aspect_key'     => $key,
                    'score'          => (int) $score,
                    'notes'          => $data['item_notes'][$key] ?? null,
                ]);
            }
        }

        $supervision->recalculate();

        return redirect()->route('supervisions.show', $supervision)
            ->with('status', 'Data supervisi berhasil disimpan.');
    }

    /** Detail / cetak supervisi */
    public function show(Supervision $supervision)
    {
        /** @var User $user */
        $user    = Auth::user();
        $isAdmin = $user->hasRole([User::SUPER_ADMIN, User::ADMIN]);

        abort_unless(
            $isAdmin || $supervision->supervised_id === $user->id,
            403
        );

        $supervision->load('supervised', 'supervisor', 'items');
        $aspects = Supervision::$aspects;

        return view('supervisions.show', compact('supervision', 'aspects'));
    }

    /** Admin: form edit */
    public function edit(Supervision $supervision)
    {
        $this->authorizeAdmin();

        $teachers = User::whereHas('roles', fn ($q) => $q->where('name', User::TEACHER))
                        ->orderBy('name')->get(['id', 'name', 'nis_nip']);
        $aspects  = Supervision::$aspects;
        $supervision->load('items');

        return view('supervisions.form', compact('supervision', 'teachers', 'aspects'));
    }

    /** Admin: perbarui */
    public function update(Request $request, Supervision $supervision)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'supervised_id'  => 'required|exists:users,id',
            'academic_year'  => 'required|string|max:10',
            'semester'       => 'required|in:1,2',
            'supervisi_date' => 'required|date',
            'status'         => 'required|in:draft,submitted',
            'overall_notes'  => 'nullable|string',
            'scores'         => 'required|array',
            'scores.*'       => 'required|integer|min:0|max:100',
            'item_notes'     => 'nullable|array',
            'item_notes.*'   => 'nullable|string',
        ]);

        // Cek duplikat, kecualikan record saat ini
        $exists = Supervision::where('supervised_id', $data['supervised_id'])
            ->where('academic_year', $data['academic_year'])
            ->where('semester', $data['semester'])
            ->where('id', '!=', $supervision->id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['semester' => 'Supervisi untuk guru ini di semester dan tahun ajaran yang sama sudah ada.'])->withInput();
        }

        $supervision->update([
            'academic_year'  => $data['academic_year'],
            'semester'       => $data['semester'],
            'supervised_id'  => $data['supervised_id'],
            'supervisi_date' => $data['supervisi_date'],
            'status'         => $data['status'],
            'overall_notes'  => $data['overall_notes'] ?? null,
        ]);

        // Upsert items
        foreach ($data['scores'] as $key => $score) {
            if (array_key_exists($key, Supervision::$aspects)) {
                SupervisionItem::updateOrCreate(
                    ['supervision_id' => $supervision->id, 'aspect_key' => $key],
                    ['score' => (int) $score, 'notes' => $data['item_notes'][$key] ?? null]
                );
            }
        }

        $supervision->recalculate();

        return redirect()->route('supervisions.show', $supervision)
            ->with('status', 'Data supervisi berhasil diperbarui.');
    }

    /** Admin: hapus */
    public function destroy(Supervision $supervision)
    {
        $this->authorizeAdmin();
        $supervision->delete();
        return redirect()->route('supervisions.index')
            ->with('status', 'Data supervisi dihapus.');
    }
}
