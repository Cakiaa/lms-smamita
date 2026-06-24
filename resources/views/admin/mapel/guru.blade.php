@extends('layouts.app')
@section('title', 'Guru Pengajar')
@section('heading', 'Guru Pengajar')
@section('content')

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
    <div>
        <h5 class="fw-bold mb-0">Guru Pengajar</h5>
        <div class="small text-muted">Daftar guru dan mata pelajaran yang diampu.</div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.mapel.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-journal-bookmark me-1"></i>Mata Pelajaran
        </a>
        <a href="{{ route('admin.users.create') }}" class="btn btn-sm fw-semibold" style="background:#1B3D8C;color:#fff;">
            <i class="bi bi-plus-lg me-1"></i>Tambah Guru
        </a>
    </div>
</div>

{{-- Search --}}
<form method="GET" class="mb-3">
    <div class="input-group" style="max-width:340px;">
        <input type="text" name="search" class="form-control form-control-sm"
               placeholder="Cari nama guru…" value="{{ request('search') }}">
        <button class="btn btn-sm btn-outline-secondary" type="submit">
            <i class="bi bi-search"></i>
        </button>
        @if(request('search'))
        <a href="{{ route('admin.mapel.guru') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-x"></i>
        </a>
        @endif
    </div>
</form>

@if($teachers->isEmpty())
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-person-badge fs-1 d-block mb-2" style="opacity:.2;color:#1B3D8C;"></i>
        Belum ada guru terdaftar.
        <div class="mt-3">
            <a href="{{ route('admin.users.create') }}" class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
                <i class="bi bi-plus-lg me-1"></i>Tambah Guru
            </a>
        </div>
    </div>
</div>
@else
<div class="row g-3">
@foreach($teachers as $guru)
<div class="col-md-6 col-xl-4">
    <div class="card h-100" style="border-top:3px solid #1B3D8C;">
        <div class="card-body">

            {{-- Guru info --}}
            <div class="d-flex align-items-center gap-3 mb-3">
                <span class="avatar" style="background:#1B3D8C;width:42px;height:42px;font-size:.85rem;">
                    {{ $guru->initials }}
                </span>
                <div>
                    <div class="fw-bold">{{ $guru->name }}</div>
                    @if($guru->nis_nip)
                    <div class="text-muted small">NIP: {{ $guru->nis_nip }}</div>
                    @endif
                    @if($guru->email)
                    <div class="text-muted small">{{ $guru->email }}</div>
                    @endif
                </div>
            </div>

            {{-- Mata pelajaran yang diampu --}}
            @if($guru->taughtCourses->isEmpty())
            <div class="small text-muted fst-italic">
                <i class="bi bi-journal-x me-1"></i>Belum mengampu mata pelajaran.
            </div>
            @else
            <div class="mb-2">
                <div class="small text-muted fw-semibold mb-1">
                    <i class="bi bi-journal-bookmark me-1"></i>Mata Pelajaran ({{ $guru->taughtCourses->count() }})
                </div>
                <div class="d-flex flex-column gap-1">
                    @foreach($guru->taughtCourses as $course)
                    <div class="d-flex align-items-center justify-content-between p-2 rounded"
                         style="background:#eff3fb;">
                        <div>
                            <span class="small fw-semibold">{{ $course->title }}</span>
                            @if($course->meta_title)
                            <span class="badge bg-light border text-dark ms-1" style="font-size:.6rem;">
                                {{ $course->meta_title }}
                            </span>
                            @endif
                        </div>
                        <div class="d-flex gap-2 text-muted" style="font-size:.7rem;">
                            <span title="Siswa"><i class="bi bi-people"></i> {{ $course->enrollments_count }}</span>
                            <span title="Ujian"><i class="bi bi-file-earmark-check"></i> {{ $course->quizzes_count }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Aksi --}}
            <div class="d-flex gap-2 mt-3">
                <a href="{{ route('admin.users.edit', $guru) }}"
                   class="btn btn-sm btn-outline-secondary flex-fill">
                    <i class="bi bi-pencil me-1"></i>Edit Guru
                </a>
                <a href="{{ route('admin.mapel.index', ['guru' => $guru->id]) }}"
                   class="btn btn-sm btn-outline-primary flex-fill">
                    <i class="bi bi-journal-bookmark me-1"></i>Mapel
                </a>
            </div>

        </div>
    </div>
</div>
@endforeach
</div>

@if($teachers->hasPages())
<div class="mt-3">{{ $teachers->links() }}</div>
@endif
@endif

@endsection
