@extends('layouts.app')
@section('title','Absensi Saya')
@section('heading','Riwayat Kehadiran')
@section('content')

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead style="background:#f0f4ff;">
                <tr>
                    <th>Tanggal</th>
                    <th>Sesi</th>
                    <th>Kelas</th>
                    <th>Mata Pelajaran</th>
                    <th class="text-center">Status</th>
                    <th>Waktu Check-in</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $r)
                @php
                $badge = match($r->status) {
                    'present'  => 'text-bg-success',
                    'late'     => 'text-bg-warning',
                    'sick'     => 'text-bg-info',
                    'excused'  => 'text-bg-secondary',
                    default    => 'text-bg-danger',
                };
                $label = match($r->status) {
                    'present'  => 'Hadir',
                    'late'     => 'Terlambat',
                    'sick'     => 'Sakit',
                    'excused'  => 'Izin',
                    default    => 'Alpa',
                };
                @endphp
                <tr>
                    <td>{{ \Carbon\Carbon::parse($r->session->opens_at)->format('d/m/Y') }}</td>
                    <td>{{ $r->session->title }}</td>
                    <td>{{ $r->session->classroom?->name ?? '-' }}</td>
                    <td>{{ $r->session->course?->title ?? '-' }}</td>
                    <td class="text-center"><span class="badge {{ $badge }}">{{ $label }}</span></td>
                    <td>{{ $r->checked_in_at?->format('H:i') ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data kehadiran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($records->hasPages())
    <div class="card-footer">{{ $records->links() }}</div>
    @endif
</div>
@endsection
