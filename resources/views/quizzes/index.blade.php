@extends('layouts.app')
@section('title', 'Ujian Harian & UTS')
@section('heading', 'Ujian Harian & UTS')
@section('content')

@php
    $typeLabels = \App\Models\Quiz::$types;
    $typeColors = ['ujian_harian' => '#1B3D8C', 'uts' => '#F97316'];
    $typeIcons  = ['ujian_harian' => 'bi-file-earmark-check', 'uts' => 'bi-journal-check'];
@endphp

{{-- Tab switcher --}}
<style>
.ujian-tab { display:block; text-decoration:none !important; }
.ujian-tab-card {
    border-radius:.75rem;
    padding:1rem 1.25rem;
    display:flex;
    align-items:center;
    gap:1rem;
    border:3px solid;
    transition:box-shadow .2s;
}
.ujian-tab-icon {
    width:48px;height:48px;border-radius:50%;
    display:flex;align-items:center;justify-content:center;flex-shrink:0;
}
.ujian-tab-label { font-size:1.05rem !important; font-weight:700 !important; display:block; }
.ujian-tab-sub   { font-size:.73rem !important; display:block; margin-top:1px; }
</style>

<div class="row g-3 mb-4">
    @foreach($typeLabels as $key => $label)
    @php $color = $typeColors[$key]; $isActive = $type === $key; @endphp
    <div class="col-6">
        <a class="ujian-tab" href="{{ route('quizzes.index', ['type' => $key]) }}">
            <div class="ujian-tab-card {{ $isActive ? 'shadow' : '' }}"
                 style="border-color:{{ $color }};
                        background:{{ $isActive ? $color : '#ffffff' }};">
                <div class="ujian-tab-icon"
                     style="background:{{ $isActive ? 'rgba(255,255,255,.2)' : $color.'1a' }};">
                    <i class="bi {{ $typeIcons[$key] }}"
                       style="font-size:1.45rem !important; color:{{ $isActive ? '#ffffff' : $color }} !important;"></i>
                </div>
                <div style="flex:1;min-width:0;">
                    <span class="ujian-tab-label"
                          style="color:{{ $isActive ? '#ffffff' : $color }} !important;">{{ $label }}</span>
                    <span class="ujian-tab-sub"
                          style="color:{{ $isActive ? 'rgba(255,255,255,.75)' : '#6c757d' }} !important;">
                        {{ $isActive ? 'Sedang ditampilkan' : 'Klik untuk tampilkan' }}
                    </span>
                </div>
                @if($isActive)
                <i class="bi bi-check-circle-fill"
                   style="font-size:1.1rem !important; color:rgba(255,255,255,.85) !important; flex-shrink:0;"></i>
                @else
                <i class="bi bi-chevron-right"
                   style="font-size:.9rem !important; color:{{ $color }} !important; opacity:.5; flex-shrink:0;"></i>
                @endif
            </div>
        </a>
    </div>
    @endforeach
</div>

{{-- Status info bar --}}
<div class="d-flex align-items-center justify-content-between mb-3">
    <div class="small text-muted">
        <i class="bi bi-info-circle me-1"></i>
        Menampilkan <strong>{{ $typeLabels[$type] }}</strong>
        — {{ $quizzes->total() }} ujian tersedia
    </div>
    @if(auth()->user()->isTeacher() || auth()->user()->hasRole([\App\Models\User::SUPER_ADMIN, \App\Models\User::ADMIN]))
    <a href="{{ route('quizzes.manage') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-gear me-1"></i>Kelola Ujian
    </a>
    @endif
</div>

<div class="row g-3">
@forelse ($quizzes as $q)
    @php
        $now    = now();
        $open   = (!$q->start_at || $now->gte($q->start_at)) && (!$q->end_at || $now->lte($q->end_at));
        $color  = $typeColors[$q->type] ?? '#1B3D8C';
    @endphp
    <div class="col-md-6 col-xl-4">
        <div class="card h-100" style="border-top:3px solid {{ $color }}">
            <div class="card-body d-flex flex-column">

                {{-- Badge row --}}
                <div class="d-flex gap-1 flex-wrap mb-2">
                    <span class="badge rounded-pill" style="background:{{ $color }}1a;color:{{ $color }};font-size:.68rem;">
                        <i class="bi {{ $typeIcons[$q->type] }} me-1"></i>{{ $q->typeLabel() }}
                    </span>
                    @if($q->is_published && $open)
                        <span class="badge bg-success-lt text-success rounded-pill" style="font-size:.68rem;">Aktif</span>
                    @elseif($q->is_published && $q->end_at && $now->gt($q->end_at))
                        <span class="badge bg-secondary-lt text-secondary rounded-pill" style="font-size:.68rem;">Selesai</span>
                    @elseif(!$q->is_published)
                        <span class="badge bg-secondary-lt text-secondary rounded-pill" style="font-size:.68rem;">Draft</span>
                    @endif
                </div>

                <h6 class="fw-bold mb-1">{{ $q->title }}</h6>

                @if($q->course)
                <div class="text-muted small mb-2">
                    <i class="bi bi-journal-bookmark me-1"></i>{{ $q->course->title }}
                </div>
                @endif

                <div class="d-flex gap-3 small text-muted mb-3">
                    <span><i class="bi bi-question-circle me-1"></i>{{ $q->questions_count }} soal</span>
                    <span><i class="bi bi-clock me-1"></i>{{ $q->duration_minutes }} mnt</span>
                    <span><i class="bi bi-check2-circle me-1"></i>KKM {{ (int)$q->passing_score }}</span>
                </div>

                @if($q->start_at || $q->end_at)
                <div class="small text-muted mb-3">
                    @if($q->start_at)
                        <div><i class="bi bi-unlock me-1 text-success"></i>
                            Mulai: {{ $q->start_at->translatedFormat('d M Y, H:i') }}
                        </div>
                    @endif
                    @if($q->end_at)
                        <div><i class="bi bi-lock me-1 {{ $now->gt($q->end_at) ? 'text-danger' : 'text-secondary' }}"></i>
                            Berakhir: <span class="{{ $now->gt($q->end_at) ? 'text-danger' : '' }}">
                                {{ $q->end_at->translatedFormat('d M Y, H:i') }}
                            </span>
                        </div>
                    @endif
                </div>
                @endif

                <div class="mt-auto">
                    @if($q->is_published && $open)
                        <a href="{{ route('quizzes.show', $q) }}" class="btn btn-sm w-100"
                           style="background:{{ $color }};color:#fff;">
                            <i class="bi bi-play-fill me-1"></i>Buka Ujian
                        </a>
                    @elseif($q->is_published && $q->start_at && $now->lt($q->start_at))
                        <button class="btn btn-sm btn-outline-secondary w-100" disabled>
                            <i class="bi bi-lock me-1"></i>Belum Dibuka
                        </button>
                    @else
                        <a href="{{ route('quizzes.show', $q) }}" class="btn btn-sm btn-outline-secondary w-100">
                            <i class="bi bi-eye me-1"></i>Lihat Detail
                        </a>
                    @endif
                </div>

            </div>
        </div>
    </div>
@empty
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center text-muted py-5">
                <i class="bi bi-{{ $typeIcons[$type] }} fs-1 d-block mb-2" style="opacity:.25;color:{{ $typeColors[$type] }}"></i>
                Belum ada <strong>{{ $typeLabels[$type] }}</strong>.
            </div>
        </div>
    </div>
@endforelse
</div>

@if($quizzes->hasPages())
<div class="mt-4">{{ $quizzes->links() }}</div>
@endif

@endsection
