@extends('layouts.app')
@section('title','Laporan Pendapatan')@section('heading','Laporan Pendapatan')
@section('content')
<div class="alert alert-success">Total pendapatan: <b>Rp {{ number_format($total,0,',','.') }}</b></div>
<div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
<thead class="table-light"><tr><th>User</th><th>Gateway</th><th>Jumlah</th><th>Tanggal</th></tr></thead><tbody>
@forelse ($rows as $r)<tr><td class="small fw-semibold">{{ $r->user?->name }}</td><td class="small text-uppercase">{{ $r->gateway }}</td>
<td>Rp {{ number_format($r->amount,0,',','.') }}</td><td class="small text-muted">{{ $r->paid_at?->format('d M Y') }}</td></tr>
@empty <tr><td colspan="4" class="text-center text-muted py-3">Belum ada transaksi.</td></tr>@endforelse
</tbody></table></div></div><div class="mt-3">{{ $rows->links() }}</div>
@endsection
