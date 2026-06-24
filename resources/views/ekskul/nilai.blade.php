@extends('layouts.app')
@section('title','Input Nilai Ekskul — '.$ekskul->name)
@section('heading','Input Nilai: '.$ekskul->name)
@section('content')

@if(session('status'))
    <div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
        {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Pilih Periode --}}
<div class="card border-0 shadow-sm mb-3">
<div class="card-body p-3">
<form method="GET" class="row g-2 align-items-end">
    <div class="col-auto">
        <label class="form-label small fw-semibold mb-1">Tahun Ajaran</label>
        <input type="text" name="academic_year" value="{{ $academic_year }}"
               class="form-control form-control-sm" style="width:120px;" placeholder="2025/2026">
    </div>
    <div class="col-auto">
        <label class="form-label small fw-semibold mb-1">Semester</label>
        <select name="semester" class="form-select form-select-sm" style="width:140px;">
            <option value="1" {{ $semester == 1 ? 'selected' : '' }}>Semester 1 (Ganjil)</option>
            <option value="2" {{ $semester == 2 ? 'selected' : '' }}>Semester 2 (Genap)</option>
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-repeat me-1"></i>Tampilkan
        </button>
    </div>
</form>
</div>
</div>

{{-- Panduan predikat --}}
<div class="d-flex gap-2 flex-wrap mb-3" style="font-size:.72rem;">
    @foreach(['A — Sangat Baik (86–100)' => '#16a34a', 'B — Baik (71–85)' => '#1B3D8C', 'C — Cukup (56–70)' => '#F97316', 'D — Perlu Bimbingan (0–55)' => '#dc2626'] as $lbl => $color)
    <span class="badge" style="background:{{ $color }};">{{ $lbl }}</span>
    @endforeach
</div>

<form method="POST" action="{{ route('ekskul.saveNilai', $ekskul) }}">
@csrf
<input type="hidden" name="academic_year" value="{{ $academic_year }}">
<input type="hidden" name="semester" value="{{ $semester }}">

<div class="card border-0 shadow-sm">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0 small">
    <thead style="background:#f0f4ff;">
        <tr>
            <th style="width:36px;" class="text-center d-none d-sm-table-cell">No</th>
            <th>Nama Siswa</th>
            <th style="width:60px;" class="text-center d-none d-md-table-cell">NIS</th>
            <th style="width:90px;" class="text-center">Nilai</th>
            <th style="width:72px;" class="text-center">Predikat</th>
            <th>Catatan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $i => $s)
        @php
            $score = $existingScores[$s->id] ?? null;
            $note  = $existing[$s->id] ?? '';
        @endphp
        <tr>
            <td class="text-center text-muted d-none d-sm-table-cell">{{ $i + 1 }}</td>
            <td class="fw-semibold">
                {{ $s->name }}
                <div class="d-md-none text-muted" style="font-size:.7rem;">{{ $s->nis_nip ?? '' }}</div>
            </td>
            <td class="text-center text-muted d-none d-md-table-cell">{{ $s->nis_nip ?? '-' }}</td>
            <td class="text-center">
                <input type="number" name="scores[{{ $s->id }}]"
                       class="form-control form-control-sm text-center score-inp"
                       min="0" max="100"
                       value="{{ old('scores.'.$s->id, $score) }}"
                       style="width:72px;margin:0 auto;"
                       data-row="{{ $i }}">
            </td>
            <td class="text-center">
                <span class="predikat-badge-{{ $i }} badge"
                      style="min-width:28px; background:#e5e7eb; color:#374151;">
                    {{ $score !== null ? (new \App\Models\ExtracurricularScore(['score' => $score]))->predikat() : '—' }}
                </span>
            </td>
            <td>
                <input type="text" name="notes[{{ $s->id }}]"
                       class="form-control form-control-sm"
                       value="{{ old('notes.'.$s->id, $note) }}"
                       placeholder="Catatan...">
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
<div class="card-footer d-flex gap-2">
    <button type="submit" class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
        <i class="bi bi-save me-1"></i>Simpan Semua Nilai
    </button>
    <a href="{{ route('ekskul.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
</div>
</div>
</form>

<script>
(function() {
    const colors = { A:'#16a34a', B:'#1B3D8C', C:'#F97316', D:'#dc2626' };
    function predikat(v) {
        if (v === '' || v === null) return '—';
        v = parseInt(v);
        if (v >= 86) return 'A';
        if (v >= 71) return 'B';
        if (v >= 56) return 'C';
        return 'D';
    }
    document.querySelectorAll('.score-inp').forEach(inp => {
        function update() {
            const row = inp.dataset.row;
            const p   = predikat(inp.value);
            const el  = document.querySelector('.predikat-badge-' + row);
            if (!el) return;
            el.textContent = p;
            el.style.background = p === '—' ? '#e5e7eb' : colors[p];
            el.style.color = p === '—' ? '#374151' : '#fff';
        }
        inp.addEventListener('input', update);
        update();
    });
})();
</script>

@endsection
