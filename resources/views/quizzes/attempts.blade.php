@extends('layouts.app')
@section('title','Rekap Attempt — '.$quiz->title)
@section('heading','Rekap Ujian')
@section('content')

<div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
    <div>
        <h6 class="fw-bold mb-0">{{ $quiz->title }}</h6>
        <div class="text-muted small">KKM: {{ number_format($quiz->passing_score, 0) }} &nbsp;·&nbsp; {{ $attempts->total() }} attempt</div>
    </div>
    <a href="{{ route('quizzes.manage') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="card border-0 shadow-sm">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0 small">
    <thead style="background:#1B3D8C;color:#fff;">
        <tr>
            <th>Siswa</th>
            <th class="text-center">Nilai</th>
            <th class="text-center d-none d-md-table-cell">Status</th>
            <th class="d-none d-md-table-cell">Dikumpulkan</th>
            <th class="text-end">Aksi</th>
        </tr>
    </thead>
    <tbody>
    @forelse($attempts as $a)
    <tr>
        <td>
            <div class="d-flex align-items-center gap-2">
                <span class="avatar avatar-sm" style="background:#1B3D8C;color:#fff;font-size:.7rem;">
                    {{ $a->user->initials }}
                </span>
                <div>
                    <div class="fw-semibold">{{ $a->user->name }}</div>
                    <div class="text-muted d-md-none" style="font-size:.7rem;">{{ $a->submitted_at?->format('d/m/Y H:i') }}</div>
                </div>
            </div>
        </td>
        <td class="text-center">
            @if($a->score !== null)
            <span class="fw-bold" style="color:{{ $a->score >= $quiz->passing_score ? '#16a34a' : '#dc2626' }};">
                {{ number_format($a->score, 0) }}
            </span>
            @else
            <span class="text-muted">—</span>
            @endif
        </td>
        <td class="text-center d-none d-md-table-cell">
            @php $cfg = match($a->status) {
                'graded'    => ['Dinilai', '#16a34a'],
                'submitted' => ['Dikumpulkan', '#F97316'],
                default     => ['Berlangsung', '#6b7280'],
            }; @endphp
            <span class="badge" style="background:{{ $cfg[1] }};">{{ $cfg[0] }}</span>
        </td>
        <td class="d-none d-md-table-cell text-muted">
            {{ $a->submitted_at?->format('d/m/Y H:i') ?? '-' }}
        </td>
        <td class="text-end">
            @if($a->status === 'submitted')
            <a href="{{ route('quizzes.grade', $a) }}"
               class="btn btn-xs btn-outline-primary" style="font-size:.7rem;padding:.15rem .4rem;">
                <i class="bi bi-pencil me-1"></i>Nilai
            </a>
            @else
            <a href="{{ route('quizzes.grade', $a) }}"
               class="btn btn-xs btn-outline-secondary" style="font-size:.7rem;padding:.15rem .4rem;">
                <i class="bi bi-eye me-1"></i>Lihat
            </a>
            @endif
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="5" class="text-center text-muted py-5">
            <i class="bi bi-person-x d-block fs-2 mb-2" style="opacity:.3;"></i>
            Belum ada siswa yang mengikuti ujian ini.
        </td>
    </tr>
    @endforelse
    </tbody>
</table>
</div>
@if($attempts->hasPages())
<div class="card-footer bg-white">{{ $attempts->links() }}</div>
@endif
</div>

@endsection
