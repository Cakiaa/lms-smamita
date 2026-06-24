@extends('layouts.app')
@section('title','Rekap Kehadiran — '.$child->name)
@section('heading','Rekap Kehadiran Siswa')
@section('content')

{{-- Selector anak (jika wali punya lebih dari 1 anak) --}}
@if($children->count() > 1)
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2 px-3">
        <form method="GET" class="d-flex align-items-center gap-2 flex-wrap">
            <span class="small fw-semibold text-muted">Siswa:</span>
            @foreach($children as $c)
            <a href="{{ route('guardian.attendance', ['student_id' => $c->id]) }}"
               class="btn btn-sm {{ $child->id === $c->id ? '' : 'btn-outline-secondary' }}"
               style="{{ $child->id === $c->id ? 'background:#1B3D8C;color:#fff;' : '' }}">
                {{ $c->name }}
            </a>
            @endforeach
        </form>
    </div>
</div>
@endif

{{-- Header profil anak --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3">
            <span class="avatar flex-shrink-0"
                  style="background:#1B3D8C;font-size:1.1rem;width:52px;height:52px;">
                {{ $child->initials }}
            </span>
            <div>
                <h5 class="fw-bold mb-0">{{ $child->name }}</h5>
                <div class="text-muted small">NIS: {{ $child->nis_nip ?? '-' }}</div>
            </div>
        </div>

        {{-- Kartu summary kehadiran --}}
        <div class="row g-3 mt-2">
            @foreach($statusLabels as $key => $label)
            <div class="col-6 col-md">
                <div class="rounded-3 text-center py-3 px-2"
                     style="background:{{ $statusColors[$key] }}18;border:1.5px solid {{ $statusColors[$key] }}40;">
                    <div class="fw-bold fs-4" style="color:{{ $statusColors[$key] }};">
                        {{ $summary[$key] }}
                    </div>
                    <div class="small" style="color:{{ $statusColors[$key] }};opacity:.8;">{{ $label }}</div>
                </div>
            </div>
            @endforeach
            <div class="col-6 col-md">
                <div class="rounded-3 text-center py-3 px-2"
                     style="background:#f0f4ff;border:1.5px solid #1B3D8C40;">
                    <div class="fw-bold fs-4" style="color:#1B3D8C;">{{ $summary['total'] }}</div>
                    <div class="small text-muted">Total Sesi</div>
                </div>
            </div>
        </div>

        {{-- Persentase kehadiran --}}
        @if($summary['total'] > 0)
        @php $pct = round(($summary['present'] + $summary['late']) / $summary['total'] * 100, 1); @endphp
        <div class="mt-3">
            <div class="d-flex justify-content-between small mb-1">
                <span class="fw-semibold">Persentase Kehadiran</span>
                <span class="fw-bold" style="color:{{ $pct >= 75 ? '#16a34a' : '#dc2626' }};">{{ $pct }}%</span>
            </div>
            <div class="progress" style="height:8px;">
                <div class="progress-bar" role="progressbar"
                     style="width:{{ $pct }}%;background:{{ $pct >= 75 ? '#16a34a' : '#dc2626' }};">
                </div>
            </div>
            <div class="small text-muted mt-1">
                @if($pct < 75)
                    <i class="bi bi-exclamation-triangle text-warning me-1"></i>
                    Kehadiran di bawah batas minimal 75%.
                @else
                    <i class="bi bi-check-circle text-success me-1"></i>
                    Kehadiran memenuhi syarat.
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Filter bulan --}}
<div class="d-flex gap-2 align-items-center mb-3">
    <form method="GET" class="d-flex gap-2 align-items-center flex-wrap">
        <input type="hidden" name="student_id" value="{{ $child->id }}">
        <select name="month" class="form-select form-select-sm" style="width:130px;">
            <option value="">Semua Bulan</option>
            @foreach(range(1,12) as $m)
            <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
            </option>
            @endforeach
        </select>
        <select name="year" class="form-select form-select-sm" style="width:90px;">
            @foreach([date('Y'), date('Y')-1] as $y)
            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-sm btn-outline-secondary">Filter</button>
        @if($month)
            <a href="{{ route('guardian.attendance', ['student_id' => $child->id]) }}"
               class="btn btn-sm btn-outline-secondary">Reset</a>
        @endif
    </form>
</div>

{{-- Tabel detail --}}
<div class="card border-0 shadow-sm">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0 small">
    <thead style="background:#f0f4ff;">
        <tr>
            <th>Tanggal</th>
            <th>Sesi / Mata Pelajaran</th>
            <th class="d-none d-md-table-cell">Kelas</th>
            <th class="text-center">Status</th>
            <th class="d-none d-sm-table-cell">Waktu Absen</th>
        </tr>
    </thead>
    <tbody>
        @forelse($records as $r)
        @php
            $sc = $statusColors[$r->status] ?? '#6b7280';
            $sl = $statusLabels[$r->status] ?? $r->status;
        @endphp
        <tr>
            <td class="text-nowrap text-muted">
                {{ optional($r->session?->opens_at)->format('d/m/Y') ?? '-' }}
            </td>
            <td>
                <div class="fw-semibold">{{ $r->session?->title ?? '-' }}</div>
                @if($r->session?->course)
                <div class="text-muted" style="font-size:.72rem;">{{ $r->session->course->title }}</div>
                @endif
                {{-- Mobile: kelas inline --}}
                @if($r->session?->classroom)
                <div class="d-md-none text-muted mt-1" style="font-size:.7rem;">
                    <i class="bi bi-building me-1"></i>{{ $r->session->classroom->name }}
                </div>
                @endif
            </td>
            <td class="d-none d-md-table-cell">{{ $r->session?->classroom?->name ?? '-' }}</td>
            <td class="text-center">
                <span class="badge" style="background:{{ $sc }};">{{ $sl }}</span>
            </td>
            <td class="d-none d-sm-table-cell text-muted text-nowrap">
                {{ $r->checked_in_at ? $r->checked_in_at->format('H:i') : '-' }}
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center text-muted py-5">
                <i class="bi bi-calendar-x fs-2 d-block mb-2" style="opacity:.3;"></i>
                Belum ada data kehadiran.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
@if($records->hasPages())
<div class="card-footer">{{ $records->links() }}</div>
@endif
</div>

@endsection
