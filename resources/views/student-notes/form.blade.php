@extends('layouts.app')
@section('title', isset($note) ? 'Edit Catatan' : 'Tambah Catatan Perkembangan')
@section('heading', isset($note) ? 'Edit Catatan Perkembangan' : 'Tambah Catatan Perkembangan')
@section('content')

<div class="row justify-content-center">
<div class="col-lg-8">

<div class="card border-0 shadow-sm">
<div class="card-body p-4">

    <form method="POST"
          action="{{ isset($note) ? route('student-notes.update', $note) : route('student-notes.store') }}">
        @csrf
        @if(isset($note)) @method('PUT') @endif

        {{-- Pilih Siswa --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Siswa <span class="text-danger">*</span></label>
            <select name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                <option value="">— Pilih Siswa —</option>
                @foreach($students as $s)
                    <option value="{{ $s->id }}"
                        {{ old('student_id', isset($note) ? $note->student_id : ($selectedStudent?->id ?? '')) == $s->id ? 'selected' : '' }}>
                        {{ $s->name }} {{ $s->nis_nip ? '('.$s->nis_nip.')' : '' }}
                    </option>
                @endforeach
            </select>
            @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Kategori --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
            <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                @foreach($categories as $key => $label)
                    <option value="{{ $key }}"
                        {{ old('category', $note->category ?? 'konseling') === $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Tanggal Kejadian --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Tanggal Kejadian <span class="text-danger">*</span></label>
            <input type="date" name="happened_at"
                   value="{{ old('happened_at', isset($note) ? $note->happened_at->format('Y-m-d') : today()->format('Y-m-d')) }}"
                   class="form-control @error('happened_at') is-invalid @enderror" required>
            @error('happened_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Judul --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Judul Catatan <span class="text-danger">*</span></label>
            <input type="text" name="title" maxlength="200"
                   value="{{ old('title', $note->title ?? '') }}"
                   class="form-control @error('title') is-invalid @enderror"
                   placeholder="Ringkasan singkat catatan..." required>
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Isi Catatan --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Isi Catatan <span class="text-danger">*</span></label>
            <textarea name="content" rows="7"
                      class="form-control @error('content') is-invalid @enderror"
                      placeholder="Tuliskan catatan perkembangan siswa secara lengkap..." required>{{ old('content', $note->content ?? '') }}</textarea>
            @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Status Privat --}}
        <div class="mb-4">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_private" value="1" id="isPrivate"
                       {{ old('is_private', $note->is_private ?? false) ? 'checked' : '' }}>
                <label class="form-check-label" for="isPrivate">
                    <i class="bi bi-lock me-1"></i>
                    <strong>Catatan Privat</strong>
                    <span class="text-muted small">— hanya terlihat oleh guru BK dan admin, tidak oleh siswa</span>
                </label>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn" style="background:#1B3D8C;color:#fff;">
                <i class="bi bi-save me-1"></i>
                {{ isset($note) ? 'Perbarui Catatan' : 'Simpan Catatan' }}
            </button>
            <a href="{{ route('student-notes.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>

    </form>
</div>
</div>

</div>
</div>

@endsection
