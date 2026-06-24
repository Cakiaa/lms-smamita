@extends('layouts.app')
@section('title','Input Nilai')
@section('heading','Buku Nilai')
@section('content')

<div class="row g-4">
    {{-- Per Mata Pelajaran ---------------------------------------------------}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header" style="background:#f0f4ff;border-bottom:1px solid #dde4f5;">
                <span class="fw-semibold small" style="color:#1B3D8C;"><i class="bi bi-journal-bookmark me-1"></i>Nilai per Mata Pelajaran</span>
            </div>
            <div class="card-body p-0">
                @forelse($courses as $c)
                <a href="{{ route('nilai.course', $c) }}" class="d-flex align-items-center px-3 py-2 border-bottom text-decoration-none">
                    <div class="flex-grow-1">
                        <div class="small fw-semibold text-dark">{{ $c->title }}</div>
                        <div class="text-muted" style="font-size:.72rem;">{{ $c->enrollments_count }} siswa terdaftar</div>
                    </div>
                    <i class="bi bi-chevron-right text-muted small"></i>
                </a>
                @empty
                <div class="text-center text-muted py-4 small">Belum ada mata pelajaran.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Per Kelas -----------------------------------------------------------}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header" style="background:#f0f4ff;border-bottom:1px solid #dde4f5;">
                <span class="fw-semibold small" style="color:#1B3D8C;"><i class="bi bi-building me-1"></i>Nilai per Kelas</span>
            </div>
            <div class="card-body p-0">
                @forelse($classrooms as $kelas)
                <a href="{{ route('nilai.classroom', $kelas) }}" class="d-flex align-items-center px-3 py-2 border-bottom text-decoration-none">
                    <div class="flex-grow-1">
                        <div class="small fw-semibold text-dark">{{ $kelas->name }}</div>
                        <div class="text-muted" style="font-size:.72rem;">{{ $kelas->students_count }} siswa · TA {{ $kelas->academic_year ?? '-' }}</div>
                    </div>
                    <i class="bi bi-chevron-right text-muted small"></i>
                </a>
                @empty
                <div class="text-center text-muted py-4 small">Belum ada kelas.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
