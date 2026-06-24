<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LoginHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;

class TwoFactorChallengeController extends Controller
{
    public function __construct(private readonly TwoFactorAuthenticationProvider $provider) {}

    public function create()
    {
        if (!session('login.id')) {
            return redirect()->route('login');
        }
        return view('auth.two-factor-challenge');
    }

    public function store(Request $request)
    {
        $userId = $request->session()->get('login.id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('login');
        }

        $code     = str_replace(' ', '', $request->input('code', ''));
        $recovery = $request->input('recovery_code', '');

        $valid = false;

        if ($recovery) {
            // Recovery code
            $codes = json_decode(decrypt($user->two_factor_recovery_codes ?? '[]'), true) ?? [];
            if (in_array($recovery, $codes, true)) {
                $remaining = array_values(array_filter($codes, fn ($c) => $c !== $recovery));
                $user->forceFill(['two_factor_recovery_codes' => encrypt(json_encode($remaining))])->save();
                $valid = true;
            }
        } else {
            $valid = $this->provider->verify(decrypt($user->two_factor_secret), $code);
        }

        if (!$valid) {
            return back()->withErrors(['code' => 'Kode tidak valid atau sudah kadaluarsa.']);
        }

        $remember = $request->session()->pull('login.remember', false);
        $request->session()->forget('login.id');

        Auth::login($user, $remember);
        $request->session()->regenerate();
        $user->update(['is_online' => true, 'last_seen_at' => now()]);

        LoginHistory::create([
            'user_id'      => $user->id,
            'ip_address'   => $request->ip(),
            'user_agent'   => substr((string) $request->userAgent(), 0, 255),
            'successful'   => true,
            'logged_in_at' => now(),
        ]);

        return redirect()->intended(route('dashboard'));
    }
}
