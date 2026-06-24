@extends('layouts.app')
@section('title','Detail Supervisi Guru')
@section('heading','Hasil Supervisi Guru')
@section('content')

@if(session('status'))
    <div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
        {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="d-flex justify-content-end gap-2 mb-3">
    @if(auth()->user()->hasRole([\App\Models\User::SUPER_ADMIN, \App\Models\User::ADMIN]))
    <a href="{{ route('supervisions.edit', $supervision) }}"
       class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
        <i class="bi bi-pencil me-1"></i>Edit
    </a>
    @endif
    <button onclick="window.print()" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-printer me-1"></i>Cetak
    </button>
    <a href="{{ route('supervisions.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

{{-- ── Header Identitas ────────────────────────────────────────────────── --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-4">
        <div class="row g-3 align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="avatar avatar-lg flex-shrink-0"
                          style="background:#1B3D8C;font-size:1.3rem;width:56px;height:56px;">
                        {{ $supervision->supervised->initials }}
                    </span>
                    <div>
                        <h5 class="fw-bold mb-0">{{ $supervision->supervised->name }}</h5>
                        <div class="text-muted small">
                            NIP: {{ $supervision->supervised->nis_nip ?? '-' }} &nbsp;·&nbsp; Guru
                        </div>
                    </div>
                </div>

                <div class="row g-2 small">
                    <div class="col-6 col-md-4">
                        <div class="text-muted">Tahun Ajaran</div>
                        <div class="fw-semibold">{{ $supervision->academic_year }}</div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="text-muted">Semester</div>
                        <div class="fw-semibold">
                            <span class="badge {{ $supervision->semester == 1 ? 'text-bg-primary' : 'text-bg-warning' }}">
                                Semester {{ $supervision->semester }}
                                {{ $supervision->semester == 1 ? '(Ganjil)' : '(Genap)' }}
                            </span>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="text-muted">Tanggal</div>
                        <div class="fw-semibold">{{ $supervision->supervisi_date->translatedFormat('d F Y') }}</div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="text-muted">Supervisor</div>
                        <div class="fw-semibold">{{ $supervision->supervisor->name }}</div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="text-muted">Status</div>
                        <div>
                            <span class="badge {{ $supervision->status === 'submitted' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $supervision->status === 'submitted' ? 'Selesai' : 'Draft' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Nilai Besar --}}
            <div class="col-md-4 text-center">
                @if($supervision->overall_score !== null)
                <div class="rounded-3 p-4" style="background:#f0f4ff;">
                    <div class="display-4 fw-bold" style="color:{{ \App\Models\Supervision::predikatColor($supervision->overall_score) }};">
                        {{ number_format($supervision->overall_score, 1) }}
                    </div>
                    <div class="fs-5 fw-semibold mt-1" style="color:{{ \App\Models\Supervision::predikatColor($supervision->overall_score) }};">
                        {{ \App\Models\Supervision::predikat($supervision->overall_score) }}
                    </div>
                    <div class="text-muted small mt-1">Nilai Supervisi</div>
                </div>
                @else
                <div class="rounded-3 p-4" style="background:#f5f5f5;">
                    <div class="display-4 text-muted">—</div>
                    <div class="text-muted small mt-1">Belum dinilai</div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- ── Tabel Penilaian Per Aspek ────────────────────────────────────────── --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header" style="background:#f0f4ff;font-size:.85rem;font-weight:600;color:#1B3D8C;">
        Rincian Penilaian Per Aspek
    </div>
    <div class="table-responsive">
    <table class="table table-bordered align-middle mb-0 small">
        <thead style="background:#f8faff;">
            <tr>
                <th style="width:5%;" class="text-center">No</th>
                <th style="width:32%;">Aspek Penilaian</th>
                <th style="width:12%;" class="text-center">Skor</th>
                <th style="width:14%;" class="text-center">Predikat</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach($aspects as $key => $label)
            @php $item = $supervision->items->firstWhere('aspect_key', $key); @endphp
            <tr>
                <td class="text-center text-muted">{{ $no++ }}</td>
                <td class="fw-semibold">{{ $label }}</td>
                <td class="text-center fw-bold fs-6">
                    @if($item)
                    <span style="color:{{ \App\Models\Supervision::predikatColor($item->score) }};">
                        {{ $item->score }}
                    </span>
                    @else
                    <span class="text-muted">-</span>
                    @endif
                </td>
                <td class="text-center">
                    @if($item)
                    <span class="badge"
                          style="background:{{ \App\Models\Supervision::predikatColor($item->score) }};">
                        {{ \App\Models\Supervision::predikat($item->score) }}
                    </span>
                    @endif
                </td>
                <td class="text-muted">{{ $item?->notes ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot style="background:#f0f4ff;">
            <tr>
                <td colspan="2" class="fw-bold text-end" style="color:#1B3D8C;">Nilai Rata-rata</td>
                <td class="text-center fw-bold fs-5" style="color:{{ $supervision->overall_score ? \App\Models\Supervision::predikatColor($supervision->overall_score) : '#6b7280' }};">
                    {{ $supervision->overall_score !== null ? number_format($supervision->overall_score,1) : '—' }}
                </td>
                <td class="text-center">
                    @if($supervision->overall_score !== null)
                    <span class="badge"
                          style="background:{{ \App\Models\Supervision::predikatColor($supervision->overall_score) }};">
                        {{ \App\Models\Supervision::predikat($supervision->overall_score) }}
                    </span>
                    @endif
                </td>
                <td></td>
            </tr>
        </tfoot>
    </table>
    </div>
</div>

{{-- Catatan Keseluruhan --}}
@if($supervision->overall_notes)
<div class="card border-0 shadow-sm">
    <div class="card-header" style="background:#f0f4ff;font-size:.85rem;font-weight:600;color:#1B3D8C;">
        Catatan & Rekomendasi Supervisor
    </div>
    <div class="card-body">
        <p class="mb-0" style="white-space:pre-wrap; font-size:.9rem; line-height:1.7;">{{ $supervision->overall_notes }}</p>
    </div>
</div>
@endif

{{-- Print style --}}
<style>
@media print {
    aside, .btn, nav, .navbar, .alert { display: none !important; }
    .card { box-shadow: none !important; border: 1px solid #dee2e6 !important; }
    body { font-size: 12px; }
}
</style>

@endsection
