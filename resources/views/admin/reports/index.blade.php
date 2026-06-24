@extends('layouts.app')
@section('title', 'Laporan')
@section('heading', 'Laporan & Analytics')
@section('content')
@php
    $cards = [
        ['Rata-rata Nilai', $summary['avg_score'], 'bi-graph-up', '#4f46e5'],
        ['Completion Rate', $summary['completion'].'%', 'bi-check2-circle', '#10b981'],
        ['Total Kehadiran', $summary['attendance'], 'bi-person-check', '#f59e0b'],
        ['Pendapatan', 'Rp '.number_format($summary['revenue'],0,',','.'), 'bi-cash-stack', '#ec4899'],
    ];
@endphp
<div class="row g-3 mb-4">
    @foreach ($cards as [$l,$v,$i,$c])
        <div class="col-6 col-lg-3"><div class="card stat-card h-100"><div class="card-body d-flex justify-content-between align-items-center">
            <div><div class="text-muted small">{{ $l }}</div><div class="fs-5 fw-bold">{{ $v }}</div></div>
            <span class="stat-icon" style="background:{{ $c }}"><i class="bi {{ $i }}"></i></span>
        </div></div></div>
    @endforeach
</div>
<div class="row g-3">
    @foreach ([['grades','Laporan Nilai','bi-card-checklist'],['attendance','Laporan Kehadiran','bi-person-check'],['revenue','Laporan Pendapatan','bi-cash-stack']] as [$r,$t,$i])
        <div class="col-md-4"><div class="card h-100"><div class="card-body text-center">
            <i class="bi {{ $i }} fs-1 text-primary"></i>
            <h6 class="fw-bold mt-2">{{ $t }}</h6>
            <div class="d-flex gap-2 justify-content-center mt-3">
                <a href="{{ route('admin.reports.'.$r) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                <a href="{{ route('admin.reports.export', ['type'=>$r,'format'=>'pdf']) }}" class="btn btn-sm btn-outline-danger">PDF</a>
            </div>
        </div></div></div>
    @endforeach
</div>
@endsection
