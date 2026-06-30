@extends('layouts.app')
@section('title','Kursus Saya')
@section('heading','Kursus Saya')
@section('content')

@if($enrollments->isEmpty())
<div class="card border-0 shadow-sm">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-collection d-block fs-1 mb-2" style="opacity:.2;color:#1B3D8C;"></i>
        <h6>Belum ada kursus yang diikuti</h6>
        <a href="{{ route('courses.index') }}" class="btn btn-sm mt-2" style="background:#1B3D8C;color:#fff;">
            <i class="bi bi-search me-1"></i>Cari Kursus
        </a>
    </div>
</div>
@else
<div class="row g-3">
@foreach($enrollments as $enr)
<div class="col-12 col-md-6 col-xl-4">
<div class="card border-0 shadow-sm h-100">
    <div class="card-body">
        <div class="d-flex align-items-start gap-3 mb-3">
            <div class="avatar rounded-2 flex-shrink-0" style="background:#EEF3FF;width:44px;height:44px;">
                <i class="bi bi-book-fill" style="color:#1B3D8C;font-size:1.2rem;"></i>
            </div>
            <div class="flex-fill overflow-hidden">
                <h6 class="fw-bold mb-0 text-truncate">{{ $enr->course->title }}</h6>
                <div class="text-muted small">Bergabung {{ $enr->enrolled_at?->format('d/m/Y') ?? '-' }}</div>
            </div>
        </div>

        {{-- Progress bar --}}
        <div class="mb-1 d-flex justify-content-between small">
            <span class="text-muted">Progress</span>
            <span class="fw-bold" style="color:{{ $enr->progress_pct >= 100 ? '#16a34a' : '#1B3D8C' }};">
                {{ $enr->progress_pct }}%
            </span>
        </div>
        <div class="progress mb-3" style="height:8px;">
            <div class="progress-bar" role="progressbar"
                 style="width:{{ $enr->progress_pct }}%;background:{{ $enr->progress_pct >= 100 ? '#16a34a' : '#1B3D8C' }};"></div>
        </div>

        @if($enr->progress_pct >= 100)
        <span class="badge mb-3" style="background:#16a34a;"><i class="bi bi-check-circle me-1"></i>Selesai</span>
        @endif

        @php $firstMaterial = $enr->course->modules->first()?->chapters->first()?->materials->first(); @endphp
        @if($firstMaterial)
        <a href="{{ route('courses.learn', [$enr->course, $firstMaterial]) }}"
           class="btn btn-sm w-100" style="background:#1B3D8C;color:#fff;">
            <i class="bi bi-play-circle me-1"></i>
            {{ $enr->progress_pct > 0 ? 'Lanjutkan' : 'Mulai' }} Belajar
        </a>
        @endif
    </div>
</div>
</div>
@endforeach
</div>
@endif

@endsection
