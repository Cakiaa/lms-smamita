@extends('layouts.app')
@section('title','Progres Mengaji Saya')
@section('heading','Progres Mengaji Saya')
@section('content')

{{-- Kartu ringkasan per kategori --}}
<div class="row g-3 mb-4">
    @foreach(\App\Models\QuranProgress::$categories as $key => $label)
    @php
        $last  = $latest->get($key);
        $color = \App\Models\QuranProgress::$categoryColors[$key];
        $icon  = \App\Models\QuranProgress::$categoryIcons[$key];
    @endphp
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100" style="border-left:4px solid {{ $color }} !important;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi {{ $icon }}" style="font-size:1.3rem;color:{{ $color }};"></i>
                    <span class="fw-bold" style="color:{{ $color }};">{{ $label }}</span>
                </div>
                @if($last)
                    <div class="fw-semibold small mb-1">{{ $last->pencapaian }}</div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge" style="background:{{ $last->predikatColor() }};">
                            {{ $last->nilai }} — {{ $last->predikat() }}
                        </span>
                        <span class="text-muted" style="font-size:.7rem;">
                            {{ $last->tanggal->translatedFormat('d M Y') }}
                        </span>
                    </div>
                @else
                    <div class="text-muted small">Belum ada catatan.</div>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Filter kategori --}}
<form method="GET" class="d-flex gap-2 align-items-center mb-3">
    <select name="category" class="form-select form-select-sm" style="width:180px;"
            onchange="this.form.submit()">
        <option value="">Semua Kategori</option>
        @foreach(\App\Models\QuranProgress::$categories as $k => $v)
            <option value="{{ $k }}" {{ request('category') === $k ? 'selected' : '' }}>{{ $v }}</option>
        @endforeach
    </select>
    @if(request('category'))
        <a href="{{ route('mengaji.mine') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
    @endif
</form>

{{-- Riwayat --}}
<div class="card border-0 shadow-sm">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0 small">
    <thead style="background:#f0f4ff;">
        <tr>
            <th style="width:100px;">Tanggal</th>
            <th class="text-center">Kategori</th>
            <th>Pencapaian</th>
            <th class="text-center" style="width:70px;">Nilai</th>
            <th class="text-center">Predikat</th>
            <th>Catatan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($records as $r)
        <tr>
            <td class="text-muted text-nowrap">{{ $r->tanggal->format('d/m/Y') }}</td>
            <td class="text-center">
                <span class="badge" style="background:{{ $r->categoryColor() }};">
                    <i class="bi {{ $r->categoryIcon() }} me-1"></i>{{ $r->categoryLabel() }}
                </span>
            </td>
            <td class="fw-semibold">{{ $r->pencapaian }}</td>
            <td class="text-center fw-bold" style="color:{{ $r->predikatColor() }};">{{ $r->nilai }}</td>
            <td class="text-center">
                <span class="badge" style="background:{{ $r->predikatColor() }};">{{ $r->predikat() }}</span>
            </td>
            <td class="text-muted">{{ $r->keterangan ?? '-' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center text-muted py-5">
                <i class="bi bi-book fs-2 d-block mb-2" style="opacity:.3;"></i>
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
