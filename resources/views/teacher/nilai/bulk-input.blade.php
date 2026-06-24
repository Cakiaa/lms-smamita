@extends('layouts.app')
@section('title','Input Nilai Massal')
@section('heading','Input Nilai Massal')
@section('content')

@if(session('status'))
<div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
    {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Header info tugas --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-2 px-3 d-flex flex-wrap align-items-center gap-3">
        <div>
            <div class="fw-bold" style="color:#1B3D8C;">{{ $assignment->title }}</div>
            <div class="text-muted small">
                {{ $assignment->course?->title ?? '—' }}
                &nbsp;·&nbsp; Tipe: <span class="badge text-bg-secondary">{{ strtoupper($assignment->type ?? '-') }}</span>
                &nbsp;·&nbsp; Nilai Maks: {{ $assignment->max_score ?? 100 }}
                @if($assignment->deadline)
                &nbsp;·&nbsp; Deadline: {{ $assignment->deadline->format('d/m/Y H:i') }}
                @endif
            </div>
        </div>
        <div class="ms-auto d-flex gap-2">
            <a href="{{ route('nilai.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('nilai.bulk-input.save', $assignment) }}">@csrf

<div class="card border-0 shadow-sm">
<div class="card-header d-flex align-items-center justify-content-between" style="background:#1B3D8C;color:#fff;">
    <h6 class="mb-0 fw-bold"><i class="bi bi-input-cursor-text me-2"></i>Daftar Nilai Siswa</h6>
    <span class="badge bg-white text-dark">{{ $students->count() }} siswa</span>
</div>
<div class="table-responsive">
<table class="table table-bordered mb-0 align-middle small">
    <thead style="background:#f0f4ff;">
        <tr>
            <th>#</th>
            <th>Nama Siswa</th>
            <th class="text-center" style="width:120px;">
                Nilai <span class="text-muted fw-normal">(maks {{ $assignment->max_score ?? 100 }})</span>
            </th>
            <th>Feedback (opsional)</th>
            <th class="text-center" style="width:90px;">Status</th>
        </tr>
    </thead>
    <tbody>
    @forelse($students as $i => $student)
    @php $sub = $submissions[$student->id] ?? null; @endphp
    <tr class="{{ $sub?->score !== null ? 'table-success' : '' }}">
        <td class="text-muted">{{ $i+1 }}</td>
        <td class="fw-semibold">{{ $student->name }}</td>
        <td class="p-1">
            <input type="number" name="grades[{{ $student->id }}][score]"
                   class="form-control form-control-sm text-center"
                   value="{{ old("grades.{$student->id}.score", $sub?->score) }}"
                   min="0" max="{{ $assignment->max_score ?? 100 }}" step="0.5"
                   placeholder="—" style="font-size:.82rem;">
        </td>
        <td class="p-1">
            <input type="text" name="grades[{{ $student->id }}][feedback]"
                   class="form-control form-control-sm"
                   value="{{ old("grades.{$student->id}.feedback", $sub?->feedback) }}"
                   placeholder="Komentar..."
                   style="font-size:.8rem;">
        </td>
        <td class="text-center">
            @if($sub?->score !== null)
            <span class="badge text-bg-success" style="font-size:.65rem;">Sudah Dinilai</span>
            @elseif($sub)
            <span class="badge text-bg-warning" style="font-size:.65rem;">Terkumpul</span>
            @else
            <span class="badge text-bg-light border text-muted" style="font-size:.65rem;">Belum Kumpul</span>
            @endif
        </td>
    </tr>
    @empty
    <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada siswa terdaftar.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="card-footer bg-white d-flex align-items-center gap-3">
    <button type="submit" class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
        <i class="bi bi-save me-1"></i>Simpan Semua Nilai
    </button>
    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="fillAll()">
        <i class="bi bi-lightning me-1"></i>Isi Nilai Cepat
    </button>
    <span class="text-muted small">Klik "Isi Nilai Cepat" untuk mengisi semua kolom kosong sekaligus.</span>
</div>
</div>

</form>

<script>
function fillAll() {
    const val = prompt('Masukkan nilai default untuk semua siswa yang belum dinilai:');
    if (val === null || val === '') return;
    document.querySelectorAll('input[name*="[score]"]').forEach(function(inp) {
        if (inp.value === '' || inp.value === null) inp.value = val;
    });
}
</script>

@endsection
