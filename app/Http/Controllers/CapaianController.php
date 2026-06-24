<?php

namespace App\Http\Controllers;

use App\Models\CapaianPembelajaran;
use App\Models\Course;
use App\Models\TujuanPembelajaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CapaianController extends Controller
{
    public function index(Course $course)
    {
        $this->authorizeTeacher($course);

        $cpList = CapaianPembelajaran::where('course_id', $course->id)
            ->with('tujuan')->orderBy('order')->get();

        return view('teacher.cp.index', compact('course', 'cpList'));
    }

    public function store(Request $request, Course $course)
    {
        $this->authorizeTeacher($course);

        $data = $request->validate([
            'kode'                    => 'nullable|string|max:20',
            'elemen'                  => 'nullable|string|max:100',
            'deskripsi'               => 'required|string',
            'alur_tujuan_pembelajaran'=> 'nullable|string',
        ]);

        $max = CapaianPembelajaran::where('course_id', $course->id)->max('order') ?? 0;
        CapaianPembelajaran::create(array_merge($data, [
            'course_id' => $course->id,
            'order'     => $max + 1,
        ]));

        return back()->with('status', 'Capaian Pembelajaran ditambahkan.');
    }

    public function update(Request $request, CapaianPembelajaran $cp)
    {
        $this->authorizeTeacher($cp->course);

        $data = $request->validate([
            'kode'                    => 'nullable|string|max:20',
            'elemen'                  => 'nullable|string|max:100',
            'deskripsi'               => 'required|string',
            'alur_tujuan_pembelajaran'=> 'nullable|string',
        ]);

        $cp->update($data);

        if ($request->wantsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('status', 'CP diperbarui.');
    }

    public function destroy(CapaianPembelajaran $cp)
    {
        $this->authorizeTeacher($cp->course);
        $cp->delete();
        return back()->with('status', 'CP dihapus.');
    }

    // ── Tujuan Pembelajaran (TP) per CP ───────────────────────────────────────
    public function storeTp(Request $request, CapaianPembelajaran $cp)
    {
        $this->authorizeTeacher($cp->course);

        $data = $request->validate([
            'kode'      => 'nullable|string|max:20',
            'deskripsi' => 'required|string',
        ]);

        $max = TujuanPembelajaran::where('capaian_pembelajaran_id', $cp->id)->max('order') ?? 0;
        TujuanPembelajaran::create(array_merge($data, [
            'capaian_pembelajaran_id' => $cp->id,
            'order' => $max + 1,
        ]));

        return back()->with('status', 'Tujuan Pembelajaran ditambahkan.');
    }

    public function destroyTp(TujuanPembelajaran $tp)
    {
        $this->authorizeTeacher($tp->capaian->course);
        $tp->delete();
        return back()->with('status', 'TP dihapus.');
    }

    private function authorizeTeacher(Course $course): void
    {
        $user = Auth::user();
        if ($user->hasRole([User::SUPER_ADMIN, User::ADMIN])) return;
        if ($course->instructor_id !== $user->id) abort(403);
    }
}
