@extends('layouts.app')
@section('title','Supervisi Guru')
@section('heading','Supervisi Guru')
@section('content')

@if(session('status'))
    <div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
        {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Statistik ringkas (admin) --}}
@if($isAdmin)
@php
    $totalDraft     = $supervisions->getCollection()->where('status','draft')->count();
    $totalSubmitted = $supervisions->getCollection()->where('status','submitted')->count();
@endphp
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm text-center py-3">
            <div class="fs-2 fw-bold" style="color:#1B3D8C;">{{ $supervisions->total() }}</div>
            <div class="small text-muted">Total Supervisi</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm text-center py-3">
            <div class="fs-2 fw-bold text-success">{{ $supervisions->getCollection()->where('status','submitted')->count() }}</div>
            <div class="small text-muted">Selesai</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm text-center py-3">
            <div class="fs-2 fw-bold text-warning">{{ $supervisions->getCollection()->where('status','draft')->count() }}</div>
            <div class="small text-muted">Draft</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm text-center py-3">
            <div class="fs-2 fw-bold" style="color:#F97316;">
                {{ $supervisions->getCollection()->whereNotNull('overall_score')->avg('overall_score') ? number_format($supervisions->getCollection()->whereNotNull('overall_score')->avg('overall_score'),1) : '-' }}
            </div>
            <div class="small text-muted">Rata-rata Nilai</div>
        </div>
    </div>
</div>
@endif

{{-- Filter + Tombol --}}
<div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2 align-items-center">
        @if($isAdmin)
        <input type="text" name="search" value="{{ request('search') }}"
               class="form-control form-control-sm" placeholder="Cari nama guru..." style="width:170px;">
        @endif
        <select name="academic_year" class="form-select form-select-sm" style="width:130px;">
            <option value="">Semua Tahun</option>
            @foreach($years as $y)
                <option value="{{ $y }}" {{ request('academic_year') === $y ? 'selected' : '' }}>{{ $y }}</option>
            @endforeach
        </select>
        <select name="semester" class="form-select form-select-sm" style="width:130px;">
            <option value="">Semua Semester</option>
            <option value="1" {{ request('semester') == '1' ? 'selected' : '' }}>Semester 1</option>
            <option value="2" {{ request('semester') == '2' ? 'selected' : '' }}>Semester 2</option>
        </select>
        <button type="submit" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-search me-1"></i>Filter
        </button>
        @if(request()->hasAny(['search','academic_year','semester']))
            <a href="{{ route('supervisions.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        @endif
    </form>

    @if($isAdmin)
    <a href="{{ route('supervisions.create') }}" class="btn btn-sm"
       style="background:#1B3D8C;color:#fff;">
        <i class="bi bi-plus-lg me-1"></i>Tambah Supervisi
    </a>
    @endif
</div>

<div class="card border-0 shadow-sm">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0 small">
    <thead style="background:#f0f4ff;">
        <tr>
            @if($isAdmin)<th>Guru</th>@endif
            <th>Tahun Ajaran</th>
            <th class="text-center">Semester</th>
            <th>Tanggal</th>
            <th class="text-center">Nilai</th>
            <th class="text-center">Predikat</th>
            <th class="text-center">Status</th>
            <th class="text-center">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($supervisions as $sv)
        <tr>
            @if($isAdmin)
            <td>
                <div class="fw-semibold">{{ $sv->supervised->name }}</div>
                <div class="text-muted" style="font-size:.7rem;">{{ $sv->supervised->nis_nip ?? '-' }}</div>
            </td>
            @endif
            <td class="fw-semibold">{{ $sv->academic_year }}</td>
            <td class="text-center">
                <span class="badge {{ $sv->semester == 1 ? 'text-bg-primary' : 'text-bg-warning' }}">
                    Smt {{ $sv->semester }}
                </span>
            </td>
            <td class="text-nowrap">{{ $sv->supervisi_date->format('d/m/Y') }}</td>
            <td class="text-center fw-bold">
                {{ $sv->overall_score !== null ? number_format($sv->overall_score, 1) : '-' }}
            </td>
            <td class="text-center">
                @if($sv->overall_score !== null)
                <span class="badge"
                      style="background:{{ \App\Models\Supervision::predikatColor($sv->overall_score) }};">
                    {{ \App\Models\Supervision::predikat($sv->overall_score) }}
                </span>
                @else
                <span class="text-muted">-</span>
                @endif
            </td>
            <td class="text-center">
                <span class="badge {{ $sv->status === 'submitted' ? 'text-bg-success' : 'text-bg-secondary' }}">
                    {{ $sv->status === 'submitted' ? 'Selesai' : 'Draft' }}
                </span>
            </td>
            <td class="text-center text-nowrap">
                <a href="{{ route('supervisions.show', $sv) }}"
                   class="btn btn-xs btn-outline-secondary me-1"
                   style="font-size:.7rem;padding:.15rem .45rem;" title="Detail">
                    <i class="bi bi-eye"></i>
                </a>
                @if($isAdmin)
                <a href="{{ route('supervisions.edit', $sv) }}"
                   class="btn btn-xs btn-outline-primary me-1"
                   style="font-size:.7rem;padding:.15rem .45rem;" title="Edit">
                    <i class="bi bi-pencil"></i>
                </a>
                <form method="POST" action="{{ route('supervisions.destroy', $sv) }}"
                      class="d-inline" onsubmit="return confirm('Hapus data supervisi ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-xs btn-outline-danger"
                            style="font-size:.7rem;padding:.15rem .45rem;" title="Hapus">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="{{ $isAdmin ? 8 : 7 }}" class="text-center text-muted py-5">
                <i class="bi bi-clipboard2-check fs-2 d-block mb-2" style="opacity:.3;"></i>
                Belum ada data supervisi.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
@if($supervisions->hasPages())
<div class="card-footer">{{ $supervisions->links() }}</div>
@endif
</div>

@endsection
