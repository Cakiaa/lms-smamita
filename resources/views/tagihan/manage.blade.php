@extends('layouts.app')
@section('title', 'Kelola Tagihan Sekolah')
@section('heading', 'Kelola Tagihan Sekolah')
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

{{-- Header --}}
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
    <div>
        <h5 class="fw-bold mb-0">Tagihan Sekolah</h5>
        <div class="small text-muted">Kelola tagihan SPP dan biaya sekolah siswa.</div>
    </div>
    <a href="{{ route('tagihan.create') }}" class="btn fw-semibold" style="background:#1B3D8C;color:#fff;">
        <i class="bi bi-plus-lg me-1"></i>Buat Tagihan
    </a>
</div>

{{-- Filter bar --}}
<form method="GET" action="{{ route('tagihan.manage') }}" class="card mb-4">
    <div class="card-body py-2">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Cari nama / NIS siswa…"
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach($statusLabel as $val => $lbl)
                    <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    @foreach($typeLabels as $val => $lbl)
                    <option value="{{ $val }}" {{ request('type') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="year" class="form-select form-select-sm">
                    <option value="">Semua Tahun</option>
                    @foreach($years as $y)
                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-fill">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                <a href="{{ route('tagihan.manage') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </div>
    </div>
</form>

@if($bills->isEmpty())
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-receipt fs-1 d-block mb-2" style="opacity:.2;color:#1B3D8C;"></i>
        Tidak ada tagihan ditemukan.
    </div>
</div>
@else
<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter table-hover mb-0 small">
            <thead>
                <tr>
                    <th>Siswa</th>
                    <th>Tagihan</th>
                    <th class="text-center">Jenis</th>
                    <th class="text-center">Periode</th>
                    <th class="text-end">Jumlah</th>
                    <th class="text-center">Jatuh Tempo</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($bills as $bill)
            <tr>
                <td>
                    <div class="fw-semibold">{{ $bill->student->name }}</div>
                    @if($bill->student->nis_nip)
                    <div class="text-muted" style="font-size:.7rem;">NIS: {{ $bill->student->nis_nip }}</div>
                    @endif
                </td>
                <td>
                    <div>{{ $bill->title }}</div>
                    @if($bill->note)
                    <div class="text-muted" style="font-size:.7rem;">{{ Str::limit($bill->note, 50) }}</div>
                    @endif
                </td>
                <td class="text-center">
                    <span class="badge bg-light border text-dark" style="font-size:.65rem;">{{ $bill->typeLabel() }}</span>
                </td>
                <td class="text-center text-muted">
                    {{ $bill->monthLabel() ? $bill->monthLabel().' '.$bill->year : $bill->year }}
                </td>
                <td class="text-end fw-semibold">Rp {{ number_format($bill->amount,0,',','.') }}</td>
                <td class="text-center {{ $bill->status === 'overdue' ? 'text-danger fw-semibold' : 'text-muted' }}">
                    {{ $bill->due_date->translatedFormat('d M Y') }}
                </td>
                <td class="text-center">
                    <span class="badge rounded-pill bg-{{ $statusColor[$bill->status] }}-lt text-{{ $statusColor[$bill->status] }}" style="font-size:.65rem;">
                        {{ $statusLabel[$bill->status] }}
                    </span>
                    @if($bill->paid_at)
                    <div class="text-muted" style="font-size:.65rem;">{{ $bill->paid_at->format('d/m/Y') }}</div>
                    @endif
                </td>
                <td class="text-end">
                    <div class="d-flex gap-1 justify-content-end">
                        @if($bill->status !== 'paid')
                        {{-- Tandai Lunas --}}
                        <button type="button" class="btn btn-sm btn-success" title="Tandai Lunas"
                                data-bs-toggle="modal" data-bs-target="#modalLunas{{ $bill->id }}">
                            <i class="bi bi-check-lg"></i>
                        </button>
                        @else
                        {{-- Batal Lunas --}}
                        <form method="POST" action="{{ route('tagihan.markUnpaid', $bill) }}"
                              onsubmit="return confirm('Batalkan status lunas tagihan ini?')">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-warning" title="Batal Lunas">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </button>
                        </form>
                        @endif
                        <a href="{{ route('tagihan.edit', $bill) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('tagihan.destroy', $bill) }}"
                              onsubmit="return confirm('Hapus tagihan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>

            {{-- Modal Tandai Lunas --}}
            @if($bill->status !== 'paid')
            <div class="modal fade" id="modalLunas{{ $bill->id }}" tabindex="-1">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content">
                        <form method="POST" action="{{ route('tagihan.markPaid', $bill) }}">
                            @csrf @method('PATCH')
                            <div class="modal-header py-2">
                                <h6 class="modal-title fw-semibold">Tandai Lunas</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="small text-muted mb-3">
                                    <strong>{{ $bill->student->name }}</strong><br>
                                    {{ $bill->title }} — Rp {{ number_format($bill->amount,0,',','.') }}
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Metode Pembayaran</label>
                                    <select name="payment_method" class="form-select form-select-sm">
                                        <option value="tunai">Tunai</option>
                                        <option value="transfer">Transfer Bank</option>
                                        <option value="qris">QRIS</option>
                                        <option value="lainnya">Lainnya</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="form-label small fw-semibold">Tanggal Bayar</label>
                                    <input type="date" name="paid_at" class="form-control form-control-sm"
                                           value="{{ now()->format('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="modal-footer py-2">
                                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="bi bi-check-lg me-1"></i>Konfirmasi Lunas
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif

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
