@extends('layouts.app')
@section('title','Isi Absensi')
@section('heading','Isi Absensi — ' . $session->title)
@section('content')

@if(session('status'))
    <div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
        {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="mb-3 d-flex gap-2 flex-wrap">
    <span class="badge text-bg-primary">{{ $classroom->name }}</span>
    <span class="badge text-bg-secondary">{{ \Carbon\Carbon::parse($session->opens_at)->format('d/m/Y') }}</span>
    <span class="badge text-bg-info">{{ $classroom->students->count() }} siswa</span>
</div>

{{-- Tombol tandai semua ------------------------------------------------------}}
<div class="mb-3 d-flex gap-2">
    <button type="button" class="btn btn-sm btn-outline-success" onclick="markAll('present')">Semua Hadir</button>
    <button type="button" class="btn btn-sm btn-outline-danger"  onclick="markAll('absent')">Semua Alpa</button>
</div>

<form method="POST" action="{{ route('attendance.saveFill', $session) }}">
    @csrf

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small" id="absensi-table">
                <thead style="background:#f0f4ff;">
                    <tr>
                        <th style="width:32px;">#</th>
                        <th>Nama Siswa</th>
                        <th class="text-center" style="width:80px;">Hadir</th>
                        <th class="text-center" style="width:90px;">Terlambat</th>
                        <th class="text-center" style="width:70px;">Sakit</th>
                        <th class="text-center" style="width:70px;">Izin</th>
                        <th class="text-center" style="width:70px;">Alpa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($classroom->students->sortBy('name') as $i => $siswa)
                    @php $current = $existing[$siswa->id] ?? 'present'; @endphp
                    <tr>
                        <td class="text-muted">{{ $i + 1 }}</td>
                        <td>
                            <div class="fw-semibold">{{ $siswa->name }}</div>
                            <div class="text-muted" style="font-size:.7rem;">{{ $siswa->email }}</div>
                        </td>
                        @foreach(['present'=>'Hadir','late'=>'Terlambat','sick'=>'Sakit','excused'=>'Izin','absent'=>'Alpa'] as $val => $lbl)
                        <td class="text-center">
                            <input type="radio" name="status[{{ $siswa->id }}]" value="{{ $val }}"
                                   class="form-check-input status-radio"
                                   data-uid="{{ $siswa->id }}"
                                   {{ $current === $val ? 'checked' : '' }}>
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3 d-flex gap-2">
        <button class="btn" style="background:#1B3D8C;color:#fff;"><i class="bi bi-save me-1"></i>Simpan Absensi</button>
        <a href="{{ route('attendance.show', $session) }}" class="btn btn-outline-secondary">Lihat Rekap</a>
    </div>
</form>

<script>
function markAll(status) {
    document.querySelectorAll(`input[type=radio][value="${status}"]`).forEach(r => r.checked = true);
}
</script>
@endsection
