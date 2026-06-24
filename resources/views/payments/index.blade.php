@extends('layouts.app')
@section('title','Pembayaran')
@section('content')

@php $isAdmin = auth()->user()->hasRole([\App\Models\User::SUPER_ADMIN, \App\Models\User::ADMIN]); @endphp

<h5 class="fw-bold mb-4">Riwayat Pembayaran</h5>

@if(session('status'))
    <div class="alert alert-success py-2 small alert-dismissible fade show">
        {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 small">
                <thead style="background:rgba(27,61,140,.05);">
                    <tr>
                        <th class="ps-4 py-3">No. Invoice</th>
                        @if($isAdmin)<th>Siswa</th>@endif
                        <th>Kursus</th>
                        <th>Total</th>
                        <th>Gateway</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($invoices as $inv)
                    @php
                        $pay    = $inv->payments->first();
                        $status = $inv->status;
                        $badge  = match($status) {
                            'paid'     => 'success',
                            'unpaid'   => 'warning',
                            'expired'  => 'secondary',
                            'refunded' => 'info',
                            default    => 'secondary',
                        };
                        $label = match($status) {
                            'paid'     => 'Lunas',
                            'unpaid'   => 'Belum Bayar',
                            'expired'  => 'Kadaluarsa',
                            'refunded' => 'Refund',
                            default    => ucfirst($status),
                        };
                    @endphp
                    <tr>
                        <td class="ps-4 py-3 fw-semibold" style="color:#1B3D8C;">{{ $inv->invoice_number }}</td>
                        @if($isAdmin)<td>{{ $inv->user->name }}</td>@endif
                        <td>{{ $inv->course?->title ?? '–' }}</td>
                        <td>Rp {{ number_format($inv->total, 0, ',', '.') }}</td>
                        <td>
                            @if($pay)
                                <span class="badge text-bg-light text-uppercase">{{ $pay->gateway }}</span>
                            @else –
                            @endif
                        </td>
                        <td><span class="badge text-bg-{{ $badge }}">{{ $label }}</span></td>
                        <td class="text-muted">{{ $inv->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="{{ $isAdmin ? 7 : 6 }}" class="text-center py-5 text-muted">
                        Belum ada transaksi.
                    </td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($invoices->hasPages())
    <div class="mt-3">{{ $invoices->links() }}</div>
@endif
@endsection
