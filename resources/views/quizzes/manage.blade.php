@extends('layouts.app')
@section('title', 'Kelola Ujian')
@section('heading', 'Kelola Ujian')
@section('content')

@php
    $typeColors = ['ujian_harian' => '#1B3D8C', 'uts' => '#F97316'];
    $typeIcons  = ['ujian_harian' => 'bi-file-earmark-check', 'uts' => 'bi-journal-check'];
    $typeLabels = \App\Models\Quiz::$types;
    $color      = $typeColors[$type];
@endphp

@if(session('status'))
<div class="alert alert-success alert-dismissible fade show small py-2">
    {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Header --}}
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
    <div>
        <h5 class="fw-bold mb-0">Kelola Ujian</h5>
        <div class="small text-muted">Buat dan kelola soal ujian untuk siswa.</div>
    </div>
    <a href="{{ route('quizzes.create') }}" class="btn fw-semibold" style="background:{{ $color }};color:#fff;">
        <i class="bi bi-plus-lg me-1"></i>Buat Ujian Baru
    </a>
</div>

{{-- Tab switcher --}}
<ul class="nav nav-pills mb-4">
    @foreach($typeLabels as $key => $label)
    <li class="nav-item me-2">
        <a class="nav-link {{ $type === $key ? 'active' : '' }}"
           href="{{ route('quizzes.manage', ['type' => $key]) }}"
           style="{{ $type === $key ? 'background:'.($typeColors[$key]).';' : '' }}">
            <i class="bi {{ $typeIcons[$key] }} me-1"></i>{{ $label }}
        </a>
    </li>
    @endforeach
</ul>

@if($quizzes->isEmpty())
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi {{ $typeIcons[$type] }} fs-1 d-block mb-2" style="opacity:.2;color:{{ $color }}"></i>
        Belum ada <strong>{{ $typeLabels[$type] }}</strong>.
        <div class="mt-3">
            <a href="{{ route('quizzes.create') }}" class="btn btn-sm" style="background:{{ $color }};color:#fff;">
                <i class="bi bi-plus-lg me-1"></i>Buat Ujian Pertama
            </a>
        </div>
    </div>
</div>
@else

<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter table-hover mb-0">
            <thead>
                <tr>
                    <th>Judul Ujian</th>
                    <th class="d-none d-md-table-cell">Mapel</th>
                    <th class="d-none d-lg-table-cell text-center">Soal</th>
                    <th class="d-none d-lg-table-cell text-center">Durasi</th>
                    <th class="text-center">Status</th>
                    <th class="d-none d-md-table-cell">Waktu Ujian</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($quizzes as $q)
            @php
                $now   = now();
                $open  = (!$q->start_at || $now->gte($q->start_at)) && (!$q->end_at || $now->lte($q->end_at));
                $ended = $q->end_at && $now->gt($q->end_at);
            @endphp
            <tr>
                <td>
                    <div class="fw-semibold">{{ $q->title }}</div>
                    @if($q->description)
                    <div class="small text-muted text-truncate" style="max-width:240px;">{{ $q->description }}</div>
                    @endif
                    {{-- Mobile: show mapel inline --}}
                    @if($q->course)
                    <div class="d-md-none text-muted mt-1" style="font-size:.7rem;">
                        <i class="bi bi-journal-bookmark me-1"></i>{{ $q->course->title }}
                    </div>
                    @endif
                </td>
                <td class="d-none d-md-table-cell small text-muted">
                    {{ $q->course?->title ?? '—' }}
                </td>
                <td class="d-none d-lg-table-cell text-center">
                    <span class="badge bg-light border text-dark">{{ $q->questions_count }}</span>
                </td>
                <td class="d-none d-lg-table-cell text-center small text-muted">{{ $q->duration_minutes }} mnt</td>
                <td class="text-center">
                    @if(!$q->is_published)
                        <span class="badge bg-secondary-lt text-secondary rounded-pill">Draft</span>
                    @elseif($ended)
                        <span class="badge bg-danger-lt text-danger rounded-pill">Selesai</span>
                    @elseif($open)
                        <span class="badge bg-success-lt text-success rounded-pill">Aktif</span>
                    @else
                        <span class="badge bg-warning-lt text-warning rounded-pill">Terjadwal</span>
                    @endif
                </td>
                <td class="d-none d-md-table-cell small text-muted" style="white-space:nowrap;">
                    @if($q->start_at)
                        <div><i class="bi bi-unlock me-1 text-success" style="font-size:.7rem;"></i>{{ $q->start_at->format('d M Y, H:i') }}</div>
                    @endif
                    @if($q->end_at)
                        <div><i class="bi bi-lock me-1 {{ $ended ? 'text-danger' : 'text-secondary' }}" style="font-size:.7rem;"></i><span class="{{ $ended ? 'text-danger' : '' }}">{{ $q->end_at->format('d M Y, H:i') }}</span></div>
                    @endif
                    @if(!$q->start_at && !$q->end_at)
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td class="text-end">
                    <div class="d-flex gap-1 justify-content-end">
                        {{-- Publish toggle --}}
                        <form method="POST" action="{{ route('quizzes.publish', $q) }}">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="btn btn-sm {{ $q->is_published ? 'btn-success' : 'btn-outline-secondary' }}"
                                    title="{{ $q->is_published ? 'Jadikan Draft' : 'Publikasikan' }}">
                                <i class="bi {{ $q->is_published ? 'bi-eye-fill' : 'bi-eye-slash' }}"></i>
                            </button>
                        </form>

                        {{-- Kelola soal --}}
                        <a href="{{ route('quizzes.questions.index', $q) }}"
                           class="btn btn-sm btn-outline-primary" title="Kelola Soal">
                            <i class="bi bi-list-check"></i>
                        </a>

                        {{-- Edit --}}
                        <a href="{{ route('quizzes.edit', $q) }}"
                           class="btn btn-sm btn-outline-secondary" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>

                        {{-- Hapus --}}
                        <form method="POST" action="{{ route('quizzes.destroy', $q) }}"
                              onsubmit="return confirm('Hapus ujian \"{{ addslashes($q->title) }}\"?\nSemua soal dalam ujian ini juga akan dilepas.')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

@if($quizzes->hasPages())
<div class="mt-3">{{ $quizzes->links() }}</div>
@endif

@endif

@endsection
