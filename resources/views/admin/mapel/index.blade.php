@extends('layouts.app')
@section('title', 'Mata Pelajaran')
@section('heading', 'Mata Pelajaran')
@section('content')

@if(session('status'))
<div class="alert alert-success alert-dismissible fade show small py-2">
    {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Header --}}
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
    <div>
        <h5 class="fw-bold mb-0">Mata Pelajaran</h5>
        <div class="small text-muted">Kelola mata pelajaran dan guru pengajar.</div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.mapel.guru') }}" class="btn btn-outline-secondary">
            <i class="bi bi-person-badge me-1"></i>Guru Pengajar
        </a>
        <a href="{{ route('admin.mapel.create') }}" class="btn fw-semibold" style="background:#1B3D8C;color:#fff;">
            <i class="bi bi-plus-lg me-1"></i>Tambah Mata Pelajaran
        </a>
    </div>
</div>

{{-- Filter --}}
<form method="GET" action="{{ route('admin.mapel.index') }}" class="card mb-4">
    <div class="card-body py-2">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Cari nama mata pelajaran…"
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="guru" class="form-select form-select-sm">
                    <option value="">Semua Guru</option>
                    @foreach($teachers as $t)
                    <option value="{{ $t->id }}" {{ request('guru') == $t->id ? 'selected' : '' }}>
                        {{ $t->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Aktif</option>
                    <option value="draft"     {{ request('status') === 'draft'     ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-fill">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                <a href="{{ route('admin.mapel.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </div>
    </div>
</form>

@if($mapel->isEmpty())
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-journal-bookmark fs-1 d-block mb-2" style="opacity:.2;color:#1B3D8C;"></i>
        Belum ada mata pelajaran.
        <div class="mt-3">
            <a href="{{ route('admin.mapel.create') }}" class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
                <i class="bi bi-plus-lg me-1"></i>Tambah Sekarang
            </a>
        </div>
    </div>
</div>
@else
<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter table-hover mb-0">
            <thead>
                <tr>
                    <th style="width:3rem;" class="text-center">#</th>
                    <th>Mata Pelajaran</th>
                    <th>Guru Pengajar</th>
                    <th class="text-center">Siswa</th>
                    <th class="text-center">Ujian</th>
                    <th class="text-center">Tugas</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($mapel as $i => $m)
            <tr>
                <td class="text-center text-muted small">{{ $mapel->firstItem() + $i }}</td>
                <td>
                    <div class="fw-semibold">{{ $m->title }}</div>
                    @if($m->meta_title)
                    <span class="badge bg-light border text-dark" style="font-size:.65rem;">{{ $m->meta_title }}</span>
                    @endif
                    @if($m->short_description)
                    <div class="text-muted small text-truncate" style="max-width:240px;">{{ $m->short_description }}</div>
                    @endif
                </td>
                <td>
                    @if($m->instructor)
                    <div class="d-flex align-items-center gap-2">
                        <span class="avatar avatar-xs" style="background:#1B3D8C;font-size:.6rem;">
                            {{ $m->instructor->initials }}
                        </span>
                        <span class="small fw-semibold">{{ $m->instructor->name }}</span>
                    </div>
                    @else
                    <span class="small text-muted fst-italic">— Belum ditentukan —</span>
                    @endif
                </td>
                <td class="text-center">
                    <span class="badge bg-light border text-dark small">{{ $m->enrollments_count }}</span>
                </td>
                <td class="text-center">
                    <span class="badge bg-light border text-dark small">{{ $m->quizzes_count }}</span>
                </td>
                <td class="text-center">
                    <span class="badge bg-light border text-dark small">{{ $m->assignments_count }}</span>
                </td>
                <td class="text-center">
                    @if($m->status === 'published')
                        <span class="badge bg-success-lt text-success rounded-pill">Aktif</span>
                    @else
                        <span class="badge bg-secondary-lt text-secondary rounded-pill">Nonaktif</span>
                    @endif
                </td>
                <td class="text-end">
                    <div class="d-flex gap-1 justify-content-end">
                        <a href="{{ route('admin.mapel.edit', $m) }}"
                           class="btn btn-sm btn-outline-secondary" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.mapel.destroy', $m) }}"
                              onsubmit="return confirm('Hapus mata pelajaran \"{{ addslashes($m->title) }}\"?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

@if($mapel->hasPages())
<div class="mt-3">{{ $mapel->links() }}</div>
@endif
@endif

@endsection
