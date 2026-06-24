@extends('layouts.app')
@section('title', isset($siswa) ? 'Edit Siswa' : 'Tambah Siswa')
@section('heading', isset($siswa) ? 'Edit Data Siswa' : 'Tambah Siswa Baru')
@section('content')

@php $isEdit = isset($siswa); @endphp

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.siswa.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Daftar Siswa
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
      action="{{ $isEdit ? route('admin.siswa.update', $siswa) : route('admin.siswa.store') }}">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header"><span class="fw-semibold">Data Pribadi</span></div>
                <div class="card-body">

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $isEdit ? $siswa->name : '') }}"
                                   placeholder="Nama lengkap siswa">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">NIS</label>
                            <input type="text" name="nis_nip" class="form-control @error('nis_nip') is-invalid @enderror"
                                   value="{{ old('nis_nip', $isEdit ? $siswa->nis_nip : '') }}"
                                   placeholder="Nomor Induk Siswa">
                            @error('nis_nip')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $isEdit ? $siswa->email : '') }}"
                                   placeholder="email@smamita.sch.id">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jenis Kelamin</label>
                            <select name="gender" class="form-select">
                                <option value="">— Pilih —</option>
                                <option value="L" {{ old('gender', $isEdit ? $siswa->gender : '') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('gender', $isEdit ? $siswa->gender : '') === 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold">No. HP</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ old('phone', $isEdit ? $siswa->phone : '') }}"
                               placeholder="08xxxxxxxxxx">
                    </div>

                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header"><span class="fw-semibold">Akun Login</span></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Password {{ $isEdit ? '' : '*' }}
                                @if($isEdit)<span class="text-muted small fw-normal">(kosongkan jika tidak diubah)</span>@endif
                            </label>
                            <input type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="{{ $isEdit ? 'Biarkan kosong' : 'Min. 6 karakter' }}"
                                   autocomplete="new-password">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @if(!$isEdit)
                            <div class="form-text">Tip: gunakan NIS sebagai password awal.</div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation"
                                   class="form-control"
                                   placeholder="Ulangi password"
                                   autocomplete="new-password">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><span class="fw-semibold">Penugasan Kelas</span></div>
                <div class="card-body">
                    <label class="form-label fw-semibold">Kelas</label>
                    <select name="classroom_id" class="form-select">
                        <option value="">— Tidak ditugaskan ke kelas —</option>
                        @foreach($kelasList as $k)
                        <option value="{{ $k->id }}"
                            {{ old('classroom_id', $isEdit ? $siswa->classrooms->first()?->id : '') == $k->id ? 'selected' : '' }}>
                            {{ $k->name }}
                        </option>
                        @endforeach
                    </select>
                    @if($kelasList->isEmpty())
                    <div class="form-text text-warning">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Belum ada kelas. <a href="{{ route('admin.kelas.create') }}">Buat kelas</a> terlebih dahulu.
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3" style="border-top:3px solid #1B3D8C;">
                <div class="card-body small text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    Siswa akan otomatis mendapat role <strong>Siswa</strong> dan dapat login menggunakan email dan password yang ditentukan.
                    @if($isEdit)
                    <hr class="my-2">
                    <div>Terdaftar: {{ $siswa->created_at?->translatedFormat('d M Y') }}</div>
                    @endif
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn fw-semibold" style="background:#1B3D8C;color:#fff;">
                    <i class="bi bi-floppy me-1"></i>
                    {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Siswa' }}
                </button>
                @if(!$isEdit)
                <button type="submit" name="_continue" value="1"
                        class="btn btn-outline-secondary">
                    <i class="bi bi-plus-lg me-1"></i>Simpan & Tambah Lagi
                </button>
                @endif
                <a href="{{ route('admin.siswa.index') }}" class="btn btn-light">Batal</a>
            </div>
        </div>
    </div>
</form>

@endsection
