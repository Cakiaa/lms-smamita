@extends('layouts.app')
@section('title','Jadwal — '.$child->name)
@section('heading','Jadwal Pelajaran')
@section('content')

@php
$dayColors = [
    'mon'=>'#1B3D8C','tue'=>'#2451AA','wed'=>'#F97316',
    'thu'=>'#16a34a','fri'=>'#dc2626','sat'=>'#7c3aed',
];
$today = strtolower(substr(now()->englishDayOfWeek, 0, 3));
@endphp

{{-- Selector anak --}}
@if($children->count() > 1)
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2 px-3 d-flex align-items-center gap-2 flex-wrap">
        <span class="small fw-semibold text-muted">Siswa:</span>
        @foreach($children as $c)
        <a href="{{ route('guardian.jadwal', ['student_id'=>$c->id]) }}"
           class="btn btn-sm {{ $child->id===$c->id ? '' : 'btn-outline-secondary' }}"
           style="{{ $child->id===$c->id ? 'background:#1B3D8C;color:#fff;' : '' }}">{{ $c->name }}</a>
        @endforeach
    </div>
</div>
@endif

{{-- Header anak --}}
<div class="d-flex align-items-center gap-3 mb-4">
    <span class="avatar" style="background:#1B3D8C;font-size:1rem;width:44px;height:44px;color:#fff;">
        {{ $child->initials }}
    </span>
    <div>
        <h6 class="fw-bold mb-0">{{ $child->name }}</h6>
        <div class="text-muted small">NIS: {{ $child->nis_nip ?? '-' }}</div>
    </div>
</div>

@if($schedules->isEmpty())
<div class="card border-0 shadow-sm">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-calendar-x fs-1 d-block mb-2" style="opacity:.25;"></i>
        Belum ada jadwal pelajaran untuk {{ $child->name }}.
    </div>
</div>
@else
<div class="row g-3">
@foreach($days as $dayKey => $dayLabel)
@php $daySchedules = $schedules->get($dayKey, collect()); @endphp
@if($daySchedules->isNotEmpty())
<div class="col-12 col-md-6 col-xl-4">
    <div class="card h-100 {{ $today===$dayKey ? 'shadow' : '' }}"
         style="border-top:3px solid {{ $dayColors[$dayKey] ?? '#1B3D8C' }};">
        <div class="card-header py-2 d-flex align-items-center justify-content-between"
             style="background:{{ $dayColors[$dayKey] ?? '#1B3D8C' }}{{ $today===$dayKey ? '22' : '10' }};">
            <h6 class="mb-0 fw-bold" style="color:{{ $dayColors[$dayKey] ?? '#1B3D8C' }};">
                <i class="bi bi-calendar-day me-2"></i>{{ $dayLabel }}
            </h6>
            @if($today===$dayKey)
            <span class="badge" style="background:{{ $dayColors[$dayKey] ?? '#1B3D8C' }};font-size:.62rem;">Hari Ini</span>
            @endif
        </div>
        <div class="card-body p-0">
            @foreach($daySchedules as $s)
            <div class="d-flex align-items-start gap-3 px-3 py-2 border-bottom">
                <div class="text-center flex-shrink-0" style="min-width:55px;">
                    <div class="fw-bold small" style="color:{{ $dayColors[$dayKey] ?? '#1B3D8C' }};">
                        {{ \Carbon\Carbon::parse($s->start_time)->format('H:i') }}
                    </div>
                    <div class="text-muted" style="font-size:.65rem;">
                        {{ \Carbon\Carbon::parse($s->end_time)->format('H:i') }}
                    </div>
                </div>
                <div class="flex-fill overflow-hidden">
                    <div class="fw-semibold small text-truncate">{{ $s->course?->title ?? '—' }}</div>
                    <div class="text-muted" style="font-size:.72rem;">
                        <i class="bi bi-person me-1"></i>{{ $s->teacher?->name ?? '—' }}
                    </div>
                    @if($s->room)
                    <div class="text-muted" style="font-size:.68rem;">
                        <i class="bi bi-door-open me-1"></i>{{ $s->room }}
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif
@endforeach
</div>
@endif

@endsection
