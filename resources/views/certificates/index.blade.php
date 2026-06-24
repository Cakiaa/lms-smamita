@extends('layouts.app')
@section('title','Sertifikat Saya')
@section('heading','Sertifikat')
@section('content')

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-0">Sertifikat Saya</h5>
        <small class="text-muted">{{ $certificates->count() }} sertifikat diperoleh</small>
    </div>
</div>

@if($certificates->isEmpty())
<div class="card border-0 shadow-sm">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-award d-block fs-1 mb-3" style="opacity:.2;color:#1B3D8C;"></i>
        <h6>Belum ada sertifikat</h6>
        <p class="small">Selesaikan kursus untuk mendapatkan sertifikat.</p>
        <a href="{{ route('courses.index') }}" class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
            <i class="bi bi-collection me-1"></i>Lihat Kursus
        </a>
    </div>
</div>
@else
<div class="row g-3">
@foreach($certificates as $cert)
<div class="col-12 col-md-6 col-xl-4">
    <div class="card border-0 shadow-sm h-100" style="border-top:4px solid #F97316 !important;">
        <div class="card-body">
            <div class="d-flex align-items-start gap-3 mb-3">
                <div class="avatar rounded-2 flex-shrink-0" style="background:#FFF7ED;width:48px;height:48px;">
                    <i class="bi bi-award-fill" style="color:#F97316;font-size:1.4rem;"></i>
                </div>
                <div class="flex-fill overflow-hidden">
                    <h6 class="fw-bold mb-0 text-truncate">{{ $cert->course?->title ?? 'Kursus Umum' }}</h6>
                    <div class="text-muted small">No: {{ $cert->certificate_number }}</div>
                </div>
            </div>

            <div class="row g-2 mb-3 text-center">
                <div class="col-6">
                    <div class="rounded-2 py-2" style="background:#EEF3FF;">
                        <div class="fw-bold" style="color:#1B3D8C;">
                            {{ $cert->final_score !== null ? number_format($cert->final_score, 0) : '—' }}
                        </div>
                        <div class="text-muted" style="font-size:.65rem;">Nilai Akhir</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="rounded-2 py-2" style="background:#FFF7ED;">
                        <div class="fw-bold" style="color:#F97316;">
                            {{ $cert->issued_at?->format('d/m/Y') ?? '-' }}
                        </div>
                        <div class="text-muted" style="font-size:.65rem;">Tanggal Terbit</div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('certificates.download', $cert) }}"
                   class="btn btn-sm flex-fill" style="background:#1B3D8C;color:#fff;">
                    <i class="bi bi-download me-1"></i>Unduh PDF
                </a>
                <a href="{{ route('certificates.verify', $cert->verification_code) }}"
                   class="btn btn-sm btn-outline-secondary" target="_blank" title="Verifikasi">
                    <i class="bi bi-qr-code"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endforeach
</div>
@endif

@endsection
