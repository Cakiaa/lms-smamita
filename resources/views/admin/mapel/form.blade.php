@extends('layouts.app')
@section('title', isset($mapel) ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran')
@section('heading', isset($mapel) ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran')
@section('content')

@php $isEdit = isset($mapel); @endphp

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.mapel.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Daftar Mata Pelajaran
    </a>
</div>

@if($errors->any())
<div class="alert alert-danger small py-2 mb-3">
    <strong>Ada kesalahan:</strong>
    <ul class="mb-0 ps-3">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
    </ul>
</div>
@endif

<form method="POST"
      action="{{ $isEdit ? route('admin.mapel.update', $mapel) : route('admin.mapel.store') }}">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header"><span class="fw-semibold">Informasi Mata Pelajaran</span></div>
                <div class="card-body">

                    <div class="row g-3 mb-3">
                        {{-- Nama --}}
                        <div class="col-md-8">
                            <label class="form-label fw-semibold" for="title">
                                Nama Mata Pelajaran <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="title" id="title"
                                   class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title', $isEdit ? $mapel->title : '') }}"
                                   placeholder="Contoh: Matematika, Bahasa Indonesia, Fisika…">
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Kode --}}
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" for="meta_title">
                                Kode <span class="text-muted small fw-normal">(opsional)</span>
                            </label>
                            <input type="text" name="meta_title" id="meta_title"
                                   class="form-control @error('meta_title') is-invalid @enderror"
                                   value="{{ old('meta_title', $isEdit ? $mapel->meta_title : '') }}"
                                   placeholder="MTK / BIN / FIS"
                                   maxlength="20"
                                   style="text-transform:uppercase;"
                                   oninput="this.value=this.value.toUpperCase()">
                            @error('meta_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="short_description">
                            Deskripsi <span class="text-muted small fw-normal">(opsional)</span>
                        </label>
                        <textarea name="short_description" id="short_description" rows="2"
                                  class="form-control"
                                  placeholder="Keterangan singkat tentang mata pelajaran ini…">{{ old('short_description', $isEdit ? $mapel->short_description : '') }}</textarea>
                    </div>

                    {{-- Guru Pengajar --}}
                    <div class="mb-0">
                        <label class="form-label fw-semibold" for="instructor_id">Guru Pengajar</label>
                        <select name="instructor_id" id="instructor_id"
                                class="form-select @error('instructor_id') is-invalid @enderror">
                            <option value="">— Belum ditentukan —</option>
                            @foreach($teachers as $t)
                            <option value="{{ $t->id }}"
                                {{ old('instructor_id', $isEdit ? $mapel->instructor_id : '') == $t->id ? 'selected' : '' }}>
                                {{ $t->name }}
                                @if($t->nis_nip) (NIP: {{ $t->nis_nip }}) @endif
                            </option>
                            @endforeach
                        </select>
                        @error('instructor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @if($teachers->isEmpty())
                        <div class="form-text text-warning">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            Belum ada pengguna dengan role <strong>Guru</strong>.
                            <a href="{{ route('admin.users.create') }}">Tambah guru</a> terlebih dahulu.
                        </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3" style="border-top:3px solid #1B3D8C;">
                <div class="card-body">
                    <label class="form-label fw-semibold">Status</label>
                    <div class="d-flex flex-column gap-2">
                        <label class="d-flex align-items-center gap-2 p-2 border rounded" style="cursor:pointer;">
                            <input type="radio" name="status" value="published"
                                   {{ old('status', $isEdit ? $mapel->status : 'published') === 'published' ? 'checked' : '' }}>
                            <div>
                                <div class="fw-semibold small text-success">Aktif</div>
                                <div class="text-muted" style="font-size:.72rem;">Tampil di pilihan siswa & guru</div>
                            </div>
                        </label>
                        <label class="d-flex align-items-center gap-2 p-2 border rounded" style="cursor:pointer;">
                            <input type="radio" name="status" value="draft"
                                   {{ old('status', $isEdit ? $mapel->status : '') === 'draft' ? 'checked' : '' }}>
                            <div>
                                <div class="fw-semibold small text-secondary">Nonaktif</div>
                                <div class="text-muted" style="font-size:.72rem;">Disembunyikan sementara</div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            @if($isEdit)
            <div class="card mb-3">
                <div class="card-body py-2 small text-muted">
                    <div class="mb-1"><i class="bi bi-people me-1"></i>{{ $mapel->enrollments_count ?? $mapel->enrollments()->count() }} siswa terdaftar</div>
                    <div class="mb-1"><i class="bi bi-file-earmark-check me-1"></i>{{ $mapel->quizzes()->count() }} ujian</div>
                    <div><i class="bi bi-file-earmark-text me-1"></i>{{ $mapel->assignments()->count() }} tugas</div>
                </div>
            </div>
            @endif

            <div class="d-grid gap-2">
                <button type="submit" class="btn fw-semibold" style="background:#1B3D8C;color:#fff;">
                    <i class="bi bi-floppy me-1"></i>
                    {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Mata Pelajaran' }}
                </button>
                <a href="{{ route('admin.mapel.index') }}" class="btn btn-light">Batal</a>
            </div>
        </div>
    </div>
</form>

@endsection
