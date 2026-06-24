@extends('layouts.guest')
@section('title', 'Reset Password')
@section('content')
    <h4 class="fw-bold mb-4">Reset password</h4>
    @if ($errors->any())<div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <div class="mb-3"><label class="form-label small fw-semibold">Email</label>
            <input type="email" name="email" value="{{ old('email', $request->email) }}" class="form-control" required></div>
        <div class="mb-3"><label class="form-label small fw-semibold">Password baru</label>
            <input type="password" name="password" class="form-control" required></div>
        <div class="mb-3"><label class="form-label small fw-semibold">Konfirmasi password</label>
            <input type="password" name="password_confirmation" class="form-control" required></div>
        <button class="btn btn-primary w-100">Reset password</button>
    </form>
@endsection
