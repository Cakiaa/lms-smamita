@extends('layouts.app')
@section('title','Laporan Kehadiran')@section('heading','Laporan Kehadiran')
@section('content')
<div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
<thead class="table-light"><tr><th>Siswa</th><th>Sesi</th><th>Status</th><th>Waktu</th></tr></thead><tbody>
@forelse ($rows as $r)<tr><td class="small fw-semibold">{{ $r->user?->name }}</td><td class="small">{{ $r->session?->title }}</td>
<td><span class="badge text-bg-secondary">{{ $r->status }}</span></td><td class="small text-muted">{{ $r->checked_in_at?->format('d M Y H:i') }}</td></tr>
@empty <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data.</td></tr>@endforelse
</tbody></table></div></div><div class="mt-3">{{ $rows->links() }}</div>
@endsection
