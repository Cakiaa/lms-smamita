<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LoginHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            // Catat percobaan gagal
            LoginHistory::create([
                'user_id' => optional(\App\Models\User::where('email', $request->email)->first())->id ?? 0,
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 255),
                'successful' => false,
            ]);
            throw ValidationException::withMessages(['email' => 'Email atau password salah.']);
        }

        $user = $request->user();
        if (! $user->is_active) {
            Auth::logout();
            throw ValidationException::withMessages(['email' => 'Akun Anda dinonaktifkan.']);
        }

        $request->session()->regenerate();

        // 2FA: if enabled, log out temporarily and redirect to challenge
        if ($user->hasEnabledTwoFactorAuthentication()) {
            $request->session()->put('login.id', $user->id);
            $request->session()->put('login.remember', $request->boolean('remember'));
            Auth::logout();
            return redirect()->route('two-factor.login');
        }

        $user->update(['is_online' => true, 'last_seen_at' => now()]);

        LoginHistory::create([
            'user_id' => $user->id,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
            'platform' => $request->userAgent(),
            'successful' => true,
            'logged_in_at' => now(),
        ]);

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request)
    {
        $user = $request->user();
        if ($user) {
            $user->update(['is_online' => false, 'last_seen_at' => now()]);
            LoginHistory::where('user_id', $user->id)->whereNull('logged_out_at')
                ->latest()->limit(1)->update(['logged_out_at' => now()]);
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
