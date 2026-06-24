@extends('layouts.app')
@section('title','Gamifikasi — Leaderboard')
@section('heading','Gamifikasi')
@section('content')

@php
$isAdmin = auth()->user()->hasRole([\App\Models\User::SUPER_ADMIN, \App\Models\User::ADMIN]);
$isStudent = auth()->user()->isStudent();
@endphp

{{-- Stat cards (poin & badge saya) --}}
@if($isStudent)
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card h-100 card-stat-orange">
            <div class="card-body py-3 px-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="avatar icon-stat-orange rounded-2"><i class="bi bi-star-fill"></i></div>
                    <span class="small text-uppercase text-muted fw-semibold" style="font-size:.625rem;">Poin Saya</span>
                </div>
                <div class="h2 fw-bold mb-0" style="color:#F97316;">{{ number_format($myPoints) }}</div>
                <div class="text-muted small mt-1">Total Poin Terkumpul</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100 card-stat-blue">
            <div class="card-body py-3 px-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="avatar icon-stat-blue rounded-2"><i class="bi bi-shield-fill-check"></i></div>
                    <span class="small text-uppercase text-muted fw-semibold" style="font-size:.625rem;">Badge</span>
                </div>
                <div class="h2 fw-bold mb-0" style="color:#1B3D8C;">{{ $myBadges->count() }}</div>
                <div class="text-muted small mt-1">Badge Diperoleh</div>
            </div>
        </div>
    </div>
    @if($myRank)
    <div class="col-6 col-lg-3">
        <div class="card h-100" style="border-top:3px solid #F97316;">
            <div class="card-body py-3 px-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="avatar rounded-2" style="background:#FFF7ED;color:#F97316;"><i class="bi bi-trophy-fill"></i></div>
                    <span class="small text-uppercase text-muted fw-semibold" style="font-size:.625rem;">Peringkat</span>
                </div>
                <div class="h2 fw-bold mb-0" style="color:#F97316;">#{{ $myRank }}</div>
                <div class="text-muted small mt-1">di antara semua siswa</div>
            </div>
        </div>
    </div>
    @endif
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body py-3 px-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="avatar rounded-2" style="background:#EEF3FF;color:#1B3D8C;"><i class="bi bi-collection-fill"></i></div>
                    <span class="small text-uppercase text-muted fw-semibold" style="font-size:.625rem;">Koleksi</span>
                </div>
                <a href="{{ route('gamifikasi.badges') }}" class="btn btn-sm btn-outline-primary mt-2 w-100">
                    <i class="bi bi-shield me-1"></i>Lihat Badge Saya
                </a>
            </div>
        </div>
    </div>
</div>
@endif

<div class="row g-3">

    {{-- ── Leaderboard ── --}}
    <div class="{{ $isStudent ? 'col-lg-8' : 'col-12' }}">
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between" style="background:#1B3D8C;">
            <h6 class="mb-0 fw-bold text-white">
                <i class="bi bi-trophy-fill me-2" style="color:#FFD700;"></i>Leaderboard Poin Siswa
            </h6>
            @if($isAdmin)
            <a href="{{ route('gamifikasi.admin-badges') }}" class="btn btn-sm btn-light" style="font-size:.75rem;">
                <i class="bi bi-gear me-1"></i>Kelola Badge
            </a>
            @endif
        </div>
        <div class="card-body p-0">
            @forelse($leaderboard as $i => $u)
            @php
                $rank   = $i + 1;
                $medal  = match($rank) { 1 => ['🥇','#FFD700'], 2 => ['🥈','#C0C0C0'], 3 => ['🥉','#CD7F32'], default => ['#'.$rank, '#6b7280'] };
                $isMe   = $u->id === auth()->id();
            @endphp
            <div class="d-flex align-items-center gap-3 px-3 py-2 border-bottom {{ $isMe ? '' : '' }}"
                 style="{{ $isMe ? 'background:#FFF7ED;' : '' }}">
                {{-- Peringkat --}}
                <div class="fw-bold text-center flex-shrink-0"
                     style="width:28px;font-size:{{ $rank<=3?'1.15rem':'.85rem' }};color:{{ $medal[1] }};">
                    {{ $rank <= 3 ? $medal[0] : $medal[0] }}
                </div>
                {{-- Avatar --}}
                <div class="avatar avatar-sm flex-shrink-0"
                     style="background:{{ $isMe?'#F97316':'#1B3D8C' }};font-size:.7rem;color:#fff;">
                    {{ $u->initials }}
                </div>
                {{-- Nama --}}
                <div class="flex-fill overflow-hidden">
                    <div class="fw-semibold small text-truncate">
                        {{ $u->name }}
                        @if($isMe)<span class="badge ms-1" style="background:#F97316;font-size:.6rem;">Saya</span>@endif
                    </div>
                    <div class="d-flex gap-2 mt-1">
                        @foreach($u->badges as $b)
                        <span title="{{ $b->name }}" style="font-size:.9rem;">
                            <i class="bi {{ $b->icon ?? 'bi-shield-fill' }}" style="color:#F97316;"></i>
                        </span>
                        @endforeach
                    </div>
                </div>
                {{-- Poin --}}
                <div class="text-end flex-shrink-0">
                    <div class="fw-bold" style="color:{{ $isMe?'#F97316':'#1B3D8C' }};">
                        {{ number_format($u->point_logs_sum_points ?? 0) }}
                    </div>
                    <div class="text-muted" style="font-size:.65rem;">poin</div>
                </div>
            </div>
            @empty
            <div class="text-center text-muted py-5 small">
                <i class="bi bi-trophy d-block fs-2 mb-2" style="opacity:.25;"></i>
                Belum ada data poin siswa.
            </div>
            @endforelse
        </div>
    </div>
    </div>

    {{-- ── Riwayat Poin Saya (hanya siswa) ── --}}
    @if($isStudent)
    <div class="col-lg-4">
    <div class="card border-0 shadow-sm">
        <div class="card-header" style="background:#F97316;color:#fff;">
            <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2"></i>Riwayat Poin Saya</h6>
        </div>
        <div class="card-body p-0">
            @forelse($myLogs as $log)
            <div class="d-flex align-items-start gap-2 px-3 py-2 border-bottom">
                <div class="avatar avatar-sm rounded-2 flex-shrink-0"
                     style="background:{{ $log->points > 0 ? '#EEF3FF' : '#FEE2E2' }};color:{{ $log->points > 0 ? '#1B3D8C' : '#dc2626' }};">
                    <i class="bi bi-{{ $log->points > 0 ? 'plus-circle' : 'dash-circle' }}"></i>
                </div>
                <div class="flex-fill">
                    <div class="small fw-medium">{{ $log->reason }}</div>
                    <div class="text-muted" style="font-size:.7rem;">{{ $log->created_at->diffForHumans() }}</div>
                </div>
                <div class="fw-bold flex-shrink-0"
                     style="color:{{ $log->points > 0 ? '#16a34a' : '#dc2626' }};">
                    {{ $log->points > 0 ? '+' : '' }}{{ $log->points }}
                </div>
            </div>
            @empty
            <div class="text-center text-muted py-4 small">
                <i class="bi bi-star d-block fs-3 mb-2" style="opacity:.25;"></i>
                Belum ada riwayat poin.
            </div>
            @endforelse
        </div>
    </div>
    </div>
    @endif

</div>

@endsection
