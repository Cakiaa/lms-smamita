<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CertificateController extends Controller
{
    private function authorizeAdmin(): void
    {
        $user = Auth::user();
        abort_unless(
            $user instanceof User && $user->hasRole([User::SUPER_ADMIN, User::ADMIN]),
            403
        );
    }

    /** Daftar sertifikat milik user yang login */
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $certificates = Certificate::with('course')
            ->where('user_id', $user->id)
            ->latest('issued_at')
            ->get();

        return view('certificates.index', compact('certificates'));
    }

    /** Detail + verifikasi publik via kode */
    public function verify(string $code)
    {
        $cert = Certificate::with('user', 'course')
            ->where('verification_code', $code)
            ->firstOrFail();

        return view('certificates.verify', compact('cert'));
    }

    /** Download PDF sertifikat */
    public function download(Certificate $certificate)
    {
        abort_unless($certificate->user_id === auth()->id(), 403);

        $pdf = Pdf::loadView('certificates.pdf', ['cert' => $certificate])
            ->setPaper('a4', 'landscape');

        $filename = 'Sertifikat_'.Str::slug($certificate->course?->title ?? 'LMS').'_'.Str::slug($certificate->user->name).'.pdf';

        return $pdf->download($filename);
    }

    /* ── Admin ── */

    /** Admin: semua sertifikat, dengan filter course/user */
    public function adminIndex(Request $request)
    {
        $this->authorizeAdmin();

        $certs = Certificate::with('user', 'course')
            ->when($request->filled('course_id'), fn ($q) => $q->where('course_id', $request->course_id))
            ->when($request->filled('search'),    fn ($q) =>
                $q->whereHas('user', fn ($u) => $u->where('name', 'like', '%'.$request->search.'%'))
            )
            ->latest('issued_at')
            ->paginate(30)
            ->withQueryString();

        $courses  = Course::orderBy('title')->get(['id', 'title']);
        $students = User::whereHas('roles', fn ($q) => $q->where('name', User::STUDENT))
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('certificates.admin-index', compact('certs', 'courses', 'students'));
    }

    /** Admin: terbitkan sertifikat ke siswa untuk 1 course */
    public function issue(Request $request)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'user_ids'  => 'required|array|min:1',
            'user_ids.*'=> 'exists:users,id',
            'final_score' => 'nullable|numeric|min:0|max:100',
        ]);

        $issued = 0;
        foreach ($data['user_ids'] as $uid) {
            if (Certificate::where('user_id', $uid)->where('course_id', $data['course_id'])->exists()) {
                continue;
            }
            Certificate::create([
                'user_id'            => $uid,
                'course_id'          => $data['course_id'],
                'certificate_number' => 'CERT-'.strtoupper(Str::random(10)),
                'verification_code'  => Str::uuid(),
                'final_score'        => $data['final_score'] ?? null,
                'issued_at'          => now(),
            ]);
            $issued++;
        }

        return back()->with('status', "{$issued} sertifikat berhasil diterbitkan.");
    }

    /** Admin: hapus sertifikat */
    public function destroy(Certificate $certificate)
    {
        $this->authorizeAdmin();
        $certificate->delete();
        return back()->with('status', 'Sertifikat dihapus.');
    }
}
