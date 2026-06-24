@extends('layouts.app')
@section('title','Catatan Perkembangan Siswa')
@section('heading','Catatan Perkembangan Siswa')
@section('content')

@if(session('status'))
    <div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
        {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Filter + Tombol Tambah --}}
<div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" name="search" value="{{ request('search') }}"
               class="form-control form-control-sm" placeholder="Cari nama / NIS..." style="width:180px;">
        <select name="category" class="form-select form-select-sm" style="width:160px;">
            <option value="">Semua Kategori</option>
            @foreach($categories as $key => $label)
                <option value="{{ $key }}" {{ request('category') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-search me-1"></i>Filter
        </button>
        @if(request()->hasAny(['search','category']))
            <a href="{{ route('student-notes.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        @endif
    </form>

    <a href="{{ route('student-notes.create') }}" class="btn btn-sm"
       style="background:#1B3D8C;color:#fff;">
        <i class="bi bi-plus-lg me-1"></i>Tambah Catatan
    </a>
</div>

<div class="card border-0 shadow-sm">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0 small">
    <thead style="background:#f0f4ff;">
        <tr>
            <th style="width:120px;">Tanggal</th>
            <th>Siswa</th>
            <th style="width:130px;">Kategori</th>
            <th>Judul Catatan</th>
            <th style="width:80px;" class="text-center">Privat</th>
            <th style="width:100px;" class="text-center">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($notes as $note)
        <tr>
            <td class="text-nowrap">{{ $note->happened_at->format('d/m/Y') }}</td>
            <td>
                <div class="fw-semibold">{{ $note->student->name }}</div>
                <div class="text-muted" style="font-size:.7rem;">{{ $note->student->nis_nip ?? '-' }}</div>
            </td>
            <td>
                <span class="badge" style="background:{{ \App\Models\StudentNote::$categoryColors[$note->category] ?? '#6b7280' }};">
                    {{ $note->categoryLabel() }}
                </span>
            </td>
            <td>{{ $note->title }}</td>
            <td class="text-center">
                @if($note->is_private)
                    <span class="text-danger"><i class="bi bi-lock-fill" title="Hanya guru/admin"></i></span>
                @else
                    <span class="text-success"><i class="bi bi-unlock" title="Siswa bisa lihat"></i></span>
                @endif
            </td>
            <td class="text-center text-nowrap">
                <a href="{{ route('student-notes.show', $note) }}"
                   class="btn btn-xs btn-outline-secondary me-1"
                   style="font-size:.7rem;padding:.15rem .45rem;" title="Detail">
                    <i class="bi bi-eye"></i>
                </a>
                <a href="{{ route('student-notes.edit', $note) }}"
                   class="btn btn-xs btn-outline-primary me-1"
                   style="font-size:.7rem;padding:.15rem .45rem;" title="Edit">
                    <i class="bi bi-pencil"></i>
                </a>
                <form method="POST" action="{{ route('student-notes.destroy', $note) }}"
                      class="d-inline" onsubmit="return confirm('Hapus catatan ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-xs btn-outline-danger"
                            style="font-size:.7rem;padding:.15rem .45rem;" title="Hapus">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center text-muted py-4">
                <i class="bi bi-journal-x fs-3 d-block mb-2"></i>
                Belum ada catatan perkembangan.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
@if($notes->hasPages())
<div class="card-footer">{{ $notes->links() }}</div>
@endif
</div>

@endsection
