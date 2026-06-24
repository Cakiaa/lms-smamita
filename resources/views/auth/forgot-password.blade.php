@extends('layouts.guest')
@section('title', 'Lupa Password')
@section('content')
    <h4 class="fw-bold mb-1">Lupa password</h4>
    <p class="text-muted small mb-4">Kami akan mengirim tautan reset ke email Anda.</p>
    @if (session('status'))<div class="alert alert-success py-2 small">{{ session('status') }}</div>@endif
    @if ($errors->any())<div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-3"><label class="form-label small fw-semibold">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus></div>
        <button class="btn btn-primary w-100">Kirim tautan reset</button>
    </form>
    <p class="text-center small mt-4 mb-0"><a href="{{ route('login') }}" class="text-decoration-none">Kembali ke login</a></p>
@endsection
