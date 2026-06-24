@extends('layouts.app')
@section('title','Profil')@section('heading','Profil Saya')
@section('content')
@if(session('status'))
    <div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
        {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
<div class="row g-3">
    <div class="col-md-6 col-lg-6"><div class="card"><div class="card-body">
        <h6 class="fw-bold mb-3">Informasi Profil</h6>
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">@csrf @method('PUT')
            <div class="mb-3"><label class="form-label small fw-semibold">Nama</label>
                <input type="text" name="name" value="{{ old('name',$user->name) }}" class="form-control" required></div>
            <div class="mb-3"><label class="form-label small fw-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email',$user->email) }}" class="form-control" required></div>
            <div class="mb-3"><label class="form-label small fw-semibold">No. HP</label>
                <input type="text" name="phone" value="{{ old('phone',$user->phone) }}" class="form-control"></div>
            <div class="mb-3"><label class="form-label small fw-semibold">Alamat</label>
                <textarea name="address" class="form-control" rows="2">{{ old('address',$user->address) }}</textarea></div>
            <div class="mb-3"><label class="form-label small fw-semibold">Foto profil</label>
                <input type="file" name="avatar" class="form-control" accept="image/*"></div>
            <button class="btn btn-primary">Simpan</button>
        </form>
    </div></div></div>
    <div class="col-md-6 col-lg-6"><div class="card"><div class="card-body">
        <h6 class="fw-bold mb-3">Ubah Password</h6>
        <form method="POST" action="{{ route('profile.password') }}">@csrf @method('PUT')
            <div class="mb-3"><label class="form-label small fw-semibold">Password saat ini</label>
                <input type="password" name="current_password" class="form-control" required></div>
            <div class="mb-3"><label class="form-label small fw-semibold">Password baru</label>
                <input type="password" name="password" class="form-control" required></div>
            <div class="mb-3"><label class="form-label small fw-semibold">Konfirmasi password</label>
                <input type="password" name="password_confirmation" class="form-control" required></div>
            <button class="btn btn-primary">Ubah Password</button>
        </form>
    </div></div></div>
</div>

{{-- ── 2FA Management ─────────────────────────────────────────────── --}}
<div class="col-12">
<div class="card border-0 shadow-sm">
<div class="card-body">
    <div class="d-flex align-items-start justify-content-between mb-3">
        <div>
            <h6 class="fw-bold mb-1">
                <i class="bi bi-shield-lock me-2" style="color:#1B3D8C;"></i>Autentikasi Dua Faktor (2FA)
            </h6>
            <p class="text-muted small mb-0">
                Tambah lapisan keamanan ekstra. Setiap login Anda harus memasukkan kode dari aplikasi authenticator.
            </p>
        </div>
        @if($user->hasEnabledTwoFactorAuthentication())
            <span class="badge text-bg-success flex-shrink-0 ms-3">Aktif</span>
        @else
            <span class="badge text-bg-secondary flex-shrink-0 ms-3">Nonaktif</span>
        @endif
    </div>

    @if($user->hasEnabledTwoFactorAuthentication())
        {{-- QR Code --}}
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="p-3 rounded text-center" style="background:#f8f9ff;">
                    <div class="mb-2 small fw-semibold">Scan QR di aplikasi authenticator Anda:</div>
                    {!! $user->twoFactorQrCodeSvg() !!}
                    <div class="mt-2 text-muted" style="font-size:.7rem;">
                        Google Authenticator / Authy / Microsoft Authenticator
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded" style="background:#fff8f0;">
                    <div class="small fw-semibold mb-2" style="color:#D4891A;">
                        <i class="bi bi-key me-1"></i>Kode Pemulihan
                    </div>
                    <p class="text-muted small mb-2">
                        Simpan kode berikut di tempat aman. Gunakan jika Anda kehilangan akses ke aplikasi authenticator.
                    </p>
                    @foreach(json_decode(decrypt($user->two_factor_recovery_codes), true) ?? [] as $code)
                        <code class="d-block small mb-1" style="color:#1B3D8C;">{{ $code }}</code>
                    @endforeach
                </div>
            </div>
        </div>

        <form method="POST" action="{{ url('/user/two-factor-authentication') }}" class="d-inline">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger"
                    onclick="return confirm('Nonaktifkan 2FA? Akun Anda akan kurang aman.')">
                <i class="bi bi-shield-x me-1"></i>Nonaktifkan 2FA
            </button>
        </form>

    @elseif($user->two_factor_secret)
        {{-- Awaiting confirmation --}}
        <div class="alert alert-warning small py-2">
            <i class="bi bi-hourglass-split me-1"></i>
            2FA sudah diinisialisasi tetapi belum dikonfirmasi. Scan QR dan konfirmasi dengan kode OTP.
        </div>
        <div class="text-center p-3 mb-3" style="background:#f8f9ff;border-radius:.75rem;">
            {!! $user->twoFactorQrCodeSvg() !!}
        </div>
        <form method="POST" action="{{ url('/user/confirmed-two-factor-authentication') }}" class="d-flex gap-2">
            @csrf
            <input type="text" name="code" class="form-control form-control-sm"
                   maxlength="6" inputmode="numeric" placeholder="Kode OTP 6 digit" style="max-width:180px;" required>
            <button class="btn btn-sm btn-primary">Konfirmasi &amp; Aktifkan</button>
        </form>

    @else
        {{-- Enable 2FA --}}
        <form method="POST" action="{{ url('/user/two-factor-authentication') }}">
            @csrf
            <button class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
                <i class="bi bi-shield-check me-1"></i>Aktifkan 2FA
            </button>
        </form>
    @endif
</div>
</div>
</div>

</div>{{-- end row --}}
@endsection
