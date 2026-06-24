@extends('layouts.app')
@section('title','Rekap Absensi')
@section('heading','Rekap — ' . $session->title)
@section('content')

@php
$badgeMap = ['present'=>'success','late'=>'warning','sick'=>'info','excused'=>'secondary','absent'=>'danger'];
$labelMap = ['present'=>'Hadir','late'=>'Terlambat','sick'=>'Sakit','excused'=>'Izin','absent'=>'Alpa'];
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex gap-2 flex-wrap">
        @foreach($summary as $status => $count)
        <span class="badge text-bg-{{ $badgeMap[$status] ?? 'secondary' }}">{{ $labelMap[$status] ?? $status }}: {{ $count }}</span>
        @endforeach
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('attendance.fill', $session) }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="{{ route('attendance.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead style="background:#f0f4ff;">
                <tr>
                    <th>#</th>
                    <th>Nama Siswa</th>
                    <th class="text-center">Status</th>
                    <th>Check-in</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances->sortBy(fn($a)=>$a->user->name) as $i => $a)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $a->user->name }}</td>
                    <td class="text-center">
                        <span class="badge text-bg-{{ $badgeMap[$a->status] ?? 'secondary' }}">{{ $labelMap[$a->status] ?? $a->status }}</span>
                    </td>
                    <td>{{ $a->checked_in_at?->format('H:i') ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
