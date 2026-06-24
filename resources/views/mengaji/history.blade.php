@extends('layouts.app')
@section('title','Riwayat Mengaji — '.$student->name)
@section('heading','Riwayat Mengaji Siswa')
@section('content')

@if(session('status'))
    <div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
        {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Profil siswa --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3 justify-content-between flex-wrap">
            <div class="d-flex align-items-center gap-3">
                <span class="avatar flex-shrink-0"
                      style="background:#1B3D8C;font-size:1.1rem;width:52px;height:52px;">
                    {{ $student->initials }}
                </span>
                <div>
                    <h5 class="fw-bold mb-0">{{ $student->name }}</h5>
                    <div class="text-muted small">NIS: {{ $student->nis_nip ?? '-' }}</div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('mengaji.create', ['student_id' => $student->id, 'redirect_to' => 'history']) }}"
                   class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Catatan
                </a>
                <a href="{{ route('mengaji.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Semua Siswa
                </a>
            </div>
        </div>

        {{-- Ringkasan kategori --}}
        @php
            $latestPerCat = $records->getCollection()->groupBy('category');
        @endphp
        <div class="row g-2 mt-3">
            @foreach(\App\Models\QuranProgress::$categories as $key => $label)
            @php
                $latest = $latestPerCat->get($key)?->sortByDesc('tanggal')->first();
                $color  = \App\Models\QuranProgress::$categoryColors[$key];
                $icon   = \App\Models\QuranProgress::$categoryIcons[$key];
            @endphp
            <div class="col-4">
                <div class="rounded-3 p-3 border" style="{{ $latest ? "border-color:$color!important;" : '' }}">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi {{ $icon }}" style="color:{{ $color }};font-size:1rem;"></i>
                        <span class="small fw-semibold" style="color:{{ $color }};">{{ $label }}</span>
                    </div>
                    @if($latest)
                        <div class="small fw-semibold text-truncate">{{ $latest->pencapaian }}</div>
                        <div class="d-flex align-items-center gap-2 mt-1">
                            <span class="badge" style="background:{{ $latest->predikatColor() }};">{{ $latest->predikat() }}</span>
                            <span class="text-muted" style="font-size:.7rem;">{{ $latest->tanggal->format('d/m/Y') }}</span>
                        </div>
                    @else
                        <div class="text-muted small">Belum ada catatan</div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Filter + Tabel riwayat --}}
<div class="d-flex gap-2 align-items-center mb-3">
    <form method="GET" class="d-flex gap-2 align-items-center">
        <select name="category" class="form-select form-select-sm" style="width:170px;"
                onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            @foreach($categories as $k => $v)
                <option value="{{ $k }}" {{ request('category') === $k ? 'selected' : '' }}>{{ $v }}</option>
            @endforeach
        </select>
        @if(request('category'))
            <a href="{{ route('mengaji.history', $student) }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        @endif
    </form>
</div>

<div class="card border-0 shadow-sm">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0 small">
    <thead style="background:#f0f4ff;">
        <tr>
            <th style="width:100px;">Tanggal</th>
            <th class="text-center" style="width:120px;">Kategori</th>
            <th>Pencapaian</th>
            <th class="text-center" style="width:70px;">Nilai</th>
            <th class="text-center" style="width:100px;">Predikat</th>
            <th>Catatan</th>
            <th class="text-center" style="width:80px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($records as $r)
        <tr>
            <td class="text-nowrap text-muted">{{ $r->tanggal->format('d/m/Y') }}</td>
            <td class="text-center">
                <span class="badge" style="background:{{ $r->categoryColor() }};">
                    {{ $r->categoryLabel() }}
                </span>
            </td>
            <td class="fw-semibold">{{ $r->pencapaian }}</td>
            <td class="text-center fw-bold" style="color:{{ $r->predikatColor() }};">{{ $r->nilai }}</td>
            <td class="text-center">
                <span class="badge" style="background:{{ $r->predikatColor() }};">{{ $r->predikat() }}</span>
            </td>
            <td class="text-muted">{{ $r->keterangan ?? '-' }}</td>
            <td class="text-center text-nowrap">
                <a href="{{ route('mengaji.edit', $r) }}"
                   class="btn btn-xs btn-outline-primary me-1"
                   style="font-size:.7rem;padding:.15rem .4rem;">
                    <i class="bi bi-pencil"></i>
                </a>
                <form method="POST" action="{{ route('mengaji.destroy', $r) }}"
                      class="d-inline" onsubmit="return confirm('Hapus catatan ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-xs btn-outline-danger"
                            style="font-size:.7rem;padding:.15rem .4rem;">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center text-muted py-4">
                Belum ada catatan progres mengaji.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
@if($records->hasPages())
<div class="card-footer">{{ $records->links() }}</div>
@endif
</div>

@endsection
