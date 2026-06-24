@extends('layouts.app')
@section('title','Progres Mengaji Siswa')
@section('heading','Progres Mengaji Siswa')
@section('content')

@if(session('status'))
    <div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
        {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Kartu kategori filter --}}
<div class="row g-3 mb-4">
    @foreach($categories as $key => $label)
    @php
        $color  = \App\Models\QuranProgress::$categoryColors[$key];
        $icon   = \App\Models\QuranProgress::$categoryIcons[$key];
        $active = $category === $key;
        $total  = $categoryTotals[$key] ?? 0;
    @endphp
    <div class="col-4">
        <a href="{{ route('mengaji.index', ['category' => $active ? '' : $key] + request()->except('category','page')) }}"
           class="text-decoration-none">
            <div class="card border-0 shadow-sm {{ $active ? '' : 'opacity-75' }}"
                 style="{{ $active ? "background:$color;" : 'background:#fff;border:2px solid '.$color.'!important;' }}">
                <div class="card-body py-3 d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:44px;height:44px;background:{{ $active ? 'rgba(255,255,255,.2)' : $color.'22' }};">
                        <i class="bi {{ $icon }}"
                           style="font-size:1.2rem;color:{{ $active ? '#fff' : $color }};"></i>
                    </div>
                    <div>
                        <div class="fw-bold" style="color:{{ $active ? '#fff' : $color }};">{{ $label }}</div>
                        <div class="small" style="color:{{ $active ? 'rgba(255,255,255,.8)' : '#6b7280' }};">
                            {{ $total }} siswa tercatat
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    @endforeach
</div>

{{-- Filter + Tambah --}}
<div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
    <form method="GET" class="d-flex gap-2 align-items-center">
        @if($category)<input type="hidden" name="category" value="{{ $category }}">@endif
        <input type="text" name="search" value="{{ request('search') }}"
               class="form-control form-control-sm" placeholder="Cari nama / NIS..." style="width:200px;">
        <button type="submit" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-search me-1"></i>Cari
        </button>
        @if(request('search'))
            <a href="{{ route('mengaji.index', $category ? ['category' => $category] : []) }}"
               class="btn btn-sm btn-outline-secondary">Reset</a>
        @endif
    </form>
    <a href="{{ route('mengaji.create') }}" class="btn btn-sm"
       style="background:#1B3D8C;color:#fff;">
        <i class="bi bi-plus-lg me-1"></i>Tambah Catatan
    </a>
</div>

<div class="card border-0 shadow-sm">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0 small">
    <thead style="background:#f0f4ff;">
        <tr>
            <th>Siswa</th>
            <th class="text-center">Kategori</th>
            <th>Pencapaian Terakhir</th>
            <th class="text-center">Nilai</th>
            <th class="text-center">Predikat</th>
            <th class="text-center">Tanggal</th>
            <th class="text-center">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($progress as $p)
        <tr>
            <td>
                <div class="d-flex align-items-center gap-2">
                    <span class="avatar avatar-sm flex-shrink-0"
                          style="background:{{ $p->categoryColor() }};font-size:.75rem;width:32px;height:32px;">
                        {{ $p->student->initials }}
                    </span>
                    <div>
                        <div class="fw-semibold">{{ $p->student->name }}</div>
                        <div class="text-muted" style="font-size:.7rem;">{{ $p->student->nis_nip ?? '-' }}</div>
                    </div>
                </div>
            </td>
            <td class="text-center">
                <span class="badge" style="background:{{ $p->categoryColor() }};">
                    <i class="bi {{ $p->categoryIcon() }} me-1"></i>{{ $p->categoryLabel() }}
                </span>
            </td>
            <td>{{ $p->pencapaian }}</td>
            <td class="text-center fw-bold" style="color:{{ $p->predikatColor() }};">
                {{ $p->nilai }}
            </td>
            <td class="text-center">
                <span class="badge" style="background:{{ $p->predikatColor() }};">
                    {{ $p->predikat() }}
                </span>
            </td>
            <td class="text-center text-muted text-nowrap">
                {{ $p->tanggal->format('d/m/Y') }}
            </td>
            <td class="text-center">
                <a href="{{ route('mengaji.history', $p->student) }}"
                   class="btn btn-xs btn-outline-primary"
                   style="font-size:.7rem;padding:.15rem .5rem;" title="Lihat Riwayat">
                    <i class="bi bi-clock-history me-1"></i>Riwayat
                </a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center text-muted py-5">
                <i class="bi bi-book fs-2 d-block mb-2" style="opacity:.3;"></i>
                Belum ada data progres mengaji.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
@if($progress->hasPages())
<div class="card-footer">{{ $progress->links() }}</div>
@endif
</div>

@endsection
