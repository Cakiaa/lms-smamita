@extends('layouts.app')
@section('title','Kalender Akademik')
@section('heading','Kalender Akademik')
@section('content')

@php
$dayKeys = ['mon','tue','wed','thu','fri','sat'];
$dayNames = ['mon'=>'Senin','tue'=>'Selasa','wed'=>'Rabu','thu'=>'Kamis','fri'=>'Jumat','sat'=>'Sabtu'];
$hours = range(7, 16);
// Today's day key
$todayKey = strtolower(now()->format('D'));
if ($todayKey === 'sun') $todayKey = null;
@endphp

{{-- Filter kelas (admin/guru) --}}
@if(isset($classrooms) && $classrooms->isNotEmpty())
<div class="mb-3 d-flex align-items-center gap-2 flex-wrap">
    <span class="small fw-semibold text-muted">Filter Kelas:</span>
    <a href="{{ route('jadwal.kalender') }}" class="btn btn-xs {{ !request('classroom') ? '' : 'btn-outline-secondary' }}"
       style="{{ !request('classroom') ? 'background:#1B3D8C;color:#fff;font-size:.75rem;padding:.2rem .6rem;' : 'font-size:.75rem;padding:.2rem .6rem;' }}">
        Semua
    </a>
    @foreach($classrooms as $cls)
    <a href="{{ route('jadwal.kalender', ['classroom'=>$cls->id]) }}"
       class="btn btn-xs {{ request('classroom')==$cls->id ? '' : 'btn-outline-secondary' }}"
       style="{{ request('classroom')==$cls->id ? 'background:#1B3D8C;color:#fff;font-size:.75rem;padding:.2rem .6rem;' : 'font-size:.75rem;padding:.2rem .6rem;' }}">
        {{ $cls->name }}
    </a>
    @endforeach
</div>
@endif

{{-- Kalender Grid --}}
<div class="card border-0 shadow-sm overflow-auto">
<div class="card-body p-0">
<table class="table table-bordered mb-0" style="min-width:700px;">
<thead>
    <tr>
        <th class="text-center align-middle text-muted" style="width:60px;font-size:.75rem;background:#f8f9fa;">Jam</th>
        @foreach($dayKeys as $dk)
        <th class="text-center align-middle"
            style="background:{{ $dk===$todayKey ? '#1B3D8C' : '#f8f9fa' }};color:{{ $dk===$todayKey ? '#fff' : 'inherit' }};font-size:.8rem;">
            {{ $dayNames[$dk] }}
            @if($dk===$todayKey)
            <span class="badge bg-warning text-dark ms-1" style="font-size:.55rem;">Hari ini</span>
            @endif
        </th>
        @endforeach
    </tr>
</thead>
<tbody>
@foreach($hours as $h)
<tr>
    <td class="text-center text-muted align-top py-1" style="font-size:.7rem;background:#f8f9fa;">
        {{ str_pad($h,2,'0',STR_PAD_LEFT) }}:00
    </td>
    @foreach($dayKeys as $dk)
    @php
        $slot = ($scheduleMap[$dk] ?? collect())->filter(function($s) use ($h) {
            $sh = (int) explode(':', $s->start_time)[0];
            $eh = (int) explode(':', $s->end_time)[0];
            return $sh === $h;
        });
    @endphp
    <td class="p-1 align-top" style="min-height:48px;background:{{ $dk===$todayKey ? '#f0f4ff' : 'transparent' }};">
        @foreach($slot as $s)
        <div class="rounded p-1 mb-1" style="background:#1B3D8C;color:#fff;font-size:.68rem;line-height:1.3;">
            <div class="fw-semibold text-truncate">{{ $s->course?->title ?? '—' }}</div>
            <div style="opacity:.8;">
                {{ substr($s->start_time,0,5) }}–{{ substr($s->end_time,0,5) }}
                @if($s->room) · {{ $s->room }} @endif
            </div>
            @if($s->teacher)
            <div style="opacity:.7;">{{ $s->teacher->name }}</div>
            @endif
            @if(isset($s->classroom))
            <div style="opacity:.7;">{{ $s->classroom->name }}</div>
            @endif
        </div>
        @endforeach
    </td>
    @endforeach
</tr>
@endforeach
</tbody>
</table>
</div>
</div>

{{-- Legend --}}
<div class="mt-3 d-flex gap-3 flex-wrap">
    <div class="d-flex align-items-center gap-2">
        <div class="rounded" style="width:16px;height:16px;background:#1B3D8C;"></div>
        <span class="small text-muted">Jadwal Pelajaran</span>
    </div>
    <div class="d-flex align-items-center gap-2">
        <div class="rounded" style="width:16px;height:16px;background:#f0f4ff;border:1px solid #1B3D8C;"></div>
        <span class="small text-muted">Hari Ini</span>
    </div>
</div>

@endsection
