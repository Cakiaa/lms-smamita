@extends('layouts.guest')
@section('title', 'Daftar')
@section('content')
    <h4 class="fw-bold mb-1">Buat akun</h4>
    <p class="text-muted small mb-4">Pendaftaran membuat akun dengan role <b>Siswa</b>.</p>

    @if ($errors->any())
        <div class="alert alert-danger py-2 small">
            <ul class="mb-0 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3"><label class="form-label small fw-semibold">Nama lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required autofocus></div>
        <div class="mb-3"><label class="form-label small fw-semibold">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
        <div class="mb-3"><label class="form-label small fw-semibold">No. HP</label>
            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control"></div>
        <div class="mb-3"><label class="form-label small fw-semibold">Password</label>
            <input type="password" name="password" class="form-control" required></div>
        <div class="mb-3"><label class="form-label small fw-semibold">Konfirmasi password</label>
            <input type="password" name="password_confirmation" class="form-control" required></div>
        <button class="btn btn-primary w-100">Daftar</button>
    </form>
    <p class="text-center small text-muted mt-4 mb-0">
        Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Masuk</a>
    </p>
@endsection
