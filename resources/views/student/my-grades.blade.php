@extends('layouts.app')
@section('title','Nilai Saya')
@section('heading','Nilai Saya')
@section('content')

<div class="row g-4">

    {{-- Nilai Ujian per kursus --}}
    <div class="col-12">
    <div class="card border-0 shadow-sm">
        <div class="card-header" style="background:#1B3D8C;color:#fff;">
            <h6 class="mb-0 fw-bold"><i class="bi bi-file-earmark-check me-2"></i>Nilai Ujian / Kuis</h6>
        </div>
        <div class="card-body p-0">
        @forelse($quizAttempts as $courseName => $attempts)
        <div class="px-3 py-2 border-bottom" style="background:#f0f4ff;">
            <div class="fw-semibold small" style="color:#1B3D8C;">{{ $courseName }}</div>
        </div>
        @foreach($attempts as $a)
        <div class="d-flex align-items-center gap-3 px-4 py-2 border-bottom">
            <div class="flex-fill overflow-hidden">
                <div class="small text-truncate">{{ $a->quiz?->title ?? '—' }}</div>
                <div class="text-muted" style="font-size:.7rem;">
                    {{ $a->submitted_at?->format('d/m/Y H:i') ?? '-' }}
                    &nbsp;·&nbsp;
                    <span class="badge text-bg-light border" style="font-size:.6rem;">
                        {{ $a->status === 'graded' ? 'Dinilai' : 'Dikumpulkan' }}
                    </span>
                </div>
            </div>
            <div class="text-end flex-shrink-0">
                <div class="fw-bold h6 mb-0"
                     style="color:{{ $a->score >= ($a->quiz?->passing_score ?? 60) ? '#16a34a' : '#dc2626' }};">
                    {{ number_format($a->score, 0) }}
                </div>
                <div class="text-muted" style="font-size:.65rem;">KKM {{ (int)($a->quiz?->passing_score ?? 60) }}</div>
            </div>
            <a href="{{ route('quizzes.result', $a) }}" class="btn btn-xs btn-outline-secondary flex-shrink-0"
               style="font-size:.7rem;padding:.15rem .4rem;" title="Lihat Review">
                <i class="bi bi-eye"></i>
            </a>
        </div>
        @endforeach
        @empty
        <div class="text-center text-muted py-4 small">Belum ada nilai ujian.</div>
        @endforelse
        </div>
    </div>
    </div>

    {{-- Nilai Tugas per kursus --}}
    <div class="col-12">
    <div class="card border-0 shadow-sm">
        <div class="card-header" style="background:#F97316;color:#fff;">
            <h6 class="mb-0 fw-bold"><i class="bi bi-file-earmark-text me-2"></i>Nilai Tugas / LKPD</h6>
        </div>
        <div class="card-body p-0">
        @forelse($submissions as $courseName => $subs)
        <div class="px-3 py-2 border-bottom" style="background:#fff7ed;">
            <div class="fw-semibold small" style="color:#F97316;">{{ $courseName }}</div>
        </div>
        @foreach($subs as $sub)
        <div class="d-flex align-items-center gap-3 px-4 py-2 border-bottom">
            <div class="flex-fill overflow-hidden">
                <div class="small text-truncate">{{ $sub->assignment?->title ?? '—' }}</div>
                <div class="text-muted" style="font-size:.7rem;">{{ $sub->submitted_at?->format('d/m/Y') ?? '-' }}</div>
            </div>
            <div class="text-end flex-shrink-0">
                <div class="fw-bold h6 mb-0" style="color:{{ $sub->score >= 75 ? '#16a34a' : '#dc2626' }};">
                    {{ number_format($sub->score, 0) }}
                </div>
                @if($sub->feedback)
                <div class="text-muted" style="font-size:.65rem;" title="{{ $sub->feedback }}">
                    <i class="bi bi-chat-text me-1"></i>Ada feedback
                </div>
                @endif
            </div>
        </div>
        @endforeach
        @empty
        <div class="text-center text-muted py-4 small">Belum ada nilai tugas.</div>
        @endforelse
        </div>
    </div>
    </div>

</div>

@endsection
