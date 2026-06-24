@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard Admin')
@section('subheading', 'Monitoring & statistik sistem')
@section('content')

{{-- Page header --}}
<div class="page-header d-print-none mb-3">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h2 class="page-title mb-0">Dashboard Admin</h2>
            <div class="text-muted small">Monitoring &amp; statistik sistem</div>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-people me-1"></i> Manajemen User
        </a>
    </div>
</div>

{{-- Stat cards (8) --}}
@php
$stats_data = [
    ['label'=>'Total User',      'value'=>$stats['users'],    'icon'=>'bi-people-fill',          'cls'=>'card-stat-blue',   'icls'=>'icon-stat-blue'],
    ['label'=>'Guru',            'value'=>$stats['teachers'], 'icon'=>'bi-person-video3',        'cls'=>'card-stat-orange', 'icls'=>'icon-stat-orange'],
    ['label'=>'Siswa',           'value'=>$stats['students'], 'icon'=>'bi-mortarboard-fill',     'cls'=>'card-stat-mid',    'icls'=>'icon-stat-mid'],
    ['label'=>'Kursus',          'value'=>$stats['courses'],  'icon'=>'bi-journal-bookmark-fill','cls'=>'card-stat-dark',   'icls'=>'icon-stat-dark'],
    ['label'=>'Kelas',           'value'=>$stats['classes'],  'icon'=>'bi-building',             'cls'=>'card-stat-blue',   'icls'=>'icon-stat-blue'],
    ['label'=>'Online Sekarang', 'value'=>$stats['online'],   'icon'=>'bi-wifi',                 'cls'=>'',                 'icls'=>'',
     'bdrclr'=>'#17C653','ibg'=>'#EEFBF3','ic'=>'#17C653'],
];
@endphp

<div class="row g-3 mb-4">
    @foreach($stats_data as $s)
    <div class="col-6 col-lg-4 col-xl-2">
        <div class="card h-100 {{ $s['cls'] }}">
            <div class="card-body py-3 px-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="avatar {{ $s['icls'] }} rounded-2"
                         @if(!empty($s['ibg'])) style="background:{{ $s['ibg'] }};color:{{ $s['ic'] }}" @endif>
                        <i class="bi {{ $s['icon'] }}"></i>
                    </div>
                    <span class="small text-uppercase text-muted fw-semibold" style="font-size:.625rem;letter-spacing:.06em;">
                        {{ $s['label'] }}
                    </span>
                </div>
                <div class="h2 mb-0 fw-bold"
                     @if(!empty($s['bdrclr'])) style="color:{{ $s['bdrclr'] }}" @endif>
                    {{ number_format($s['value']) }}
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Charts --}}
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">
                <h3 class="card-title">Login Harian (7 Hari Terakhir)</h3>
            </div>
            <div class="card-body">
                <canvas id="loginChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <h3 class="card-title">Pendaftaran User (6 Bulan)</h3>
            </div>
            <div class="card-body">
                <canvas id="regChart" height="180"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Users table + Online --}}
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Pengguna Terbaru</h3>
                <div class="card-options">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">Lihat semua</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter table-hover card-table">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Role</th>
                            <th>Bergabung</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($recentUsers as $ru)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar avatar-sm" style="background:var(--smamita-blue);font-size:.7rem;">
                                        {{ $ru->initials }}
                                    </span>
                                    <div>
                                        <div class="fw-semibold small">{{ $ru->name }}</div>
                                        <div class="text-muted" style="font-size:.7rem;">{{ $ru->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-blue-lt text-primary">
                                    {{ $ru->roles->first()?->display_name ?? '-' }}
                                </span>
                            </td>
                            <td class="text-muted small">{{ $ru->created_at->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="status-indicator status-green me-1"></span>
                    User Online
                </h3>
                <div class="card-options">
                    <span class="badge bg-success-lt text-success">{{ count($onlineUsers) }}</span>
                </div>
            </div>
            <div class="card-body p-0">
                @forelse ($onlineUsers as $ou)
                <div class="d-flex align-items-center gap-2 px-3 py-2 border-bottom">
                    <span class="avatar avatar-sm flex-shrink-0" style="background:var(--smamita-blue);font-size:.7rem;">
                        {{ $ou->initials }}
                    </span>
                    <div class="flex-fill overflow-hidden">
                        <div class="fw-semibold small text-truncate">{{ $ou->name }}</div>
                        <div class="text-muted" style="font-size:.7rem;">{{ $ou->last_seen_at?->diffForHumans() }}</div>
                    </div>
                    <span class="status-indicator status-green flex-shrink-0"></span>
                </div>
                @empty
                <div class="text-center text-muted small py-4">
                    <i class="bi bi-person-x d-block fs-3 mb-1 text-secondary"></i>
                    Tidak ada user online.
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const BLUE   = '#1B3D8C';
    const ORANGE = '#F97316';

    new Chart(document.getElementById('loginChart'), {
        type: 'bar',
        data: {
            labels: @json($loginLabels),
            datasets: [{
                label: 'Login',
                data: @json($loginData),
                backgroundColor: BLUE,
                hoverBackgroundColor: ORANGE,
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#E2E8F0' } }
            }
        }
    });

    new Chart(document.getElementById('regChart'), {
        type: 'line',
        data: {
            labels: @json($regLabels),
            datasets: [{
                label: 'User baru',
                data: @json($regData),
                borderColor: ORANGE,
                backgroundColor: 'rgba(249,115,22,.1)',
                fill: true,
                tension: .4,
                pointBackgroundColor: ORANGE,
                pointRadius: 4,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#E2E8F0' } }
            }
        }
    });
});
</script>
@endpush

@endsection
