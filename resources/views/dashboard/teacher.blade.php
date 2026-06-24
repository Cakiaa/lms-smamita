@extends('layouts.app')
@section('title', 'Dashboard Guru')
@section('heading', 'Dashboard Guru')
@section('subheading', 'Aktivitas mengajar Anda hari ini')
@section('content')

{{-- Page header --}}
<div class="page-header d-print-none mb-3">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h2 class="page-title mb-0">Dashboard Guru</h2>
            <div class="text-muted small">Aktivitas mengajar Anda hari ini</div>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('teacher.hub') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-gear me-1"></i> Ruang Guru
            </a>
            <a href="{{ route('assignments.create') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-square me-1"></i> Buat Tugas
            </a>
        </div>
    </div>
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">

    <div class="col-6 col-lg-3">
        <div class="card h-100 card-stat-blue">
            <div class="card-body py-3 px-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="avatar icon-stat-blue rounded-2"><i class="bi bi-building"></i></div>
                    <span class="small text-uppercase text-muted fw-semibold" style="font-size:.625rem;">Kelas</span>
                </div>
                <div class="h2 fw-bold mb-0" style="color:var(--smamita-blue)">{{ $stats['active_courses'] }}</div>
                <div class="text-muted small mt-1">Kelas Aktif</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card h-100 card-stat-orange">
            <div class="card-body py-3 px-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="avatar icon-stat-orange rounded-2"><i class="bi bi-people-fill"></i></div>
                    <span class="small text-uppercase text-muted fw-semibold" style="font-size:.625rem;">Siswa</span>
                </div>
                <div class="h2 fw-bold mb-0" style="color:var(--smamita-orange)">{{ $stats['students'] }}</div>
                <div class="text-muted small mt-1">Jumlah Siswa</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card h-100 card-stat-mid">
            <div class="card-body py-3 px-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="avatar icon-stat-mid rounded-2"><i class="bi bi-file-earmark-check"></i></div>
                    <span class="small text-uppercase text-muted fw-semibold" style="font-size:.625rem;">Tugas</span>
                </div>
                <div class="h2 fw-bold mb-0" style="color:var(--smamita-blue-mid)">{{ $stats['ungraded'] }}</div>
                <div class="text-muted small mt-1">Belum Dinilai</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card h-100 card-stat-dark">
            <div class="card-body py-3 px-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="avatar icon-stat-dark rounded-2"><i class="bi bi-file-earmark-text-fill"></i></div>
                    <span class="small text-uppercase text-muted fw-semibold" style="font-size:.625rem;">Tugas Aktif</span>
                </div>
                <div class="h2 fw-bold mb-0" style="color:var(--smamita-orange-dark)">{{ $stats['active_assignments'] }}</div>
                <div class="text-muted small mt-1">Tugas Berjalan</div>
            </div>
        </div>
    </div>

</div>

<div class="row g-3">

    {{-- Kursus diampu --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Kursus yang Diampu</h3>
                <div class="card-options">
                    <a href="{{ route('teacher.hub') }}" class="btn btn-sm btn-outline-secondary">Ruang Guru</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter table-hover card-table">
                    <thead>
                        <tr>
                            <th>Kursus</th>
                            <th class="text-center">Siswa</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($courses as $c)
                        <tr>
                            <td class="fw-semibold" style="max-width:220px;">
                                <span class="text-truncate d-block">{{ $c->title }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-blue-lt text-primary">{{ $c->enrollments_count }}</span>
                            </td>
                            <td class="text-center">
                                @if($c->status === 'published')
                                    <span class="badge bg-success-lt text-success">Published</span>
                                @else
                                    <span class="badge bg-secondary-lt text-secondary">{{ $c->status }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('courses.show', $c) }}" class="btn btn-sm btn-outline-secondary">Lihat</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="bi bi-info-circle d-block fs-3 mb-2 text-secondary"></i>
                                Belum ada kursus.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Jadwal Mengajar --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Jadwal Mengajar</h3>
            </div>
            <div class="card-body p-0">
                @php $days = ['mon'=>'Senin','tue'=>'Selasa','wed'=>'Rabu','thu'=>'Kamis','fri'=>'Jumat','sat'=>'Sabtu','sun'=>'Minggu']; @endphp
                @forelse ($schedule as $s)
                <div class="d-flex align-items-center gap-3 px-3 py-2 border-bottom">
                    <div class="avatar icon-stat-blue rounded-2 flex-shrink-0" style="font-size:.65rem;font-weight:700;">
                        {{ strtoupper(substr($days[$s->day] ?? $s->day, 0, 3)) }}
                    </div>
                    <div class="flex-fill overflow-hidden">
                        <div class="fw-semibold small text-truncate">{{ $s->course?->title ?? 'Kelas' }}</div>
                        <div class="text-muted" style="font-size:.7rem;">
                            {{ \Illuminate\Support\Str::of($s->start_time)->limit(5,'') }}
                            @if($s->classroom) · {{ $s->classroom->name }} @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted small py-4">
                    <i class="bi bi-calendar3 d-block fs-3 mb-2 text-secondary"></i>
                    Belum ada jadwal.
                </div>
                @endforelse
            </div>
            <div class="card-footer">
                <div class="row g-2">
                    <div class="col-6">
                        <a href="{{ route('jurnal.create') }}" class="btn btn-sm btn-outline-primary w-100">
                            <i class="bi bi-journal-plus me-1"></i>Jurnal
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('attendance.create') }}" class="btn btn-sm btn-outline-success w-100">
                            <i class="bi bi-calendar-check me-1"></i>Absensi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
