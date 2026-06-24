@extends('layouts.app')
@section('title','Jadwal Pelajaran')
@section('heading','Jadwal Pelajaran')
@section('content')

@php
$dayColors = [
    'mon'=>'#1B3D8C','tue'=>'#2451AA','wed'=>'#F97316',
    'thu'=>'#16a34a','fri'=>'#dc2626','sat'=>'#7c3aed',
];
@endphp

{{-- Filter kelas --}}
<div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
    <form method="GET" class="d-flex gap-2 flex-wrap align-items-center">
        <select name="classroom_id" class="form-select form-select-sm" style="min-width:160px;"
                onchange="this.form.submit()">
            @foreach($classrooms as $c)
            <option value="{{ $c->id }}" {{ $selectedClassroom == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
            @endforeach
        </select>
    </form>
    @if($isAdmin)
    <a href="{{ route('jadwal.create') }}" class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
        <i class="bi bi-plus-lg me-1"></i>Tambah Jadwal
    </a>
    @endif
</div>

@if($schedules->isEmpty())
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-calendar-week fs-1 d-block mb-2" style="opacity:.25;color:#1B3D8C;"></i>
        Belum ada jadwal untuk kelas ini.
        @if($isAdmin)
        <div class="mt-3">
            <a href="{{ route('jadwal.create') }}" class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
                <i class="bi bi-plus-lg me-1"></i>Tambah Jadwal Pertama
            </a>
        </div>
        @endif
    </div>
</div>
@else

{{-- Grid jadwal per hari --}}
<div class="row g-3">
@foreach($days as $dayKey => $dayLabel)
@php $daySchedules = $schedules->get($dayKey, collect()); @endphp
@if($daySchedules->isNotEmpty())
<div class="col-12 col-md-6 col-xl-4">
    <div class="card h-100" style="border-top:3px solid {{ $dayColors[$dayKey] ?? '#1B3D8C' }};">
        <div class="card-header py-2" style="background:{{ $dayColors[$dayKey] ?? '#1B3D8C' }}10;">
            <h6 class="mb-0 fw-bold" style="color:{{ $dayColors[$dayKey] ?? '#1B3D8C' }};">
                <i class="bi bi-calendar-day me-2"></i>{{ $dayLabel }}
            </h6>
        </div>
        <div class="card-body p-0">
            @foreach($daySchedules as $s)
            <div class="d-flex align-items-start gap-3 px-3 py-2 border-bottom">
                {{-- Waktu --}}
                <div class="text-center flex-shrink-0" style="min-width:58px;">
                    <div class="fw-bold small" style="color:{{ $dayColors[$dayKey] ?? '#1B3D8C' }};">
                        {{ \Carbon\Carbon::parse($s->start_time)->format('H:i') }}
                    </div>
                    <div class="text-muted" style="font-size:.65rem;">
                        {{ \Carbon\Carbon::parse($s->end_time)->format('H:i') }}
                    </div>
                </div>
                {{-- Info --}}
                <div class="flex-fill overflow-hidden">
                    <div class="fw-semibold small text-truncate">
                        {{ $s->course?->title ?? '—' }}
                    </div>
                    <div class="text-muted" style="font-size:.72rem;">
                        <i class="bi bi-person me-1"></i>{{ $s->teacher?->name ?? '—' }}
                    </div>
                    @if($s->room)
                    <div class="text-muted" style="font-size:.68rem;">
                        <i class="bi bi-door-open me-1"></i>{{ $s->room }}
                    </div>
                    @endif
                </div>
                {{-- Aksi admin --}}
                @if($isAdmin)
                <div class="d-flex gap-1 flex-shrink-0">
                    <a href="{{ route('jadwal.edit', $s) }}"
                       class="btn btn-xs btn-outline-secondary" style="padding:.15rem .35rem;font-size:.68rem;">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form method="POST" action="{{ route('jadwal.destroy', $s) }}"
                          onsubmit="return confirm('Hapus jadwal ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-xs btn-outline-danger" style="padding:.15rem .35rem;font-size:.68rem;">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
                @endif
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
