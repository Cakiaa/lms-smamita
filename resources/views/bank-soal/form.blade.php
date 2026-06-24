@extends('layouts.app')
@section('title', isset($bank) ? 'Edit Bank Soal' : 'Buat Bank Soal')
@section('heading', isset($bank) ? 'Edit Bank Soal' : 'Buat Bank Soal Baru')
@section('content')

<div class="row justify-content-center">
<div class="col-12 col-lg-7">
<div class="card border-0 shadow-sm">
    <div class="card-header" style="background:#1B3D8C;color:#fff;">
        <h6 class="mb-0 fw-bold">
            <i class="bi bi-collection me-2"></i>
            {{ isset($bank) ? 'Edit Bank Soal' : 'Bank Soal Baru' }}
        </h6>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ isset($bank) ? route('bank-soal.update', $bank) : route('bank-soal.store') }}">
            @csrf
            @if(isset($bank)) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Bank Soal <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $bank->name ?? '') }}"
                       placeholder="mis. Soal Biologi Kelas X Bab Sel..."
                       required maxlength="150">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Mata Pelajaran</label>
                <input type="text" name="subject" class="form-control form-control-sm"
                       value="{{ old('subject', $bank->subject ?? '') }}"
                       placeholder="mis. Biologi, Matematika, Fisika..."
                       maxlength="100">
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Kursus Terkait <span class="text-muted">(opsional)</span></label>
                <select name="course_id" class="form-select form-select-sm">
                    <option value="">— Tidak dikaitkan ke kursus —</option>
                    @foreach($courses as $c)
                    <option value="{{ $c->id }}" {{ old('course_id', $bank->course_id ?? '') == $c->id ? 'selected' : '' }}>
                        {{ $c->title }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-sm px-4" style="background:#1B3D8C;color:#fff;">
                    <i class="bi bi-save me-1"></i>{{ isset($bank) ? 'Simpan Perubahan' : 'Buat Bank Soal' }}
                </button>
                <a href="{{ route('bank-soal.index') }}" class="btn btn-sm btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>

@endsection
