@extends('layouts.app')
@section('title','Keamanan Akun')
@section('heading','Keamanan Akun')
@section('content')

@if(session('status'))
<div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
    {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row g-4">

    {{-- Ganti Password --}}
    <div class="col-lg-6">
    <div class="card border-0 shadow-sm">
        <div class="card-header" style="background:#1B3D8C;color:#fff;">
            <h6 class="mb-0 fw-bold"><i class="bi bi-key me-2"></i>Ganti Password</h6>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('profile.password') }}">@csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Password Saat Ini</label>
                    <input type="password" name="current_password"
                           class="form-control @error('current_password') is-invalid @enderror" required>
                    @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Password Baru</label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold small">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <button class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
                    <i class="bi bi-save me-1"></i>Ganti Password
                </button>
            </form>
        </div>
    </div>
    </div>

    {{-- Autentikasi Dua Faktor --}}
    <div class="col-lg-6">
    <div class="card border-0 shadow-sm">
        <div class="card-header" style="background:#F97316;color:#fff;">
            <h6 class="mb-0 fw-bold"><i class="bi bi-shield-lock me-2"></i>Autentikasi Dua Faktor (2FA)</h6>
        </div>
        <div class="card-body">
            @if($user->two_factor_confirmed_at)
            <div class="alert alert-success py-2 small mb-3">
                <i class="bi bi-shield-check me-1"></i>
                2FA aktif sejak {{ \Carbon\Carbon::parse($user->two_factor_confirmed_at)->format('d/m/Y') }}
            </div>
            <p class="text-muted small">Akun Anda lebih aman dengan verifikasi dua langkah.</p>
            <form method="POST" action="{{ route('profile.2fa.disable') }}">@csrf
                <button class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-shield-x me-1"></i>Nonaktifkan 2FA
                </button>
            </form>
            @else
            <p class="text-muted small mb-3">
                Aktifkan autentikasi dua faktor untuk keamanan ekstra. Anda memerlukan aplikasi authenticator
                seperti Google Authenticator atau Authy.
            </p>
            <form method="POST" action="{{ route('profile.2fa.enable') }}">@csrf
                <button class="btn btn-sm" style="background:#F97316;color:#fff;">
                    <i class="bi bi-shield-plus me-1"></i>Aktifkan 2FA
                </button>
            </form>
            @endif
        </div>
    </div>
    </div>

    {{-- Riwayat Login --}}
    <div class="col-12">
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between" style="background:#16a34a;color:#fff;">
            <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2"></i>Riwayat Login</h6>
            <span class="badge bg-white text-dark">{{ $loginHistory->count() }}</span>
        </div>
        <div class="card-body p-0">
        @forelse($loginHistory as $log)
        <div class="d-flex align-items-start gap-3 px-3 py-2 border-bottom">
            <div class="avatar avatar-sm rounded-2 flex-shrink-0"
                 style="background:{{ $log->successful ? '#f0fdf4' : '#fef2f2' }};color:{{ $log->successful ? '#16a34a' : '#dc2626' }};">
                <i class="bi bi-{{ $log->successful ? 'check-circle' : 'x-circle' }}"></i>
            </div>
            <div class="flex-fill">
                <div class="small fw-semibold">
                    {{ $log->successful ? 'Login Berhasil' : 'Login Gagal' }}
                    <span class="text-muted fw-normal">· {{ $log->platform ?? 'Unknown' }} · {{ $log->device ?? '-' }}</span>
                </div>
                <div class="text-muted" style="font-size:.7rem;">
                    <i class="bi bi-geo-alt me-1"></i>{{ $log->ip_address ?? '-' }}
                    &nbsp;·&nbsp;
                    {{ $log->logged_in_at?->format('d/m/Y H:i') ?? '-' }}
                </div>
            </div>
            @if($log->logged_in_at?->isToday())
            <span class="badge text-bg-light border flex-shrink-0" style="font-size:.6rem;">Hari ini</span>
            @endif
        </div>
        @empty
        <div class="text-center text-muted py-4 small">Belum ada riwayat login.</div>
        @endforelse
        </div>
    </div>
    </div>

</div>

@endsection
