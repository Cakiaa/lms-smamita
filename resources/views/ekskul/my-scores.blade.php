@extends('layouts.app')
@section('title','Nilai Ekstrakulikuler Saya')
@section('heading','Nilai Ekstrakulikuler Saya')
@section('content')

{{-- Filter tahun --}}
<form method="GET" class="d-flex gap-2 align-items-center mb-3">
    <select name="academic_year" class="form-select form-select-sm" style="width:150px;"
            onchange="this.form.submit()">
        <option value="">Semua Tahun</option>
        @foreach($years as $y)
            <option value="{{ $y }}" {{ request('academic_year') === $y ? 'selected' : '' }}>{{ $y }}</option>
        @endforeach
    </select>
    @if(request('academic_year'))
        <a href="{{ route('ekskul.myScores') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
    @endif
</form>

@php
    $grouped = $scores->groupBy(fn($s) => $s->academic_year . '|' . $s->semester);
@endphp

@forelse($grouped as $key => $group)
@php [$year, $sem] = explode('|', $key); @endphp
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header d-flex align-items-center gap-2"
         style="background:#f0f4ff;">
        <span class="fw-bold" style="color:#1B3D8C;">{{ $year }}</span>
        <span class="badge {{ $sem == 1 ? 'text-bg-primary' : 'text-bg-warning' }}">
            Semester {{ $sem }} {{ $sem == 1 ? '(Ganjil)' : '(Genap)' }}
        </span>
    </div>
    <div class="table-responsive">
    <table class="table table-hover align-middle mb-0 small">
        <thead style="background:#f8faff;">
            <tr>
                <th>Ekstrakulikuler</th>
                <th class="text-center">Nilai</th>
                <th class="text-center">Predikat</th>
                <th class="text-center">Keterangan</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($group as $sc)
            <tr>
                <td class="fw-semibold">{{ $sc->extracurricular->name }}</td>
                <td class="text-center fw-bold fs-6"
                    style="color:{{ $sc->predikatColor() }};">
                    {{ $sc->score }}
                </td>
                <td class="text-center">
                    <span class="badge" style="background:{{ $sc->predikatColor() }};">
                        {{ $sc->predikat() }}
                    </span>
                </td>
                <td class="text-center text-muted small">{{ $sc->predikatLabel() }}</td>
                <td class="text-muted">{{ $sc->notes ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</div>
@empty
<div class="card border-0 shadow-sm">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-star fs-1 d-block mb-2" style="opacity:.3;"></i>
        Belum ada nilai ekstrakulikuler.
    </div>
</div>
@endforelse

@endsection
