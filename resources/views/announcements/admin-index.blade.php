@extends('layouts.app')
@section('title','Kelola Pengumuman')
@section('heading','Kelola Pengumuman')
@section('content')

@if(session('status'))
<div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
    {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
    <div>
        <h5 class="fw-bold mb-0">Daftar Pengumuman</h5>
        <small class="text-muted">{{ $announcements->total() }} pengumuman</small>
    </div>
    <a href="{{ route('announcements.create') }}" class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
        <i class="bi bi-plus-lg me-1"></i>Buat Pengumuman
    </a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-auto">
        <select name="audience" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Semua Target</option>
            @foreach($audiences as $val => $label)
            <option value="{{ $val }}" {{ request('audience')===$val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</form>

<div class="card border-0 shadow-sm">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0 small">
    <thead style="background:#1B3D8C;color:#fff;">
        <tr>
            <th>Judul</th>
            <th class="d-none d-md-table-cell">Target</th>
            <th class="d-none d-md-table-cell text-center">Status</th>
            <th class="d-none d-md-table-cell">Tanggal</th>
            <th class="text-end">Aksi</th>
        </tr>
    </thead>
    <tbody>
    @forelse($announcements as $ann)
    <tr>
        <td>
            <div class="fw-semibold">{{ Str::limit($ann->title, 60) }}</div>
            <div class="d-md-none text-muted" style="font-size:.7rem;">{{ $ann->audienceLabel() }}</div>
        </td>
        <td class="d-none d-md-table-cell text-muted">{{ $ann->audienceLabel() }}</td>
        <td class="d-none d-md-table-cell text-center">
            @if($ann->is_published)
            <span class="badge" style="background:#16a34a;">Aktif</span>
            @else
            <span class="badge text-bg-secondary">Draft</span>
            @endif
        </td>
        <td class="d-none d-md-table-cell text-muted">{{ $ann->created_at->format('d/m/Y') }}</td>
        <td class="text-end">
            <a href="{{ route('announcements.edit', $ann) }}"
               class="btn btn-xs btn-outline-secondary" style="font-size:.7rem;padding:.15rem .4rem;">
                <i class="bi bi-pencil"></i>
            </a>
            <form method="POST" action="{{ route('announcements.destroy', $ann) }}"
                  class="d-inline" onsubmit="return confirm('Hapus pengumuman ini?')">
                @csrf @method('DELETE')
                <button class="btn btn-xs btn-outline-danger" style="font-size:.7rem;padding:.15rem .4rem;">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="5" class="text-center text-muted py-5">
            <i class="bi bi-megaphone d-block fs-2 mb-2" style="opacity:.25;"></i>
            Belum ada pengumuman.
        </td>
    </tr>
    @endforelse
    </tbody>
</table>
</div>
@if($announcements->hasPages())
<div class="card-footer bg-white">{{ $announcements->links() }}</div>
@endif
</div>

@endsection
