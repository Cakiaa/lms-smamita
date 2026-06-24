@extends('layouts.app')
@section('title','Detail Prestasi')
@section('heading','Detail Prestasi Siswa')
@section('content')

<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card border-0 shadow-sm">
<div class="card-body p-4">

    {{-- Badge kategori + tingkat --}}
    <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge fs-6 px-3 py-2" style="background:{{ $prestasi->categoryColor() }};">
            {{ $prestasi->categoryLabel() }}
        </span>
        <span class="badge fs-6 px-3 py-2 {{ \App\Models\Prestasi::$levelBadge[$prestasi->level] ?? 'text-bg-secondary' }}">
            {{ $prestasi->levelLabel() }}
        </span>
    </div>

    <h4 class="fw-bold mb-1">{{ $prestasi->title }}</h4>

    @if($prestasi->peringkat)
    <div class="fs-5 fw-semibold mb-3" style="color:#F97316;">
        <i class="bi bi-trophy-fill me-1"></i>{{ $prestasi->peringkat }}
    </div>
    @endif

    <hr class="my-3">

    {{-- Siswa --}}
    <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded" style="background:#f0f4ff;">
        <span class="avatar avatar-md" style="background:#1B3D8C;font-size:1rem;width:48px;height:48px;">
            {{ $prestasi->student->initials }}
        </span>
        <div>
            <div class="fw-semibold">{{ $prestasi->student->name }}</div>
            <div class="text-muted small">NIS: {{ $prestasi->student->nis_nip ?? '-' }}</div>
        </div>
    </div>

    <div class="row g-3 small mb-3">
        <div class="col-6">
            <div class="text-muted">Tanggal Kegiatan</div>
            <div class="fw-semibold">{{ $prestasi->event_date->translatedFormat('d F Y') }}</div>
        </div>
        @if($prestasi->organizer)
        <div class="col-6">
            <div class="text-muted">Penyelenggara</div>
            <div class="fw-semibold">{{ $prestasi->organizer }}</div>
        </div>
        @endif
        <div class="col-6">
            <div class="text-muted">Dicatat oleh</div>
            <div class="fw-semibold">{{ $prestasi->recorder->name }}</div>
        </div>
        <div class="col-6">
            <div class="text-muted">Tanggal Input</div>
            <div class="fw-semibold">{{ $prestasi->created_at->format('d/m/Y') }}</div>
        </div>
    </div>

    @if($prestasi->description)
    <div class="p-3 rounded border" style="background:#fafafa;white-space:pre-wrap;font-size:.9rem;line-height:1.7;">{{ $prestasi->description }}</div>
    @endif

    <div class="d-flex gap-2 mt-4">
        @if(auth()->user()->isTeacher() || auth()->user()->hasRole([\App\Models\User::SUPER_ADMIN, \App\Models\User::ADMIN]))
        <a href="{{ route('prestasi.edit', $prestasi) }}"
           class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        @endif
        <a href="{{ route('prestasi.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>
</div>
</div>
</div>
@endsection
