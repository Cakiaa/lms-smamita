<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Classroom;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    private function authorizeAdmin(): void
    {
        $user = Auth::user();
        abort_unless(
            $user instanceof User && $user->hasRole([User::SUPER_ADMIN, User::ADMIN]),
            403
        );
    }

    /** Halaman pengumuman untuk semua user */
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $role = match (true) {
            $user->hasRole(User::STUDENT)  => 'student',
            $user->hasRole(User::TEACHER)  => 'teacher',
            $user->hasRole(User::GUARDIAN) => 'guardian',
            default                        => 'all',
        };

        $announcements = Announcement::with('creator', 'classroom')
            ->active()
            ->forRole($role)
            ->latest('published_at')
            ->paginate(15);

        return view('announcements.index', compact('announcements'));
    }

    /** Detail pengumuman */
    public function show(Announcement $announcement)
    {
        abort_unless($announcement->is_published, 404);
        $announcement->load('creator', 'classroom');
        return view('announcements.show', compact('announcement'));
    }

    /* ── Admin ── */

    public function adminIndex(Request $request)
    {
        $this->authorizeAdmin();

        $announcements = Announcement::with('creator', 'classroom')
            ->when($request->filled('audience'), fn ($q) => $q->where('audience', $request->audience))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $audiences = Announcement::$audiences;

        return view('announcements.admin-index', compact('announcements', 'audiences'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        $classrooms = Classroom::orderBy('name')->get(['id', 'name']);
        $audiences  = Announcement::$audiences;
        return view('announcements.form', compact('classrooms', 'audiences'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();
        $data = $this->validatedData($request);
        $data['created_by']    = Auth::id();
        $data['published_at'] = $data['is_published'] ? now() : null;
        Announcement::create($data);

        return redirect()->route('announcements.admin')
            ->with('status', 'Pengumuman berhasil diterbitkan.');
    }

    public function edit(Announcement $announcement)
    {
        $this->authorizeAdmin();
        $classrooms = Classroom::orderBy('name')->get(['id', 'name']);
        $audiences  = Announcement::$audiences;
        return view('announcements.form', compact('announcement', 'classrooms', 'audiences'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $this->authorizeAdmin();
        $data = $this->validatedData($request);
        if ($data['is_published'] && !$announcement->published_at) {
            $data['published_at'] = now();
        }
        $announcement->update($data);

        return redirect()->route('announcements.admin')
            ->with('status', 'Pengumuman diperbarui.');
    }

    public function destroy(Announcement $announcement)
    {
        $this->authorizeAdmin();
        $announcement->delete();
        return back()->with('status', 'Pengumuman dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'title'        => 'required|string|max:200',
            'content'      => 'required|string',
            'audience'     => 'required|in:all,student,teacher,guardian',
            'classroom_id' => 'nullable|exists:classrooms,id',
            'is_published' => 'boolean',
            'expires_at'   => 'nullable|date|after:now',
        ]);
    }
}
