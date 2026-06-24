@extends('layouts.app')
@section('title','Tagihan — '.$child->name)
@section('heading','Tagihan Sekolah')
@section('content')

{{-- Selector anak --}}
@if($children->count() > 1)
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2 px-3 d-flex align-items-center gap-2 flex-wrap">
        <span class="small fw-semibold text-muted">Siswa:</span>
        @foreach($children as $c)
        <a href="{{ route('guardian.tagihan', ['student_id'=>$c->id]) }}"
           class="btn btn-sm {{ $child->id===$c->id ? '' : 'btn-outline-secondary' }}"
           style="{{ $child->id===$c->id ? 'background:#1B3D8C;color:#fff;' : '' }}">{{ $c->name }}</a>
        @endforeach
    </div>
</div>
@endif

{{-- Summary --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-top:3px solid #dc2626 !important;">
            <div class="card-body py-3 text-center">
                <div class="h4 fw-bold mb-0" style="color:#dc2626;">Rp {{ number_format($totalUnpaid, 0, ',', '.') }}</div>
                <div class="text-muted small mt-1">Total Belum Dibayar</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-top:3px solid #16a34a !important;">
            <div class="card-body py-3 text-center">
                <div class="h4 fw-bold mb-0" style="color:#16a34a;">{{ $tagihan->where('status','paid')->count() }}</div>
                <div class="text-muted small mt-1">Tagihan Lunas</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-top:3px solid #F97316 !important;">
            <div class="card-body py-3 text-center">
                <div class="h4 fw-bold mb-0" style="color:#F97316;">{{ $tagihan->where('status','unpaid')->count() }}</div>
                <div class="text-muted small mt-1">Belum Bayar</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-top:3px solid #1B3D8C !important;">
            <div class="card-body py-3 text-center">
                <div class="h4 fw-bold mb-0" style="color:#1B3D8C;">{{ $tagihan->count() }}</div>
                <div class="text-muted small mt-1">Total Tagihan</div>
            </div>
        </div>
    </div>
</div>

{{-- Filter --}}
<form method="GET" class="row g-2 mb-3">
    <input type="hidden" name="student_id" value="{{ $child->id }}">
    <div class="col-auto">
        <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Semua Tahun</option>
            @foreach($years as $y)
            <option value="{{ $y }}" {{ request('year')==$y ? 'selected' : '' }}>{{ $y }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="unpaid" {{ request('status')==='unpaid' ? 'selected' : '' }}>Belum Bayar</option>
            <option value="paid" {{ request('status')==='paid' ? 'selected' : '' }}>Lunas</option>
            <option value="overdue" {{ request('status')==='overdue' ? 'selected' : '' }}>Jatuh Tempo</option>
        </select>
    </div>
</form>

<div class="card border-0 shadow-sm">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0 small">
    <thead style="background:#1B3D8C;color:#fff;">
        <tr>
            <th>Tagihan</th>
            <th class="d-none d-md-table-cell">Jenis</th>
            <th class="d-none d-md-table-cell">Periode</th>
            <th>Jumlah</th>
            <th>Jatuh Tempo</th>
            <th class="text-center">Status</th>
        </tr>
    </thead>
    <tbody>
    @forelse($tagihan as $t)
    <tr>
        <td>
            <div class="fw-semibold">{{ $t->title }}</div>
            <div class="d-md-none text-muted" style="font-size:.7rem;">{{ $t->typeLabel() }}</div>
        </td>
        <td class="d-none d-md-table-cell text-muted">{{ $t->typeLabel() }}</td>
        <td class="d-none d-md-table-cell text-muted">
            {{ $t->monthLabel() ? $t->monthLabel().' '.$t->year : $t->year }}
        </td>
        <td class="fw-semibold">Rp {{ number_format($t->amount, 0, ',', '.') }}</td>
        <td class="{{ $t->isOverdue() ? 'text-danger fw-semibold' : 'text-muted' }}">
            {{ $t->due_date->format('d/m/Y') }}
        </td>
        <td class="text-center">
            @php
            $statusCfg = match($t->status) {
                'paid'    => ['Lunas', '#16a34a'],
                'overdue' => ['Terlambat', '#dc2626'],
                default   => ['Belum Bayar', '#F97316'],
            };
            @endphp
            <span class="badge" style="background:{{ $statusCfg[1] }};">{{ $statusCfg[0] }}</span>
            @if($t->status === 'paid' && $t->paid_at)
            <div class="text-muted mt-1" style="font-size:.65rem;">{{ $t->paid_at->format('d/m/Y') }}</div>
            @endif
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="6" class="text-center text-muted py-5">
            <i class="bi bi-receipt d-block fs-2 mb-2" style="opacity:.25;"></i>
            Belum ada tagihan untuk {{ $child->name }}.
        </td>
    </tr>
    @endforelse
    </tbody>
</table>
</div>
</div>

@endsection
