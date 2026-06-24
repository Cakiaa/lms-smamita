<?php

namespace App\Http\Controllers;

use App\Models\SchoolBill;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SchoolBillController extends Controller
{
    /** Siswa: lihat tagihan sendiri */
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $query = SchoolBill::where('student_id', $user->id)->latest('due_date');

        // Sync overdue status on the fly
        $query->get()->each->syncStatus();

        $bills = SchoolBill::where('student_id', $user->id)
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('type'),   fn ($q) => $q->where('type',   $request->type))
            ->orderByRaw("CASE status WHEN 'overdue' THEN 1 WHEN 'unpaid' THEN 2 WHEN 'paid' THEN 3 ELSE 4 END")
            ->orderBy('due_date')
            ->paginate(20)
            ->withQueryString();

        $summary = [
            'total'   => SchoolBill::where('student_id', $user->id)->sum('amount'),
            'unpaid'  => SchoolBill::where('student_id', $user->id)->whereIn('status', ['unpaid','overdue'])->sum('amount'),
            'paid'    => SchoolBill::where('student_id', $user->id)->where('status', 'paid')->sum('amount'),
            'overdue' => SchoolBill::where('student_id', $user->id)->where('status', 'overdue')->count(),
        ];

        return view('tagihan.index', compact('bills', 'summary'));
    }

    /** Admin: daftar semua tagihan semua siswa */
    public function manage(Request $request)
    {
        $this->authorizeAdmin();

        $bills = SchoolBill::with('student')
            ->when($request->filled('status'), fn ($q) => $q->where('status',     $request->status))
            ->when($request->filled('type'),   fn ($q) => $q->where('type',       $request->type))
            ->when($request->filled('year'),   fn ($q) => $q->where('year',       $request->year))
            ->when($request->filled('search'), fn ($q) => $q->whereHas('student', fn ($s) =>
                $s->where('name', 'like', '%'.$request->search.'%')
                  ->orWhere('nis_nip', 'like', '%'.$request->search.'%')
            ))
            ->orderByRaw("CASE status WHEN 'overdue' THEN 1 WHEN 'unpaid' THEN 2 WHEN 'paid' THEN 3 ELSE 4 END")
            ->orderBy('due_date')
            ->paginate(25)
            ->withQueryString();

        $years    = SchoolBill::distinct()->orderByDesc('year')->pluck('year');
        $students = User::whereHas('roles', fn ($q) => $q->where('name', User::STUDENT))
            ->orderBy('name')->get(['id', 'name', 'nis_nip']);

        return view('tagihan.manage', compact('bills', 'years', 'students'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        $students = User::whereHas('roles', fn ($q) => $q->where('name', User::STUDENT))
            ->orderBy('name')->get(['id', 'name', 'nis_nip']);
        return view('tagihan.form', compact('students'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();
        $data = $this->validated($request);
        $data['created_by'] = Auth::id();

        // Bulk: buat tagihan untuk semua siswa yang dipilih
        $studentIds = (array) $data['student_id'];
        foreach ($studentIds as $sid) {
            SchoolBill::create(array_merge($data, ['student_id' => $sid]));
        }

        $count = count($studentIds);
        return redirect()->route('tagihan.manage')
            ->with('status', "Tagihan berhasil dibuat untuk {$count} siswa.");
    }

    public function edit(SchoolBill $tagihan)
    {
        $this->authorizeAdmin();
        $students = User::whereHas('roles', fn ($q) => $q->where('name', User::STUDENT))
            ->orderBy('name')->get(['id', 'name', 'nis_nip']);
        return view('tagihan.form', compact('tagihan', 'students'));
    }

    public function update(Request $request, SchoolBill $tagihan)
    {
        $this->authorizeAdmin();
        $data = $this->validated($request, isSingle: true);
        $tagihan->update($data);
        return redirect()->route('tagihan.manage')
            ->with('status', 'Tagihan berhasil diperbarui.');
    }

    public function destroy(SchoolBill $tagihan)
    {
        $this->authorizeAdmin();
        $tagihan->delete();
        return back()->with('status', 'Tagihan dihapus.');
    }

    /** Admin: tandai lunas */
    public function markPaid(Request $request, SchoolBill $tagihan)
    {
        $this->authorizeAdmin();
        $request->validate([
            'payment_method' => 'nullable|string|max:100',
            'paid_at'        => 'nullable|date',
        ]);

        $tagihan->update([
            'status'         => 'paid',
            'paid_at'        => $request->paid_at ?? now(),
            'payment_method' => $request->payment_method ?? 'tunai',
        ]);

        return back()->with('status', 'Tagihan berhasil ditandai lunas.');
    }

    /** Admin: tandai belum lunas (batal lunas) */
    public function markUnpaid(SchoolBill $tagihan)
    {
        $this->authorizeAdmin();
        $tagihan->update([
            'status'         => $tagihan->due_date->isPast() ? 'overdue' : 'unpaid',
            'paid_at'        => null,
            'payment_method' => null,
        ]);
        return back()->with('status', 'Status tagihan dikembalikan ke belum lunas.');
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function authorizeAdmin(): void
    {
        abort_unless(
            Auth::user()->hasRole([User::SUPER_ADMIN, User::ADMIN]),
            403
        );
    }

    private function validated(Request $request, bool $isSingle = false): array
    {
        $studentRule = $isSingle ? 'required|exists:users,id' : 'required|array|min:1';

        return $request->validate([
            'student_id'     => $studentRule,
            'student_id.*'   => 'exists:users,id',
            'type'           => 'required|in:spp,dsp,kegiatan,seragam,lainnya',
            'title'          => 'required|string|max:200',
            'amount'         => 'required|numeric|min:1000',
            'month'          => 'nullable|integer|min:1|max:12',
            'year'           => 'required|integer|min:2020|max:2100',
            'due_date'       => 'required|date',
            'note'           => 'nullable|string',
        ]);
    }
}
