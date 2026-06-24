@extends('layouts.app')
@section('title', 'Dashboard Siswa')
@section('heading', 'Dashboard')
@section('subheading', 'Selamat datang, ' . auth()->user()->name)
@section('content')

{{-- Page header --}}
<div class="page-header d-print-none mb-3">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h2 class="page-title mb-0">Dashboard Siswa</h2>
            <div class="text-muted small">
                Selamat datang kembali, <strong>{{ auth()->user()->name }}</strong>
            </div>
        </div>
        <a href="{{ route('courses.index') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-square me-1"></i> Jelajahi Kursus
        </a>
    </div>
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">

    <div class="col-6 col-lg-3">
        <div class="card h-100 card-stat-blue">
            <div class="card-body py-3 px-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="avatar icon-stat-blue rounded-2"><i class="bi bi-journal-bookmark-fill"></i></div>
                    <span class="small text-uppercase text-muted fw-semibold" style="font-size:.625rem;">Kelas</span>
                </div>
                <div class="h2 fw-bold mb-0" style="color:var(--smamita-blue)">{{ $stats['courses'] }}</div>
                <div class="text-muted small mt-1">Kelas Diikuti</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card h-100 card-stat-orange">
            <div class="card-body py-3 px-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="avatar icon-stat-orange rounded-2"><i class="bi bi-graph-up-arrow"></i></div>
                    <span class="small text-uppercase text-muted fw-semibold" style="font-size:.625rem;">Progress</span>
                </div>
                <div class="h2 fw-bold mb-0" style="color:var(--smamita-orange)">
                    {{ $stats['avg_progress'] }}<span class="fs-5 text-muted">%</span>
                </div>
                <div class="text-muted small mt-1">Rata-rata Progress</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card h-100 card-stat-mid">
            <div class="card-body py-3 px-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="avatar icon-stat-mid rounded-2"><i class="bi bi-patch-question-fill"></i></div>
                    <span class="small text-uppercase text-muted fw-semibold" style="font-size:.625rem;">Kuis</span>
                </div>
                <div class="h2 fw-bold mb-0" style="color:var(--smamita-blue-mid)">{{ $stats['quizzes'] }}</div>
                <div class="text-muted small mt-1">Kuis Tersedia</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card h-100 card-stat-dark">
            <div class="card-body py-3 px-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="avatar icon-stat-dark rounded-2"><i class="bi bi-clock-fill"></i></div>
                    <span class="small text-uppercase text-muted fw-semibold" style="font-size:.625rem;">Deadline</span>
                </div>
                <div class="h2 fw-bold mb-0" style="color:var(--smamita-orange-dark)">{{ $stats['deadlines'] }}</div>
                <div class="text-muted small mt-1">Tugas Mendatang</div>
            </div>
        </div>
    </div>

</div>

{{-- Main content --}}
<div class="row g-3">

    {{-- Kelas yang Diikuti --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Kelas yang Diikuti</h3>
                <div class="card-options">
                    <a href="{{ route('courses.index') }}" class="btn btn-sm btn-outline-secondary">Lihat semua</a>
                </div>
            </div>
            <div class="card-body py-2">
                @forelse ($enrollments as $e)
                <div class="d-flex align-items-center gap-3 py-3 border-bottom">
                    <div class="avatar icon-stat-blue rounded-2 flex-shrink-0">
                        <i class="bi bi-journal-bookmark"></i>
                    </div>
                    <div class="flex-fill overflow-hidden">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold small text-truncate">{{ $e->course?->title }}</span>
                            <span class="fw-bold small text-primary ms-2 flex-shrink-0">{{ $e->progress }}%</span>
                        </div>
                        <div class="progress" style="height:6px;">
                            <div class="progress-bar" role="progressbar" style="width:{{ $e->progress }}%;background:var(--smamita-blue)"></div>
                        </div>
                        <div class="text-muted mt-1" style="font-size:.7rem;">
                            @if($e->progress >= 100)
                                <span class="text-success fw-medium">Selesai</span>
                            @elseif($e->progress > 0)
                                Sedang berlangsung
                            @else
                                Belum dimulai
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="py-5 text-center text-muted small">
                    <i class="bi bi-info-circle d-block fs-3 mb-2 text-secondary"></i>
                    Belum mengikuti kursus.
                    <a href="{{ route('courses.index') }}" class="text-primary ms-1">Jelajahi kursus</a>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Deadline Tugas --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Deadline Terdekat</h3>
            </div>
            <div class="card-body p-0">
                @forelse ($assignments as $a)
                @php $isLate = $a->deadline && now()->gt($a->deadline); @endphp
                <a href="{{ route('assignments.show', $a) }}"
                   class="d-flex align-items-start gap-3 px-3 py-2 border-bottom text-decoration-none hover-bg-light">
                    <div class="avatar rounded-2 flex-shrink-0 {{ $isLate ? '' : 'icon-stat-blue' }}"
                         @if($isLate) style="background:#FFF0EB;color:var(--smamita-orange-dark)" @endif>
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <div class="flex-fill overflow-hidden">
                        <div class="fw-semibold small text-dark text-truncate">{{ $a->title }}</div>
                        <div class="small {{ $isLate ? 'text-danger' : 'text-muted' }} mt-1">
                            <i class="bi bi-clock me-1"></i>{{ $a->deadline?->diffForHumans() }}
                        </div>
                    </div>
                </a>
                @empty
                <div class="text-center text-muted small py-4">
                    <i class="bi bi-check-circle d-block fs-3 mb-2 text-success"></i>
                    Tidak ada deadline.
                </div>
                @endforelse
            </div>
        </div>
    </div>

</div>

@endsection
