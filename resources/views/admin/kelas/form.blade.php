@extends('layouts.app')
@section('title', isset($kela) ? 'Edit Kelas' : 'Tambah Kelas')
@section('heading', isset($kela) ? 'Edit Kelas: ' . $kela->name : 'Tambah Kelas Baru')
@section('content')

@php $isEdit = isset($kela); @endphp

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.kelas.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Daftar Kelas
    </a>
</div>

@if(session('status'))
<div class="alert alert-success alert-dismissible fade show small py-2">
    {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if($errors->any())
<div class="alert alert-danger small py-2 mb-3">
    <strong>Ada kesalahan:</strong>
    <ul class="mb-0 ps-3">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
    </ul>
</div>
@endif

<div class="row g-3">

    {{-- Form edit kelas --}}
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header"><span class="fw-semibold">Informasi Kelas</span></div>
            <div class="card-body">
                <form method="POST"
                      action="{{ $isEdit ? route('admin.kelas.update', $kela) : route('admin.kelas.store') }}">
                    @csrf
                    @if($isEdit) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kelas <span class="text-danger">*</span></label>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $isEdit ? $kela->name : '') }}"
                               placeholder="Contoh: X-A, XI IPA 1, XII IPS 2">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kode</label>
                            <input type="text" name="code" class="form-control"
                                   value="{{ old('code', $isEdit ? $kela->code : '') }}"
                                   placeholder="X-A">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tahun Ajaran</label>
                            <input type="text" name="academic_year" class="form-control"
                                   value="{{ old('academic_year', $isEdit ? $kela->academic_year : date('Y').'/'.(date('Y')+1)) }}"
                                   placeholder="2025/2026">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold">Jurusan</label>
                            <input type="text" name="jurusan"
                                   class="form-control @error('jurusan') is-invalid @enderror"
                                   list="jurusan-list"
                                   value="{{ old('jurusan', $isEdit ? $kela->jurusan : '') }}"
                                   placeholder="Reguler, Peminatan A, Tahfidz…">
                            <datalist id="jurusan-list">
                                @foreach(\App\Models\Classroom::$jurusanOptions as $opt)
                                <option value="{{ $opt }}">
                                @endforeach
                            </datalist>
                            @error('jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Tipe Kelas</label>
                            <select name="tipe_kelas" class="form-select @error('tipe_kelas') is-invalid @enderror">
                                @foreach(\App\Models\Classroom::$tipeOptions as $val => $label)
                                <option value="{{ $val }}"
                                    {{ old('tipe_kelas', $isEdit ? $kela->tipe_kelas : 'aktif') === $val ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                                @endforeach
                            </select>
                            @error('tipe_kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Wali Kelas</label>
                        <select name="homeroom_teacher_id" class="form-select">
                            <option value="">— Belum ditentukan —</option>
                            @foreach($teachers as $t)
                            <option value="{{ $t->id }}"
                                {{ old('homeroom_teacher_id', $isEdit ? $kela->homeroom_teacher_id : '') == $t->id ? 'selected' : '' }}>
                                {{ $t->name }}
                                @if($t->nis_nip) (NIP: {{ $t->nis_nip }}) @endif
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn fw-semibold" style="background:#1B3D8C;color:#fff;">
                            <i class="bi bi-floppy me-1"></i>
                            {{ $isEdit ? 'Simpan Perubahan' : 'Buat Kelas' }}
                        </button>
                        <a href="{{ route('admin.kelas.index') }}" class="btn btn-light">Batal</a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- Manajemen siswa (hanya saat edit) --}}
    @if($isEdit)
    <div class="col-lg-7">

        {{-- Tambah siswa ke kelas --}}
        @if(isset($allSiswa) && $allSiswa->isNotEmpty())
        <div class="card mb-3">
            <div class="card-header py-2">
                <span class="fw-semibold small">Tambah Siswa ke Kelas</span>
            </div>
            <div class="card-body py-2">
                <form method="POST" action="{{ route('admin.kelas.siswa.add', $kela) }}" class="d-flex gap-2">
                    @csrf
                    <select name="student_id" class="form-select form-select-sm flex-fill">
                        <option value="">— Pilih siswa —</option>
                        @foreach($allSiswa as $s)
                        <option value="{{ $s->id }}">
                            {{ $s->name }}{{ $s->nis_nip ? ' — NIS: '.$s->nis_nip : '' }}
                        </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm fw-semibold flex-shrink-0"
                            style="background:#1B3D8C;color:#fff;">
                        <i class="bi bi-plus-lg me-1"></i>Tambah
                    </button>
                </form>
            </div>
        </div>
        @endif

        {{-- Daftar siswa di kelas --}}
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between py-2">
                <span class="fw-semibold small">
                    Siswa di Kelas Ini
                    <span class="badge bg-secondary ms-1">{{ $kela->students->count() }}</span>
                </span>
                <a href="{{ route('admin.siswa.index', ['kelas' => $kela->id]) }}"
                   class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-up-right-square me-1"></i>Lihat Semua
                </a>
            </div>

            @if($kela->students->isEmpty())
            <div class="card-body text-center text-muted py-4 small">
                <i class="bi bi-person-slash fs-3 d-block mb-1" style="opacity:.2;"></i>
                Belum ada siswa di kelas ini.
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-vcenter table-sm mb-0 small">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Siswa</th>
                            <th>NIS</th>
                            <th class="text-center">L/P</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($kela->students->sortBy('name') as $i => $s)
                    <tr>
                        <td class="text-muted">{{ $i + 1 }}</td>
                        <td>
                            <div class="fw-semibold">{{ $s->name }}</div>
                            <div class="text-muted" style="font-size:.7rem;">{{ $s->email }}</div>
                        </td>
                        <td class="text-muted">{{ $s->nis_nip ?? '—' }}</td>
                        <td class="text-center">
                            <span class="badge {{ $s->gender === 'L' ? 'bg-blue-lt text-primary' : ($s->gender === 'P' ? 'bg-pink-lt text-danger' : 'bg-light text-muted') }}"
                                  style="font-size:.6rem;">
                                {{ $s->gender ?? '—' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <form method="POST"
                                  action="{{ route('admin.kelas.siswa.remove', [$kela, $s]) }}"
                                  onsubmit="return confirm('Keluarkan {{ addslashes($s->name) }} dari kelas ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm text-danger p-0" title="Keluarkan dari kelas">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
    @endif

</div>

@endsection
