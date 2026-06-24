@extends('layouts.app')
@section('title','Prestasi Siswa')
@section('heading','Prestasi Siswa')
@section('content')

@if(session('status'))
    <div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
        {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2 align-items-center">
        @if($isWriter)
        <input type="text" name="search" value="{{ request('search') }}"
               class="form-control form-control-sm" placeholder="Cari nama siswa..." style="width:170px;">
        @endif
        <select name="category" class="form-select form-select-sm" style="width:155px;">
            <option value="">Semua Kategori</option>
            @foreach($categories as $k => $v)
                <option value="{{ $k }}" {{ request('category') === $k ? 'selected' : '' }}>{{ $v }}</option>
            @endforeach
        </select>
        <select name="level" class="form-select form-select-sm" style="width:175px;">
            <option value="">Semua Tingkat</option>
            @foreach($levels as $k => $v)
                <option value="{{ $k }}" {{ request('level') === $k ? 'selected' : '' }}>{{ $v }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-search me-1"></i>Filter
        </button>
        @if(request()->hasAny(['search','category','level']))
            <a href="{{ route('prestasi.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        @endif
    </form>

    @if($isWriter)
    <a href="{{ route('prestasi.create') }}" class="btn btn-sm"
       style="background:#1B3D8C;color:#fff;">
        <i class="bi bi-plus-lg me-1"></i>Tambah Prestasi
    </a>
    @endif
</div>

<div class="card border-0 shadow-sm">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0 small">
    <thead style="background:#f0f4ff;">
        <tr>
            @if($isWriter)<th>Siswa</th>@endif
            <th>Prestasi / Lomba</th>
            <th class="text-center d-none d-md-table-cell">Kategori</th>
            <th class="text-center d-none d-lg-table-cell">Tingkat</th>
            <th class="d-none d-md-table-cell" style="width:90px;">Peringkat</th>
            <th style="width:90px;">Tanggal</th>
            <th class="text-center" style="width:80px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($prestasis as $p)
        <tr>
            @if($isWriter)
            <td>
                <div class="fw-semibold">{{ $p->student->name }}</div>
                <div class="text-muted" style="font-size:.7rem;">{{ $p->student->nis_nip ?? '-' }}</div>
            </td>
            @endif
            <td>
                <div class="fw-semibold">{{ $p->title }}</div>
                @if($p->organizer)
                <div class="text-muted" style="font-size:.72rem;">{{ $p->organizer }}</div>
                @endif
                {{-- Mobile: show category + level inline --}}
                <div class="d-md-none mt-1 d-flex gap-1 flex-wrap">
                    <span class="badge" style="background:{{ $p->categoryColor() }};font-size:.65rem;">
                        {{ $p->categoryLabel() }}
                    </span>
                    @if($p->peringkat)
                    <span class="badge text-bg-light border" style="font-size:.65rem;color:#F97316!important;">{{ $p->peringkat }}</span>
                    @endif
                </div>
            </td>
            <td class="text-center d-none d-md-table-cell">
                <span class="badge" style="background:{{ $p->categoryColor() }};">
                    {{ $p->categoryLabel() }}
                </span>
            </td>
            <td class="text-center d-none d-lg-table-cell">
                <span class="badge {{ \App\Models\Prestasi::$levelBadge[$p->level] ?? 'text-bg-secondary' }}">
                    {{ $p->levelLabel() }}
                </span>
            </td>
            <td class="fw-semibold d-none d-md-table-cell" style="color:#F97316;">{{ $p->peringkat ?? '-' }}</td>
            <td class="text-nowrap text-muted">{{ $p->event_date->format('d/m/Y') }}</td>
            <td class="text-center text-nowrap">
                <a href="{{ route('prestasi.show', $p) }}"
                   class="btn btn-xs btn-outline-secondary me-1"
                   style="font-size:.7rem;padding:.15rem .45rem;">
                    <i class="bi bi-eye"></i>
                </a>
                @if($isWriter)
                <a href="{{ route('prestasi.edit', $p) }}"
                   class="btn btn-xs btn-outline-primary me-1"
                   style="font-size:.7rem;padding:.15rem .45rem;">
                    <i class="bi bi-pencil"></i>
                </a>
                <form method="POST" action="{{ route('prestasi.destroy', $p) }}"
                      class="d-inline" onsubmit="return confirm('Hapus prestasi ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-xs btn-outline-danger"
                            style="font-size:.7rem;padding:.15rem .45rem;">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="{{ $isWriter ? 7 : 6 }}" class="text-center text-muted py-5">
                <i class="bi bi-trophy fs-2 d-block mb-2" style="opacity:.3;"></i>
                Belum ada data prestasi.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
@if($prestasis->hasPages())
<div class="card-footer">{{ $prestasis->links() }}</div>
@endif
</div>

@endsection
