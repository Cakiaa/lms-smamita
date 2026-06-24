@extends('layouts.guest')
@section('title', 'Masuk')
@section('content')

<div class="card card-md">
    <div class="card-body">
        <h2 class="h2 text-center mb-4">Masuk</h2>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible mb-3" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ $errors->first() }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="email">Email/Username</label>
                <input type="text"
                       name="email"
                       id="email"
                       value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="Email/Username"
                       autocomplete="off"
                       autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-2">
                <label class="form-label">
                    Password
                    <span class="form-label-description">
                        <a href="{{ route('password.request') }}" class="text-muted">Lupa password?</a>
                    </span>
                </label>
                <div class="input-group input-group-flat">
                    <input type="password"
                           name="password"
                           id="password-field"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Password"
                           autocomplete="off">
                    <span class="input-group-text">
                        <a href="#" class="link-secondary toggle-password" title="Tampilkan password">
                            <i class="bi bi-eye" id="toggle-password-icon"></i>
                        </a>
                    </span>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-2">
                <label class="form-check">
                    <input type="checkbox" name="remember" class="form-check-input">
                    <span class="form-check-label">Ingat saya di perangkat ini</span>
                </label>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </button>
            </div>
        </form>
    </div>

    <div class="hr-text">atau</div>

    <div class="card-body">
        <div class="alert alert-light border mb-0 small">
            <div class="fw-semibold mb-1 text-muted">Akun Demo <span class="text-body">(password: <code>password</code>)</span></div>
            <div class="text-muted">
                superadmin@smam1ta.sch.id<br>
                admin@smam1ta.sch.id &nbsp;·&nbsp; guru@smam1ta.sch.id<br>
                siswa@smam1ta.sch.id
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    $('.toggle-password').on('click', function (e) {
        e.preventDefault();
        const f = $('#password-field');
        const icon = $('#toggle-password-icon');
        const isPass = f.attr('type') === 'password';
        f.attr('type', isPass ? 'text' : 'password');
        icon.toggleClass('bi-eye bi-eye-slash');
    });
});
</script>
@endsection
