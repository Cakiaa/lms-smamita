@extends('layouts.app')
@section('title', $quiz->title)
@section('heading', $quiz->typeLabel() . ': ' . $quiz->title)
@section('content')

@if(session('status'))
    <div class="alert alert-success alert-dismissible fade show small">
        {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@php
    $user     = auth()->user();
    $now      = now();
    $color    = $quiz->type === 'uts' ? '#F97316' : '#1B3D8C';
    $open     = (!$quiz->start_at || $now->gte($quiz->start_at)) && (!$quiz->end_at || $now->lte($quiz->end_at));
    $ended    = $quiz->end_at && $now->gt($quiz->end_at);
    $lastAttempt = $attempts->sortByDesc('attempt_number')->first();
    $inProgress  = $attempts->where('status', 'in_progress')->first();
    $canStart    = $quiz->is_published && $open && $attempts->count() < $quiz->max_attempts && !$inProgress;
@endphp

<div class="row g-4">

    {{-- Info panel --}}
    <div class="col-lg-4">
        <div class="card" style="border-top:3px solid {{ $color }}">
            <div class="card-body">

                <div class="mb-3">
                    <span class="badge rounded-pill mb-2" style="background:{{ $color }}1a;color:{{ $color }};">
                        {{ $quiz->typeLabel() }}
                    </span>
                    @if($quiz->course)
                        <span class="badge rounded-pill text-bg-light border ms-1" style="font-size:.68rem;">
                            <i class="bi bi-journal-bookmark me-1"></i>{{ $quiz->course->title }}
                        </span>
                    @endif
                </div>

                <h5 class="fw-bold mb-3">{{ $quiz->title }}</h5>

                @if($quiz->description)
                <p class="small text-muted mb-3">{{ $quiz->description }}</p>
                @endif

                <ul class="list-unstyled small mb-3">
                    <li class="mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-question-circle" style="color:{{ $color }};width:18px;"></i>
                        <span>{{ $quiz->questions_count ?? $quiz->questions->count() }} soal</span>
                    </li>
                    <li class="mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-clock" style="color:{{ $color }};width:18px;"></i>
                        <span>Durasi: <strong>{{ $quiz->duration_minutes }} menit</strong></span>
                    </li>
                    <li class="mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-check2-circle" style="color:{{ $color }};width:18px;"></i>
                        <span>KKM: <strong>{{ (int)$quiz->passing_score }}</strong></span>
                    </li>
                    <li class="mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-arrow-repeat" style="color:{{ $color }};width:18px;"></i>
                        <span>Maks percobaan: <strong>{{ $quiz->max_attempts }}×</strong></span>
                    </li>
                    @if($quiz->start_at)
                    <li class="mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-unlock" style="color:#17c653;width:18px;"></i>
                        <span>Mulai: <strong>{{ $quiz->start_at->translatedFormat('d M Y, H:i') }}</strong></span>
                    </li>
                    @endif
                    @if($quiz->end_at)
                    <li class="mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-lock" style="color:{{ $ended ? '#e53e3e' : '#6c757d' }};width:18px;"></i>
                        <span>Berakhir:
                            <strong class="{{ $ended ? 'text-danger' : '' }}">
                                {{ $quiz->end_at->translatedFormat('d M Y, H:i') }}
                            </strong>
                            @if($ended) <span class="badge text-bg-danger ms-1">Selesai</span> @endif
                        </span>
                    </li>
                    @endif
                </ul>

                {{-- Countdown saat ujian aktif dan belum berakhir --}}
                @if($quiz->end_at && !$ended && $open)
                <div class="alert alert-warning py-2 small mb-3">
                    <i class="bi bi-hourglass-split me-1"></i>Sisa waktu ujian: <strong id="ujianCountdown">—</strong>
                </div>
                @endif

                {{-- CTA --}}
                @if($user->hasRole([\App\Models\User::SUPER_ADMIN, \App\Models\User::ADMIN, \App\Models\User::TEACHER]) && ($quiz->created_by === $user->id || $user->hasRole([\App\Models\User::SUPER_ADMIN, \App\Models\User::ADMIN])))
                <a href="{{ route('quizzes.questions.index', $quiz) }}"
                   class="btn btn-outline-secondary w-100 mb-2">
                    <i class="bi bi-list-check me-1"></i>Kelola Soal
                    @php $qCount = $quiz->questions()->count(); @endphp
                    @if($qCount) <span class="badge bg-secondary ms-1">{{ $qCount }}</span> @endif
                </a>
                @endif

                @if($inProgress)
                    <a href="{{ route('quizzes.start', $quiz) }}" class="btn w-100 fw-semibold"
                       style="background:{{ $color }};color:#fff;">
                        <i class="bi bi-play-fill me-1"></i>Lanjutkan Ujian
                    </a>
                @elseif($canStart)
                    <a href="{{ route('quizzes.start', $quiz) }}" class="btn w-100 fw-semibold"
                       style="background:{{ $color }};color:#fff;"
                       onclick="return confirm('Mulai ujian sekarang? Timer akan berjalan.')">
                        <i class="bi bi-play-fill me-1"></i>Mulai Ujian
                    </a>
                @elseif($ended)
                    <button class="btn btn-outline-secondary w-100" disabled>
                        <i class="bi bi-lock me-1"></i>Ujian Telah Berakhir
                    </button>
                @elseif(!$quiz->is_published)
                    <button class="btn btn-outline-secondary w-100" disabled>
                        <i class="bi bi-hourglass me-1"></i>Belum Dipublikasikan
                    </button>
                @elseif($quiz->start_at && $now->lt($quiz->start_at))
                    <button class="btn btn-outline-secondary w-100" disabled>
                        <i class="bi bi-lock me-1"></i>Belum Dibuka
                    </button>
                @else
                    <button class="btn btn-outline-secondary w-100" disabled>
                        <i class="bi bi-check2-circle me-1"></i>Percobaan Habis
                    </button>
                @endif

            </div>
        </div>
    </div>

    {{-- Riwayat percobaan --}}
    <div class="col-lg-8">
        @if($attempts->count())
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="card-title mb-0 fw-semibold">Riwayat Percobaan</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter table-hover mb-0 small">
                    <thead>
                        <tr>
                            <th>Percobaan</th>
                            <th>Status</th>
                            <th class="text-center">Nilai</th>
                            <th class="text-center">Keterangan</th>
                            <th class="text-center">Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($attempts->sortByDesc('attempt_number') as $a)
                        @php
                            $lulus = $a->score !== null && $a->score >= $quiz->passing_score;
                        @endphp
                        <tr>
                            <td class="fw-semibold">Ke-{{ $a->attempt_number }}</td>
                            <td>
                                @if($a->status === 'in_progress')
                                    <span class="badge bg-warning-lt text-warning">Sedang Berjalan</span>
                                @elseif($a->status === 'submitted')
                                    <span class="badge bg-blue-lt text-primary">Dikumpulkan</span>
                                @else
                                    <span class="badge bg-success-lt text-success">Dinilai</span>
                                @endif
                            </td>
                            <td class="text-center fw-bold" style="color:{{ $color }}">
                                {{ $a->score !== null ? number_format($a->score, 1) : '—' }}
                            </td>
                            <td class="text-center">
                                @if($a->score !== null)
                                    @if($lulus)
                                        <span class="badge bg-success-lt text-success">Lulus</span>
                                    @else
                                        <span class="badge bg-danger-lt text-danger">Belum Lulus</span>
                                    @endif
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-center text-muted" style="font-size:.75rem;">
                                {{ $a->submitted_at?->translatedFormat('d M Y, H:i') ?? ($a->started_at?->translatedFormat('d M Y, H:i') ?? '—') }}
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        <div class="card">
            <div class="card-body text-center text-muted py-5">
                <i class="bi bi-file-earmark-check fs-1 d-block mb-2" style="opacity:.25;color:{{ $color }}"></i>
                Belum ada percobaan. Klik <strong>"Mulai Ujian"</strong> untuk memulai.
            </div>
        </div>
        @endif
    </div>

</div>

@if($quiz->end_at && !$ended && $open)
<script>
const endTs = {{ $quiz->end_at->timestamp }};
function fmtCountdown(sec) {
    if (sec <= 0) return 'Waktu habis';
    const h = Math.floor(sec / 3600), m = Math.floor((sec % 3600) / 60), s = sec % 60;
    return [h > 0 ? h + 'j' : null, String(m).padStart(2,'0') + 'm', String(s).padStart(2,'0') + 'd'].filter(Boolean).join(' ');
}
const el = document.getElementById('ujianCountdown');
if (el) {
    const tick = () => {
        const diff = endTs - Math.floor(Date.now() / 1000);
        el.textContent = fmtCountdown(diff);
        if (diff <= 0) location.reload();
    };
    tick(); setInterval(tick, 1000);
}
</script>
@endif

@endsection
