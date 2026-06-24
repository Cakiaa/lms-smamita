@extends('layouts.app')
@section('title', isset($jadwal) ? 'Edit Jadwal' : 'Tambah Jadwal')
@section('heading', isset($jadwal) ? 'Edit Jadwal' : 'Tambah Jadwal')
@section('content')

<div class="card border-0 shadow-sm" style="max-width:560px;">
    <div class="card-body p-4">
        <form method="POST"
              action="{{ isset($jadwal) ? route('jadwal.update', $jadwal) : route('jadwal.store') }}">
            @csrf
            @if(isset($jadwal)) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label fw-semibold">Kelas <span class="text-danger">*</span></label>
                <select name="classroom_id" class="form-select @error('classroom_id') is-invalid @enderror" required>
                    <option value="">Pilih Kelas</option>
                    @foreach($classrooms as $c)
                    <option value="{{ $c->id }}" {{ old('classroom_id', $jadwal->classroom_id ?? '') == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                    @endforeach
                </select>
                @error('classroom_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Mata Pelajaran</label>
                <select name="course_id" class="form-select @error('course_id') is-invalid @enderror">
                    <option value="">— Pilih Mapel (opsional) —</option>
                    @foreach($courses as $c)
                    <option value="{{ $c->id }}" {{ old('course_id', $jadwal->course_id ?? '') == $c->id ? 'selected' : '' }}>
                        {{ $c->title }}
                    </option>
                    @endforeach
                </select>
                @error('course_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Guru Pengajar</label>
                <select name="teacher_id" class="form-select @error('teacher_id') is-invalid @enderror">
                    <option value="">— Pilih Guru (opsional) —</option>
                    @foreach($teachers as $t)
                    <option value="{{ $t->id }}" {{ old('teacher_id', $jadwal->teacher_id ?? '') == $t->id ? 'selected' : '' }}>
                        {{ $t->name }}
                    </option>
                    @endforeach
                </select>
                @error('teacher_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Hari <span class="text-danger">*</span></label>
                <select name="day" class="form-select @error('day') is-invalid @enderror" required>
                    <option value="">Pilih Hari</option>
                    @foreach($days as $key => $label)
                    <option value="{{ $key }}" {{ old('day', $jadwal->day ?? '') === $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                    @endforeach
                </select>
                @error('day')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label class="form-label fw-semibold">Mulai <span class="text-danger">*</span></label>
                    <input type="time" name="start_time"
                           value="{{ old('start_time', isset($jadwal) ? substr($jadwal->start_time, 0, 5) : '07:00') }}"
                           class="form-control @error('start_time') is-invalid @enderror" required>
                    @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-6">
                    <label class="form-label fw-semibold">Selesai <span class="text-danger">*</span></label>
                    <input type="time" name="end_time"
                           value="{{ old('end_time', isset($jadwal) ? substr($jadwal->end_time, 0, 5) : '08:30') }}"
                           class="form-control @error('end_time') is-invalid @enderror" required>
                    @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Ruang</label>
                <input type="text" name="room" maxlength="50"
                       value="{{ old('room', $jadwal->room ?? '') }}"
                       class="form-control @error('room') is-invalid @enderror"
                       placeholder="mis. Lab Komputer, Ruang 12A">
                @error('room')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn" style="background:#1B3D8C;color:#fff;">
                    <i class="bi bi-save me-1"></i>{{ isset($jadwal) ? 'Perbarui' : 'Simpan' }} Jadwal
                </button>
                <a href="{{ route('jadwal.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

@endsection
