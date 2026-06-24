@extends('layouts.app')
@section('title','Rapor Siswa')
@section('heading','Rapor Siswa')
@section('content')

<div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2 align-items-center">
        <select name="classroom_id" class="form-select form-select-sm" style="min-width:150px;"
                onchange="this.form.submit()">
            <option value="">Semua Kelas</option>
            @foreach($classrooms as $c)
            <option value="{{ $c->id }}" {{ $selectedClassroom == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
            @endforeach
        </select>
        <input type="text" name="search" value="{{ request('search') }}"
               class="form-control form-control-sm" placeholder="Cari nama/NIS..." style="min-width:160px;">
        <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search me-1"></i>Cari</button>
    </form>
    <div class="small text-muted">{{ $students->total() }} siswa</div>
</div>

<div class="card border-0 shadow-sm">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0 small">
    <thead style="background:#f0f4ff;">
        <tr>
            <th>Siswa</th>
            <th class="d-none d-md-table-cell">NIS</th>
            <th class="d-none d-md-table-cell">Kelas</th>
            <th class="text-center">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($students as $s)
        <tr>
            <td>
                <div class="d-flex align-items-center gap-2">
                    <span class="avatar avatar-sm rounded-circle flex-shrink-0"
                          style="background:#1B3D8C;font-size:.7rem;color:#fff;">
                        {{ $s->initials }}
                    </span>
                    <div>
                        <div class="fw-semibold">{{ $s->name }}</div>
                        <div class="d-md-none text-muted" style="font-size:.7rem;">{{ $s->nis_nip ?? '-' }}</div>
                    </div>
                </div>
            </td>
            <td class="d-none d-md-table-cell text-muted">{{ $s->nis_nip ?? '-' }}</td>
            <td class="d-none d-md-table-cell text-muted">
                {{ $s->classrooms->first()?->name ?? '-' }}
            </td>
            <td class="text-center">
                <div class="d-flex gap-1 justify-content-center flex-wrap">
                    <a href="{{ route('rapor.show', $s) }}" class="btn btn-sm btn-outline-primary" title="Lihat Rapor">
                        <i class="bi bi-eye me-1"></i><span class="d-none d-sm-inline">Lihat</span>
                    </a>
                    <a href="{{ route('rapor.pdf', $s) }}" class="btn btn-sm btn-outline-danger" title="Unduh PDF" target="_blank">
                        <i class="bi bi-file-earmark-pdf me-1"></i><span class="d-none d-sm-inline">PDF</span>
                    </a>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center text-muted py-5">
                <i class="bi bi-person-x d-block fs-2 mb-2" style="opacity:.3;"></i>
                Tidak ada siswa ditemukan.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
@if($students->hasPages())
<div class="card-footer">{{ $students->links() }}</div>
@endif
</div>

@endsection
