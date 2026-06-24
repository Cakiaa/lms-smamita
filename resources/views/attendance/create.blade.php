@extends('layouts.app')
@section('title','Buka Sesi Absensi')
@section('heading','Buka Sesi Absensi')
@section('content')

<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card border-0 shadow-sm">
<div class="card-body">

@if($errors->any())
    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('attendance.store') }}">
    @csrf

    <div class="mb-3">
        <label class="form-label small fw-semibold">Judul / Topik Pertemuan <span class="text-danger">*</span></label>
        <input type="text" name="title" value="{{ old('title') }}" class="form-control" placeholder="mis. Pertemuan 5 — Sistem Gerak" required>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label class="form-label small fw-semibold">Kelas <span class="text-danger">*</span></label>
            <select name="classroom_id" class="form-select" required>
                <option value="">-- Pilih Kelas --</option>
                @foreach($classrooms as $c)
                <option value="{{ $c->id }}" {{ old('classroom_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-semibold">Mata Pelajaran</label>
            <select name="course_id" class="form-select">
                <option value="">-- Pilih Mapel (opsional) --</option>
                @foreach($courses as $c)
                <option value="{{ $c->id }}" {{ old('course_id') == $c->id ? 'selected' : '' }}>{{ $c->title }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label small fw-semibold">Tanggal <span class="text-danger">*</span></label>
        <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" class="form-control" required>
    </div>

    <div class="d-flex gap-2">
        <button class="btn" style="background:#1B3D8C;color:#fff;">Buka Sesi &amp; Isi Absensi</button>
        <a href="{{ route('attendance.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>

</div>
</div>
</div>
</div>
@endsection
