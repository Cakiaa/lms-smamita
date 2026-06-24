@extends('layouts.app')
@section('title','Jurnal Mengajar')
@section('heading','Jurnal Mengajar')
@section('content')

@if(session('status'))
    <div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
        {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small">{{ $journals->total() }} jurnal</span>
    <a href="{{ route('jurnal.create') }}" class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
        <i class="bi bi-plus-lg me-1"></i>Tulis Jurnal
    </a>
</div>

<div class="card border-0 shadow-sm">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0 small">
    <thead style="background:#f0f4ff;">
        <tr>
            <th>Tanggal</th>
            <th>Topik Materi</th>
            <th>Mata Pelajaran</th>
            <th>Kelas</th>
            <th class="text-center">JP</th>
            <th class="text-center">Status</th>
            <th class="text-center">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($journals as $j)
        <tr>
            <td class="text-nowrap">{{ $j->tanggal->format('d/m/Y') }}</td>
            <td>{{ $j->topik_materi }}</td>
            <td>{{ $j->course?->title ?? '-' }}</td>
            <td>{{ $j->classroom?->name ?? '-' }}</td>
            <td class="text-center">{{ $j->jam_pelajaran }}</td>
            <td class="text-center">
                <span class="badge {{ $j->status === 'submitted' ? 'text-bg-success' : 'text-bg-warning' }}">
                    {{ $j->status === 'submitted' ? 'Diajukan' : 'Draft' }}
                </span>
            </td>
            <td class="text-center text-nowrap">
                <a href="{{ route('jurnal.show', $j) }}" class="btn btn-xs btn-outline-secondary me-1" style="font-size:.7rem;padding:.15rem .45rem;"><i class="bi bi-eye"></i></a>
                <a href="{{ route('jurnal.edit', $j) }}" class="btn btn-xs btn-outline-primary me-1" style="font-size:.7rem;padding:.15rem .45rem;"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('jurnal.destroy', $j) }}" class="d-inline" onsubmit="return confirm('Hapus jurnal ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-xs btn-outline-danger" style="font-size:.7rem;padding:.15rem .45rem;"><i class="bi bi-trash"></i></button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada jurnal mengajar.</td></tr>
        @endforelse
    </tbody>
</table>
</div>
@if($journals->hasPages())
<div class="card-footer">{{ $journals->links() }}</div>
@endif
</div>
@endsection
