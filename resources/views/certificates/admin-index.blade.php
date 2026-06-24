@extends('layouts.app')
@section('title','Kelola Sertifikat')
@section('heading','Kelola Sertifikat')
@section('content')

@if(session('status'))
<div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
    {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row g-4">

{{-- Daftar sertifikat --}}
<div class="col-lg-8">
<div class="card border-0 shadow-sm">
    <div class="card-header d-flex align-items-center justify-content-between" style="background:#1B3D8C;color:#fff;">
        <h6 class="mb-0 fw-bold"><i class="bi bi-award-fill me-2"></i>Semua Sertifikat</h6>
        <span class="badge bg-white text-dark">{{ $certs->total() }}</span>
    </div>

    {{-- Filter --}}
    <div class="card-body py-2 border-bottom">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <select name="course_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Kursus</option>
                    @foreach($courses as $c)
                    <option value="{{ $c->id }}" {{ request('course_id')==$c->id ? 'selected' : '' }}>{{ $c->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-5">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Cari nama siswa..." value="{{ request('search') }}">
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
            </div>
        </form>
    </div>

    <div class="table-responsive">
    <table class="table table-hover align-middle mb-0 small">
        <thead style="background:#f0f4ff;">
            <tr>
                <th>Siswa</th>
                <th class="d-none d-md-table-cell">Kursus</th>
                <th class="d-none d-md-table-cell text-center">Nilai</th>
                <th class="d-none d-md-table-cell">Terbit</th>
                <th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($certs as $cert)
        <tr>
            <td>
                <div class="fw-semibold">{{ $cert->user->name }}</div>
                <div class="text-muted d-md-none" style="font-size:.7rem;">{{ $cert->course?->title ?? '-' }}</div>
            </td>
            <td class="d-none d-md-table-cell text-muted">{{ $cert->course?->title ?? '-' }}</td>
            <td class="d-none d-md-table-cell text-center fw-bold" style="color:#1B3D8C;">
                {{ $cert->final_score !== null ? number_format($cert->final_score,0) : '—' }}
            </td>
            <td class="d-none d-md-table-cell text-muted">{{ $cert->issued_at?->format('d/m/Y') }}</td>
            <td class="text-end">
                @if($cert->verification_code)
                <a href="{{ route('certificates.verify', $cert->verification_code) }}" target="_blank"
                   class="btn btn-xs btn-outline-primary" style="font-size:.7rem;padding:.15rem .4rem;" title="Verifikasi">
                    <i class="bi bi-qr-code"></i>
                </a>
                @endif
                <form method="POST" action="{{ route('admin.certificates.destroy', $cert) }}"
                      class="d-inline" onsubmit="return confirm('Hapus sertifikat ini?')">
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
                <i class="bi bi-award d-block fs-2 mb-2" style="opacity:.25;"></i>
                Belum ada sertifikat.
            </td>
        </tr>
        @endforelse
        </tbody>
    </table>
    </div>
    @if($certs->hasPages())
    <div class="card-footer bg-white">{{ $certs->links() }}</div>
    @endif
</div>
</div>

{{-- Form terbitkan --}}
<div class="col-lg-4">
<div class="card border-0 shadow-sm">
    <div class="card-header" style="background:#F97316;color:#fff;">
        <h6 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i>Terbitkan Sertifikat</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.certificates.issue') }}">@csrf
            <div class="mb-3">
                <label class="form-label fw-semibold small">Kursus</label>
                <select name="course_id" class="form-select form-select-sm" required>
                    <option value="">Pilih Kursus</option>
                    @foreach($courses as $c)
                    <option value="{{ $c->id }}">{{ $c->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Nilai Akhir <span class="text-muted">(opsional)</span></label>
                <input type="number" name="final_score" class="form-control form-control-sm"
                       min="0" max="100" step="0.01" placeholder="mis. 85.50">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Siswa (pilih dari yang enrolled)</label>
                <div style="max-height:200px;overflow-y:auto;border:1px solid #e5e7eb;border-radius:6px;padding:8px;">
                    @foreach($students as $s)
                    <label class="d-flex align-items-center gap-2 py-1" style="cursor:pointer;">
                        <input type="checkbox" name="user_ids[]" value="{{ $s->id }}" class="form-check-input">
                        <span class="small">{{ $s->name }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
            <button class="btn btn-sm w-100" style="background:#F97316;color:#fff;">
                <i class="bi bi-award me-1"></i>Terbitkan Sertifikat
            </button>
        </form>
    </div>
</div>
</div>

</div>
@endsection
