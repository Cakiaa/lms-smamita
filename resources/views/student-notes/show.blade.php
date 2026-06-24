@extends('layouts.app')
@section('title','Detail Catatan Perkembangan')
@section('heading','Detail Catatan Perkembangan')
@section('content')

<div class="row justify-content-center">
<div class="col-lg-8">

{{-- Header card --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-4">

        {{-- Kategori badge --}}
        <div class="mb-3">
            <span class="badge fs-6 px-3 py-2"
                  style="background:{{ \App\Models\StudentNote::$categoryColors[$studentNote->category] ?? '#6b7280' }};">
                <i class="bi bi-tag me-1"></i>{{ $studentNote->categoryLabel() }}
            </span>
            @if($studentNote->is_private)
            <span class="badge bg-secondary ms-2">
                <i class="bi bi-lock me-1"></i>Privat
            </span>
            @endif
        </div>

        <h4 class="fw-bold mb-1">{{ $studentNote->title }}</h4>
        <p class="text-muted small mb-0">
            Kejadian: <strong>{{ $studentNote->happened_at->translatedFormat('d F Y') }}</strong>
            &nbsp;·&nbsp;
            Dicatat oleh: <strong>{{ $studentNote->author->name }}</strong>
            &nbsp;·&nbsp;
            Ditulis: {{ $studentNote->created_at->diffForHumans() }}
        </p>

        <hr class="my-3">

        {{-- Data siswa --}}
        <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded" style="background:#f0f4ff;">
            <span class="avatar avatar-md" style="background:#1B3D8C;font-size:1.1rem;">
                {{ $studentNote->student->initials }}
            </span>
            <div>
                <div class="fw-semibold">{{ $studentNote->student->name }}</div>
                <div class="text-muted small">
                    NIS: {{ $studentNote->student->nis_nip ?? '-' }}
                    &nbsp;·&nbsp;
                    {{ $studentNote->student->roles->first()?->display_name ?? 'Siswa' }}
                </div>
            </div>
        </div>

        {{-- Isi catatan --}}
        <div class="p-3 rounded border" style="background:#fafafa; white-space:pre-wrap; font-size:.9rem; line-height:1.7;">{{ $studentNote->content }}</div>

        <div class="d-flex gap-2 mt-4">
            @if(auth()->user()->isTeacher() || auth()->user()->hasRole([\App\Models\User::SUPER_ADMIN, \App\Models\User::ADMIN]))
            <a href="{{ route('student-notes.edit', $studentNote) }}"
               class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
                <i class="bi bi-pencil me-1"></i>Edit
            </a>
            @endif
            <a href="{{ route('student-notes.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>
</div>

</div>
</div>

@endsection
