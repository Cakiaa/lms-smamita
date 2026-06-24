@extends('layouts.app')
@section('title','Tugas Saya')
@section('heading','Tugas Saya')
@section('content')

{{-- Filter --}}
<div class="d-flex flex-wrap gap-2 mb-4">
    @foreach(['all'=>'Semua','pending'=>'Belum Dikumpul','submitted'=>'Dikumpul','graded'=>'Sudah Dinilai'] as $val => $label)
    <a href="{{ route('student.assignments', ['filter'=>$val]) }}"
       class="btn btn-sm {{ $filter===$val ? '' : 'btn-outline-secondary' }}"
       style="{{ $filter===$val ? 'background:#1B3D8C;color:#fff;' : '' }}">{{ $label }}</a>
    @endforeach
</div>

{{-- Tugas yang BELUM dikumpulkan --}}
@if($pendingAssignments->isNotEmpty() && $filter === 'all')
<div class="card border-0 shadow-sm mb-4" style="border-left:4px solid #dc2626 !important;">
    <div class="card-header py-2 px-3" style="background:#fef2f2;">
        <h6 class="mb-0 fw-bold" style="color:#dc2626;">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ $pendingAssignments->count() }} Tugas Belum Dikumpulkan
        </h6>
    </div>
    <div class="card-body p-0">
    @foreach($pendingAssignments as $a)
    <div class="d-flex align-items-center gap-3 px-3 py-2 border-bottom">
        <div class="flex-fill overflow-hidden">
            <div class="fw-semibold small text-truncate">{{ $a->title }}</div>
            <div class="text-muted" style="font-size:.7rem;">
                {{ $a->course?->title ?? '-' }}
                @if($a->deadline)
                &nbsp;·&nbsp;<span style="color:#dc2626;">Deadline: {{ $a->deadline->format('d/m/Y H:i') }}</span>
                @endif
            </div>
        </div>
        <a href="{{ route('assignments.show', $a) }}"
           class="btn btn-xs flex-shrink-0" style="background:#dc2626;color:#fff;font-size:.7rem;padding:.2rem .5rem;">
            Kumpulkan
        </a>
    </div>
    @endforeach
    </div>
</div>
@endif

{{-- Riwayat submission --}}
<div class="card border-0 shadow-sm">
    <div class="card-header" style="background:#1B3D8C;color:#fff;">
        <h6 class="mb-0 fw-bold"><i class="bi bi-file-earmark-check me-2"></i>Riwayat Pengumpulan</h6>
    </div>
    <div class="card-body p-0">
    @forelse($submissions as $sub)
    <div class="d-flex align-items-start gap-3 px-3 py-2 border-bottom">
        @php $cfg = match($sub->status) {
            'graded'    => ['check-circle-fill','#16a34a'],
            'submitted' => ['clock-fill','#F97316'],
            default     => ['dash-circle','#6b7280'],
        }; @endphp
        <i class="bi bi-{{ $cfg[0] }} flex-shrink-0 mt-1" style="color:{{ $cfg[1] }};font-size:1rem;"></i>
        <div class="flex-fill overflow-hidden">
            <div class="fw-semibold small text-truncate">{{ $sub->assignment?->title ?? '—' }}</div>
            <div class="text-muted" style="font-size:.7rem;">
                Dikumpulkan {{ $sub->submitted_at?->format('d/m/Y H:i') ?? '-' }}
            </div>
        </div>
        <div class="text-end flex-shrink-0">
            @if($sub->score !== null)
            <div class="fw-bold" style="color:{{ $sub->score >= 75 ? '#16a34a' : '#dc2626' }};">
                {{ number_format($sub->score, 0) }}
            </div>
            <div class="text-muted" style="font-size:.65rem;">Nilai</div>
            @else
            <span class="badge" style="background:#F97316;">Menunggu</span>
            @endif
        </div>
    </div>
    @empty
    <div class="text-center text-muted py-5">
        <i class="bi bi-file-earmark-x d-block fs-2 mb-2" style="opacity:.25;"></i>
        Belum ada tugas yang dikumpulkan.
    </div>
    @endforelse
    </div>
    @if($submissions->hasPages())
    <div class="card-footer bg-white">{{ $submissions->links() }}</div>
    @endif
</div>

@endsection
