@extends('layouts.app')
@section('title','Koleksi Badge')
@section('heading','Koleksi Badge')
@section('content')

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold mb-0">Koleksi Badge Saya</h5>
        <small class="text-muted">{{ $myBadges->count() }} dari {{ $allBadges->count() }} badge diperoleh</small>
    </div>
    <a href="{{ route('gamifikasi.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-trophy me-1"></i>Leaderboard
    </a>
</div>

{{-- Progress bar badge --}}
@if($allBadges->isNotEmpty())
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <div class="d-flex justify-content-between small mb-1">
            <span class="fw-semibold">Progress Badge</span>
            <span class="text-muted">{{ $myBadges->count() }}/{{ $allBadges->count() }}</span>
        </div>
        <div class="progress" style="height:10px;">
            <div class="progress-bar" role="progressbar"
                 style="width:{{ $allBadges->count() > 0 ? round($myBadges->count()/$allBadges->count()*100) : 0 }}%;background:#F97316;">
            </div>
        </div>
        <div class="mt-2 small text-muted">
            Total Poin Saya: <strong style="color:#1B3D8C;">{{ number_format($myPoints) }} poin</strong>
        </div>
    </div>
</div>
@endif

<div class="row g-3">
@forelse($allBadges as $badge)
@php $earned = $myBadges->has($badge->id); $pivot = $myBadges->get($badge->id)?->pivot; @endphp
<div class="col-6 col-md-4 col-lg-3">
    <div class="card h-100 text-center border-0 shadow-sm {{ $earned ? '' : 'opacity-75' }}"
         style="border-top:3px solid {{ $earned ? '#F97316' : '#e5e7eb' }} !important;">
        <div class="card-body py-4">
            {{-- Icon badge --}}
            <div class="d-flex align-items-center justify-content-center mb-3"
                 style="width:60px;height:60px;border-radius:50%;margin:0 auto;
                        background:{{ $earned ? '#FFF7ED' : '#f3f4f6' }};
                        border:3px solid {{ $earned ? '#F97316' : '#e5e7eb' }};">
                <i class="bi {{ $badge->icon ?? 'bi-shield-fill' }}"
                   style="font-size:1.6rem;color:{{ $earned ? '#F97316' : '#9ca3af' }};"></i>
            </div>

            <h6 class="fw-bold mb-1" style="color:{{ $earned ? '#1B3D8C' : '#9ca3af' }};">
                {{ $badge->name }}
            </h6>

            @if($badge->description)
            <p class="text-muted mb-2" style="font-size:.78rem;">{{ $badge->description }}</p>
            @endif

            <div class="mt-2">
                @if($earned)
                <span class="badge" style="background:#F97316;font-size:.68rem;">
                    <i class="bi bi-check-circle me-1"></i>Diperoleh
                </span>
                @if($pivot?->awarded_at)
                <div class="text-muted mt-1" style="font-size:.68rem;">
                    {{ \Carbon\Carbon::parse($pivot->awarded_at)->format('d/m/Y') }}
                </div>
                @endif
                @else
                <span class="badge text-bg-light border" style="font-size:.68rem;">
                    <i class="bi bi-star me-1"></i>{{ number_format($badge->points_required) }} poin
                </span>
                @php $needed = $badge->points_required - $myPoints; @endphp
                @if($needed > 0)
                <div class="text-muted mt-1" style="font-size:.68rem;">
                    Butuh {{ number_format($needed) }} poin lagi
                </div>
                @endif
                @endif
            </div>
        </div>
    </div>
</div>
@empty
<div class="col-12">
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5 text-muted">
            <i class="bi bi-shield-x d-block fs-1 mb-2" style="opacity:.25;"></i>
            Belum ada badge yang dibuat. Hubungi admin.
        </div>
    </div>
</div>
@endforelse
</div>

@endsection
