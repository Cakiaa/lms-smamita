@extends('layouts.guest')
@section('title','Verifikasi 2FA')
@section('content')

<div class="text-center mb-4">
    <div class="rounded-circle d-inline-grid mb-2"
         style="width:56px;height:56px;background:rgba(27,61,140,.1);place-items:center;">
        <i class="bi bi-shield-lock-fill fs-4" style="color:#1B3D8C;"></i>
    </div>
    <h5 class="fw-bold mb-1">Verifikasi Dua Langkah</h5>
    <p class="text-muted small mb-0">Masukkan kode dari aplikasi authenticator Anda.</p>
</div>

@if($errors->any())
    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

<div id="otp-section">
    <form method="POST" action="{{ route('two-factor.login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label small fw-semibold">Kode OTP (6 digit)</label>
            <input type="text" name="code" class="form-control text-center fw-bold fs-5 letter-spacing-wide"
                   maxlength="6" inputmode="numeric" pattern="\d{6}" autofocus
                   placeholder="••••••" autocomplete="one-time-code">
        </div>
        <button class="btn btn-primary w-100 mb-3">Verifikasi</button>
    </form>
    <div class="text-center">
        <button class="btn btn-link btn-sm text-muted small p-0" onclick="toggleRecovery()">
            Gunakan kode pemulihan
        </button>
    </div>
</div>

<div id="recovery-section" class="d-none">
    <form method="POST" action="{{ route('two-factor.login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label small fw-semibold">Kode Pemulihan</label>
            <input type="text" name="recovery_code" class="form-control"
                   placeholder="xxxx-xxxx-xxxx" autocomplete="off">
        </div>
        <button class="btn btn-primary w-100 mb-3">Masuk dengan Kode Pemulihan</button>
    </form>
    <div class="text-center">
        <button class="btn btn-link btn-sm text-muted small p-0" onclick="toggleRecovery()">
            Kembali ke kode OTP
        </button>
    </div>
</div>

<div class="text-center mt-4">
    <a href="{{ route('login') }}" class="small text-muted text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke login
    </a>
</div>

<script>
function toggleRecovery() {
    document.getElementById('otp-section').classList.toggle('d-none');
    document.getElementById('recovery-section').classList.toggle('d-none');
}
</script>
@endsection
