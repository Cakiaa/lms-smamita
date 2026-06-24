@extends('layouts.app')
@section('title','Ruang Guru')
@section('heading','Ruang Guru')
@section('content')

@if(session('status'))
    <div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
        {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Ringkasan ----------------------------------------------------------------}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center py-3">
                <div class="fs-1 fw-bold" style="color:#1B3D8C;">{{ $courses->count() }}</div>
                <div class="small text-muted">Mata Pelajaran</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center py-3">
                <div class="fs-1 fw-bold" style="color:#1B3D8C;">{{ $classrooms->count() }}</div>
                <div class="small text-muted">Kelas Diampu</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center py-3">
                <div class="fs-1 fw-bold text-warning">{{ $pendingSubmissions }}</div>
                <div class="small text-muted">Belum Dinilai</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center py-3">
                <div class="fs-1 fw-bold" style="color:#1B3D8C;">{{ $recentJournals->count() }}</div>
                <div class="small text-muted">Jurnal Terakhir</div>
            </div>
        </div>
    </div>
</div>

{{-- Menu Fitur ---------------------------------------------------------------}}
<div class="row g-3 mb-4">
    @php
    $menus = [
        ['route'=>'attendance.create','icon'=>'bi-calendar-check','label'=>'Input Absensi','desc'=>'Buka sesi & isi kehadiran siswa','color'=>'#1B3D8C'],
        ['route'=>'assignments.create','icon'=>'bi-journal-text','label'=>'Buat Tugas / LKPD','desc'=>'Tugas, Lembar Kerja, Ujian Harian','color'=>'#E05500'],
        ['route'=>'nilai.index','icon'=>'bi-clipboard-data','label'=>'Input Nilai','desc'=>'Buku nilai & rekap per kelas','color'=>'#1B3D8C'],
        ['route'=>'jurnal.create','icon'=>'bi-book','label'=>'Jurnal Mengajar','desc'=>'Catat kegiatan pembelajaran harian','color'=>'#E05500'],
        ['route'=>'assignments.index','icon'=>'bi-check2-circle','label'=>'Periksa Pengumpulan','desc'=>'Lihat & nilai kiriman siswa','color'=>'#1B3D8C'],
        ['route'=>'attendance.index','icon'=>'bi-person-check','label'=>'Rekap Absensi','desc'=>'Riwayat sesi absensi','color'=>'#E05500'],
        ['route'=>'jurnal.index','icon'=>'bi-journals','label'=>'Daftar Jurnal','desc'=>'Semua jurnal yang telah dibuat','color'=>'#1B3D8C'],
    ];
    @endphp
    @foreach($menus as $m)
    <div class="col-6 col-md-3">
        <a href="{{ route($m['route']) }}" class="card border-0 shadow-sm h-100 text-decoration-none" style="transition:.18s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform=''">
            <div class="card-body text-center py-4">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2"
                     style="width:52px;height:52px;background:{{ $m['color'] }}1a;">
                    <i class="bi {{ $m['icon'] }} fs-4" style="color:{{ $m['color'] }};"></i>
                </div>
                <div class="fw-semibold small mb-1" style="color:{{ $m['color'] }};">{{ $m['label'] }}</div>
                <div class="text-muted" style="font-size:.72rem;">{{ $m['desc'] }}</div>
            </div>
        </a>
    </div>
    @endforeach

    {{-- CP per kursus --}}
    @foreach($courses->take(1) as $c)
    <div class="col-6 col-md-3">
        <a href="{{ route('cp.index', $c) }}" class="card border-0 shadow-sm h-100 text-decoration-none" style="transition:.18s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform=''">
            <div class="card-body text-center py-4">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2"
                     style="width:52px;height:52px;background:#1B3D8C1a;">
                    <i class="bi bi-bullseye fs-4" style="color:#1B3D8C;"></i>
                </div>
                <div class="fw-semibold small mb-1" style="color:#1B3D8C;">Capaian Pembelajaran</div>
                <div class="text-muted" style="font-size:.72rem;">CP & Tujuan Pembelajaran</div>
            </div>
        </a>
    </div>
    @endforeach
</div>

<div class="row g-3">
    {{-- Jurnal terbaru --------------------------------------------------------}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center" style="background:#f8f9ff;border-bottom:1px solid #e3e8f7;">
                <span class="fw-semibold small" style="color:#1B3D8C;"><i class="bi bi-book me-1"></i>Jurnal Terakhir</span>
                <a href="{{ route('jurnal.index') }}" class="btn btn-sm" style="background:#1B3D8C;color:#fff;font-size:.75rem;">Semua</a>
            </div>
            <div class="card-body p-0">
                @forelse($recentJournals as $j)
                <a href="{{ route('jurnal.show',$j) }}" class="d-flex align-items-center px-3 py-2 border-bottom text-decoration-none hover-bg" style="gap:.75rem;">
                    <div class="text-center flex-shrink-0" style="width:38px;">
                        <div class="fw-bold" style="color:#1B3D8C;font-size:.8rem;">{{ $j->tanggal->format('d') }}</div>
                        <div style="font-size:.65rem;color:#888;">{{ $j->tanggal->isoFormat('MMM') }}</div>
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="small fw-semibold text-dark text-truncate">{{ $j->topik_materi }}</div>
                        <div style="font-size:.72rem;color:#888;">{{ $j->course?->title }} · {{ $j->classroom?->name ?? '-' }}</div>
                    </div>
                    <span class="badge {{ $j->status === 'submitted' ? 'text-bg-success' : 'text-bg-secondary' }} flex-shrink-0" style="font-size:.65rem;">{{ $j->status === 'submitted' ? 'Diajukan' : 'Draft' }}</span>
                </a>
                @empty
                <div class="text-center text-muted py-4 small">Belum ada jurnal.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Kelas yang diampu ----------------------------------------------------}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header" style="background:#f8f9ff;border-bottom:1px solid #e3e8f7;">
                <span class="fw-semibold small" style="color:#1B3D8C;"><i class="bi bi-people me-1"></i>Kelas Diampu</span>
            </div>
            <div class="card-body p-0">
                @forelse($classrooms as $kelas)
                <div class="d-flex align-items-center px-3 py-2 border-bottom" style="gap:.75rem;">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:36px;height:36px;background:#1B3D8C1a;">
                        <i class="bi bi-building small" style="color:#1B3D8C;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="small fw-semibold">{{ $kelas->name }}</div>
                        <div style="font-size:.72rem;color:#888;">{{ $kelas->students_count }} siswa · TA {{ $kelas->academic_year ?? '-' }}</div>
                    </div>
                    <a href="{{ route('nilai.classroom', $kelas) }}" class="btn btn-sm btn-outline-primary" style="font-size:.7rem;">Nilai</a>
                </div>
                @empty
                <div class="text-center text-muted py-4 small">Belum ada kelas.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
.hover-bg:hover { background: #f8f9ff; }
</style>
@endsection
