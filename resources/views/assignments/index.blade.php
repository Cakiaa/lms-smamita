@extends('layouts.app')
@section('title','Tugas')
@section('content')

@php
    $user = auth()->user();
    $typeLabels = ['tugas'=>'Tugas','lkpd'=>'LKPD','ujian_harian'=>'Ujian Harian'];
    $typeColors = ['tugas'=>'#1B3D8C','lkpd'=>'#2E7D32','ujian_harian'=>'#B71C1C'];
@endphp

<div class="d-flex align-items-center justify-content-between mb-4 gap-2 flex-wrap">
    <div>
        <h5 class="fw-bold mb-0">{{ $user->isStudent() ? 'Tugas Saya' : 'Manajemen Tugas' }}</h5>
        <small class="text-muted">
            {{ $user->isStudent() ? 'Tugas dari kursus & kelas yang kamu ikuti' : 'Tugas yang kamu buat untuk siswa' }}
        </small>
    </div>
    @if(!$user->isStudent())
    <a href="{{ route('assignments.create') }}" class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
        <i class="bi bi-plus-lg me-1"></i>Buat Tugas / LKPD
    </a>
    @endif
</div>

@if(session('status'))
    <div class="alert alert-success alert-dismissible fade show py-2 small">
        {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-3">
@forelse ($assignments as $a)
    @php
        $sub       = $user->isStudent() ? $a->submissions->first() : null;
        $status    = $sub?->status;
        $now       = now();
        $notYetOpen= $a->open_at && $now->lt($a->open_at);
        $late      = $a->deadline && $now->gt($a->deadline);
        $typeColor = $typeColors[$a->type ?? 'tugas'] ?? '#1B3D8C';
    @endphp
    <div class="col-md-6 col-xl-4">
        <div class="card h-100 border-0 shadow-sm" style="border-top:3px solid {{ $typeColor }}!important;">
            <div class="card-body d-flex flex-column">

                {{-- Badge row --}}
                <div class="d-flex gap-1 flex-wrap mb-2">
                    <span class="badge rounded-pill" style="background:{{ $typeColor }}1a;color:{{ $typeColor }};font-size:.68rem;">
                        {{ $typeLabels[$a->type ?? 'tugas'] ?? 'Tugas' }}
                    </span>
                    @if($a->course)
                        <span class="badge rounded-pill text-bg-light border" style="font-size:.68rem;">
                            <i class="bi bi-journal-bookmark me-1"></i>{{ Str::limit($a->course->title, 22) }}
                        </span>
                    @endif
                    @if($a->classroom)
                        <span class="badge rounded-pill text-bg-light border" style="font-size:.68rem;">
                            <i class="bi bi-people me-1"></i>{{ $a->classroom->name }}
                        </span>
                    @endif
                    @if($notYetOpen)
                        <span class="badge rounded-pill" style="background:#6c757d1a;color:#6c757d;font-size:.68rem;">
                            <i class="bi bi-lock me-1"></i>Belum Dibuka
                        </span>
                    @elseif($late && (!$sub || $sub->status !== 'graded'))
                        <span class="badge text-bg-danger rounded-pill" style="font-size:.68rem;">Terlambat</span>
                    @endif
                </div>

                <h6 class="fw-bold mb-1">{{ $a->title }}</h6>

                <div class="small text-muted mb-3">
                    <i class="bi bi-star me-1"></i>Maks {{ number_format($a->max_score, 0) }}
                    @if($a->open_at && $notYetOpen)
                        &nbsp;·&nbsp;<i class="bi bi-unlock me-1 text-secondary"></i>
                        <span class="text-secondary">Buka {{ $a->open_at->translatedFormat('d M Y, H:i') }}</span>
                    @elseif($a->deadline)
                        &nbsp;·&nbsp;<i class="bi bi-calendar3 me-1"></i>
                        <span class="{{ $late ? 'text-danger fw-semibold' : '' }}">
                            {{ $a->deadline->translatedFormat('d M Y, H:i') }}
                        </span>
                    @endif
                    @if($a->allow_revision)
                        &nbsp;·&nbsp;<i class="bi bi-arrow-repeat text-success" title="Revisi diizinkan"></i>
                    @endif
                </div>

                {{-- Status: siswa --}}
                @if($user->isStudent())
                    @if(!$sub)
                        <span class="badge text-bg-secondary mb-3">Belum Dikumpulkan</span>
                    @elseif($status === 'submitted')
                        <span class="badge text-bg-warning mb-3">Menunggu Penilaian</span>
                    @elseif($status === 'graded')
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge text-bg-success">Dinilai</span>
                            <span class="fw-bold" style="color:#1B3D8C;">
                                {{ number_format($sub->score, 0) }} / {{ number_format($a->max_score, 0) }}
                            </span>
                        </div>
                    @elseif($status === 'revision')
                        <span class="badge mb-3" style="background:#E05500;color:#fff;">Perlu Revisi</span>
                    @endif
                @else
                    {{-- Status: guru --}}
                    @php
                        $total     = $a->submissions_count ?? $a->submissions->count();
                        $ungraded  = $a->ungraded_count ?? 0;
                    @endphp
                    <div class="d-flex gap-3 small text-muted mb-3">
                        <span><i class="bi bi-people me-1"></i>{{ $total }} dikumpulkan</span>
                        @if($ungraded > 0)
                            <span class="text-warning fw-semibold">
                                <i class="bi bi-hourglass-split me-1"></i>{{ $ungraded }} belum dinilai
                            </span>
                        @endif
                    </div>
                    <div class="d-flex gap-1 mt-auto">
                        <a href="{{ route('assignments.show', $a) }}"
                           class="btn btn-sm flex-grow-1" style="background:#1B3D8C;color:#fff;">
                            <i class="bi bi-eye me-1"></i>Lihat Roster
                        </a>
                        <a href="{{ route('assignments.edit', $a) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('assignments.destroy', $a) }}"
                              onsubmit="return confirm('Hapus tugas ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                @endif

                @if($user->isStudent())
                <a href="{{ route('assignments.show', $a) }}" class="btn btn-sm btn-primary mt-auto">
                    {{ !$sub ? 'Kumpulkan' : ($status === 'graded' ? 'Lihat Nilai' : 'Buka Tugas') }}
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>
                @endif
            </div>
        </div>
    </div>
@empty
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5 text-muted">
                <i class="bi bi-file-earmark-text fs-1 d-block mb-2" style="color:#1B3D8C;opacity:.3;"></i>
                @if($user->isStudent())
                    Belum ada tugas dari kursus atau kelas yang kamu ikuti.
                @else
                    Belum ada tugas. <a href="{{ route('assignments.create') }}">Buat sekarang</a>
                @endif
            </div>
        </div>
    </div>
@endforelse
</div>

@if($assignments->hasPages())
    <div class="mt-4">{{ $assignments->links() }}</div>
@endif

@endsection
