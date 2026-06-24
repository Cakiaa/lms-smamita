<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Verifikasi Sertifikat | {{ config('app.name') }}</title>
<link rel="stylesheet" href="{{ asset('vendor/tabler/css/tabler.css') }}">
</head>
<body class="bg-light">
<div class="min-vh-100 d-flex align-items-center justify-content-center p-3">
<div class="card border-0 shadow" style="max-width:500px;width:100%;border-top:4px solid #16a34a !important;">
    <div class="card-body text-center py-5">
        <div class="mb-4">
            <i class="bi bi-patch-check-fill" style="font-size:3.5rem;color:#16a34a;"></i>
        </div>
        <h4 class="fw-bold mb-1" style="color:#16a34a;">Sertifikat Valid</h4>
        <p class="text-muted small mb-4">Sertifikat ini asli dan dikeluarkan oleh {{ config('app.name') }}</p>

        <div class="text-start rounded-3 p-3 mb-4" style="background:#f0fdf4;border:1.5px solid #86efac;">
            <div class="row g-2 small">
                <div class="col-5 text-muted">Nama</div>
                <div class="col-7 fw-semibold">{{ $cert->user->name }}</div>
                <div class="col-5 text-muted">Kursus</div>
                <div class="col-7 fw-semibold">{{ $cert->course?->title ?? '-' }}</div>
                <div class="col-5 text-muted">No. Sertifikat</div>
                <div class="col-7 fw-semibold">{{ $cert->certificate_number }}</div>
                <div class="col-5 text-muted">Nilai Akhir</div>
                <div class="col-7 fw-semibold">{{ $cert->final_score !== null ? number_format($cert->final_score, 0) : '-' }}</div>
                <div class="col-5 text-muted">Tanggal Terbit</div>
                <div class="col-7 fw-semibold">{{ $cert->issued_at?->translatedFormat('d F Y') ?? '-' }}</div>
                <div class="col-5 text-muted">Kode Verifikasi</div>
                <div class="col-7"><code style="font-size:.7rem;">{{ $cert->verification_code }}</code></div>
            </div>
        </div>

        <a href="{{ url('/') }}" class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
            <i class="bi bi-house me-1"></i>Kembali ke Beranda
        </a>
    </div>
</div>
</div>
</body>
</html>
