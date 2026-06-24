@extends('layouts.app')
@section('title','Absensi')
@section('heading','Absensi Siswa')
@section('content')

@if(session('status'))
    <div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
        {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <span class="text-muted small">{{ $sessions->total() }} sesi ditemukan</span>
    <a href="{{ route('attendance.create') }}" class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
        <i class="bi bi-plus-lg me-1"></i>Buka Sesi Baru
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead style="background:#f0f4ff;">
                <tr>
                    <th>Tanggal</th>
                    <th>Judul / Topik</th>
                    <th class="d-none d-md-table-cell">Kelas</th>
                    <th class="d-none d-lg-table-cell">Mata Pelajaran</th>
                    <th class="text-center">Hadir</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sessions as $s)
                <tr>
                    <td class="text-nowrap">{{ \Carbon\Carbon::parse($s->opens_at)->format('d/m/Y') }}</td>
                    <td>{{ $s->title }}</td>
                    <td class="d-none d-md-table-cell">{{ $s->classroom?->name ?? '-' }}</td>
                    <td class="d-none d-lg-table-cell">{{ $s->course?->title ?? '-' }}</td>
                    <td class="text-center">
                        @php
                            $hadir = $s->attendances()->whereIn('status',['present','late'])->count();
                            $total = $s->attendances()->count();
                        @endphp
                        <span class="badge {{ $total > 0 ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ $hadir }}/{{ $total }}
                        </span>
                    </td>
                    <td class="text-center text-nowrap">
                        <a href="{{ route('attendance.fill',$s) }}" class="btn btn-xs btn-outline-primary me-1" style="font-size:.7rem;padding:.15rem .45rem;">
                            <i class="bi bi-pencil"></i> Isi
                        </a>
                        <a href="{{ route('attendance.show',$s) }}" class="btn btn-xs btn-outline-secondary" style="font-size:.7rem;padding:.15rem .45rem;">
                            <i class="bi bi-eye"></i>
                        </a>
                        <form method="POST" action="{{ route('attendance.destroy',$s) }}" class="d-inline"
                              onsubmit="return confirm('Hapus sesi ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-outline-danger" style="font-size:.7rem;padding:.15rem .45rem;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4"><i class="bi bi-calendar-x d-block fs-3 mb-2 opacity-25"></i>Belum ada sesi absensi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($sessions->hasPages())
    <div class="card-footer">{{ $sessions->links() }}</div>
    @endif
</div>
@endsection
