@extends('layouts.app')
@section('title', 'Tagihan Sekolah')
@section('heading', 'Tagihan Sekolah')
@section('content')

@php
    $statusColor = ['unpaid'=>'warning','overdue'=>'danger','paid'=>'success'];
    $statusLabel = ['unpaid'=>'Belum Lunas','overdue'=>'Jatuh Tempo','paid'=>'Lunas'];
    $typeLabels  = \App\Models\SchoolBill::$types;
@endphp

@if(session('status'))
<div class="alert alert-success alert-dismissible fade show small py-2">
    {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Summary cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="text-muted small mb-1">Total Tagihan</div>
                <div class="fw-bold fs-5" style="color:#1B3D8C;">Rp {{ number_format($summary['total'],0,',','.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="text-muted small mb-1">Belum Lunas</div>
                <div class="fw-bold fs-5 text-warning">Rp {{ number_format($summary['unpaid'],0,',','.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="text-muted small mb-1">Sudah Lunas</div>
                <div class="fw-bold fs-5 text-success">Rp {{ number_format($summary['paid'],0,',','.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center {{ $summary['overdue'] ? 'border-danger' : '' }}">
            <div class="card-body py-3">
                <div class="text-muted small mb-1">Jatuh Tempo</div>
                <div class="fw-bold fs-5 {{ $summary['overdue'] ? 'text-danger' : 'text-muted' }}">
                    {{ $summary['overdue'] }} tagihan
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('tagihan.index') }}"
       class="btn btn-sm {{ !request('status') && !request('type') ? 'btn-secondary' : 'btn-outline-secondary' }}">
        Semua
    </a>
    <a href="{{ route('tagihan.index', ['status'=>'unpaid']) }}"
       class="btn btn-sm {{ request('status')==='unpaid' ? 'btn-warning' : 'btn-outline-warning' }}">
        Belum Lunas
    </a>
    <a href="{{ route('tagihan.index', ['status'=>'overdue']) }}"
       class="btn btn-sm {{ request('status')==='overdue' ? 'btn-danger' : 'btn-outline-danger' }}">
        Jatuh Tempo
    </a>
    <a href="{{ route('tagihan.index', ['status'=>'paid']) }}"
       class="btn btn-sm {{ request('status')==='paid' ? 'btn-success' : 'btn-outline-success' }}">
        Lunas
    </a>
</div>

@if($bills->isEmpty())
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-receipt fs-1 d-block mb-2" style="opacity:.2;color:#1B3D8C;"></i>
        Tidak ada tagihan.
    </div>
</div>
@else
<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter table-hover mb-0">
            <thead>
                <tr>
                    <th>Tagihan</th>
                    <th class="text-center">Jenis</th>
                    <th class="text-center">Periode</th>
                    <th class="text-end">Jumlah</th>
                    <th class="text-center">Jatuh Tempo</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Tanggal Lunas</th>
                </tr>
            </thead>
            <tbody>
            @foreach($bills as $bill)
            <tr class="{{ $bill->status === 'overdue' ? 'table-danger' : ($bill->status === 'paid' ? 'table-success bg-opacity-25' : '') }}">
                <td>
                    <div class="fw-semibold small">{{ $bill->title }}</div>
                    @if($bill->note)
                    <div class="text-muted" style="font-size:.75rem;">{{ $bill->note }}</div>
                    @endif
                </td>
                <td class="text-center">
                    <span class="badge bg-light border text-dark" style="font-size:.7rem;">{{ $bill->typeLabel() }}</span>
                </td>
                <td class="text-center small text-muted">
                    @if($bill->month)
                        {{ $bill->monthLabel() }} {{ $bill->year }}
                    @else
                        {{ $bill->year }}
                    @endif
                </td>
                <td class="text-end fw-semibold">Rp {{ number_format($bill->amount,0,',','.') }}</td>
                <td class="text-center small {{ $bill->status === 'overdue' ? 'text-danger fw-semibold' : 'text-muted' }}">
                    {{ $bill->due_date->translatedFormat('d M Y') }}
                </td>
                <td class="text-center">
                    <span class="badge rounded-pill bg-{{ $statusColor[$bill->status] }}-lt text-{{ $statusColor[$bill->status] }}">
                        @if($bill->status === 'overdue')<i class="bi bi-exclamation-triangle me-1"></i>@endif
                        {{ $statusLabel[$bill->status] }}
                    </span>
                </td>
                <td class="text-center small text-muted">
                    {{ $bill->paid_at?->translatedFormat('d M Y') ?? '—' }}
                    @if($bill->payment_method)
                    <div style="font-size:.7rem;">{{ ucfirst($bill->payment_method) }}</div>
                    @endif
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

@if($bills->hasPages())
<div class="mt-3">{{ $bills->links() }}</div>
@endif
@endif

@endsection
