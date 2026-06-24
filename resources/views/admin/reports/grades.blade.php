@extends('layouts.app')
@section('title','Laporan Nilai')@section('heading','Laporan Nilai')
@section('content')
<div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
<thead class="table-light"><tr><th>Siswa</th><th>Kuis</th><th>Nilai</th><th>Tanggal</th></tr></thead><tbody>
@forelse ($rows as $r)<tr><td class="small fw-semibold">{{ $r->user?->name }}</td><td class="small">{{ $r->quiz?->title }}</td>
<td><span class="badge text-bg-{{ $r->score >= 60 ? 'success':'danger' }}">{{ $r->score }}</span></td>
<td class="small text-muted">{{ $r->submitted_at?->format('d M Y') }}</td></tr>
@empty <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data.</td></tr>@endforelse
</tbody></table></div></div><div class="mt-3">{{ $rows->links() }}</div>
@endsection
