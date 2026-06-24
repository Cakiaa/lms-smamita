<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\PointLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GamificationController extends Controller
{
    private function authorizeAdmin(): void
    {
        $user = Auth::user();
        abort_unless(
            $user instanceof User && $user->hasRole([User::SUPER_ADMIN, User::ADMIN]),
            403
        );
    }

    /** Leaderboard + poin saya */
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $myPoints = (int) PointLog::where('user_id', $user->id)->sum('points');

        // Leaderboard: top 20 siswa — eager-load badges to avoid N+1 in view
        $leaderboard = User::whereHas('roles', fn ($q) => $q->where('name', User::STUDENT))
            ->withSum('pointLogs', 'points')
            ->with('badges')
            ->orderByDesc('point_logs_sum_points')
            ->limit(20)
            ->get();

        // Peringkat saya: 1 SQL correlated subquery, tanpa load semua siswa ke PHP
        $myRank = null;
        if ($user->hasRole(User::STUDENT)) {
            $higherCount = User::whereHas('roles', fn ($q) => $q->where('name', User::STUDENT))
                ->whereRaw(
                    '(SELECT COALESCE(SUM(points), 0) FROM point_logs WHERE user_id = users.id) > ?',
                    [$myPoints]
                )
                ->count();
            $myRank = $higherCount + 1;
        }

        // Riwayat poin saya (10 terbaru)
        $myLogs = PointLog::where('user_id', $user->id)->latest()->limit(10)->get();

        // Badge saya
        $myBadges = $user->badges()->withPivot('awarded_at')->get();

        return view('gamifikasi.index', compact(
            'leaderboard', 'myPoints', 'myLogs', 'myBadges', 'myRank'
        ));
    }

    /** Koleksi badge siswa */
    public function badges()
    {
        /** @var User $user */
        $user      = Auth::user();
        $myPoints  = (int) PointLog::where('user_id', $user->id)->sum('points');
        $allBadges = Badge::orderBy('points_required')->get();
        $myBadges  = $user->badges()->withPivot('awarded_at')->get()->keyBy('id');

        return view('gamifikasi.badges', compact('myBadges', 'allBadges', 'myPoints'));
    }

    /* ── Admin: kelola badge ── */

    public function adminBadges()
    {
        $this->authorizeAdmin();
        $badges   = Badge::withCount('users')->orderBy('points_required')->get();
        $students = User::whereHas('roles', fn ($q) => $q->where('name', User::STUDENT))
            ->orderBy('name')
            ->get(['id', 'name']);
        return view('gamifikasi.admin-badges', compact('badges', 'students'));
    }

    public function storeBadge(Request $request)
    {
        $this->authorizeAdmin();
        Badge::create($request->validate([
            'name'            => 'required|string|max:100',
            'description'     => 'nullable|string|max:255',
            'icon'            => 'nullable|string|max:50',
            'points_required' => 'required|integer|min:0',
        ]));
        return back()->with('status', 'Badge berhasil dibuat.');
    }

    public function updateBadge(Request $request, Badge $badge)
    {
        $this->authorizeAdmin();
        $badge->update($request->validate([
            'name'            => 'required|string|max:100',
            'description'     => 'nullable|string|max:255',
            'icon'            => 'nullable|string|max:50',
            'points_required' => 'required|integer|min:0',
        ]));
        return back()->with('status', 'Badge diperbarui.');
    }

    public function destroyBadge(Badge $badge)
    {
        $this->authorizeAdmin();
        $badge->delete();
        return back()->with('status', 'Badge dihapus.');
    }

    /** Admin: beri poin ke siswa */
    public function awardPoints(Request $request)
    {
        $this->authorizeAdmin();
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'points'  => 'required|integer|min:1|max:1000',
            'reason'  => 'required|string|max:200',
        ]);

        PointLog::create($data);
        self::checkAndAwardBadges($data['user_id']);

        return back()->with('status', 'Poin berhasil diberikan ke siswa.');
    }

    /** Auto-award badge berdasarkan total poin. Panggil setelah poin ditambahkan. */
    public static function checkAndAwardBadges(int $userId): void
    {
        $total  = (int) PointLog::where('user_id', $userId)->sum('points');
        $earned = DB::table('user_badges')->where('user_id', $userId)->pluck('badge_id');

        $newBadges = Badge::where('points_required', '<=', $total)
            ->whereNotIn('id', $earned)
            ->get(['id']);

        if ($newBadges->isEmpty()) return;

        $now  = now();
        $rows = $newBadges->map(fn ($b) => [
            'user_id'    => $userId,
            'badge_id'   => $b->id,
            'awarded_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ])->all();

        DB::table('user_badges')->insert($rows);
    }
}
