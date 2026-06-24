@extends('layouts.app')
@section('title','Nilai — ' . $course->title)
@section('heading','Buku Nilai: ' . $course->title)
@section('content')

@if(session('status'))
    <div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
        {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small">{{ $students->count() }} siswa · {{ $assignments->count() }} tugas/ujian</span>
    <a href="{{ route('nilai.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

@if($assignments->isEmpty())
    <div class="alert alert-info small">Belum ada tugas/LKPD/ujian harian untuk mata pelajaran ini.</div>
@else
<div class="card border-0 shadow-sm">
<div class="table-responsive">
<table class="table table-bordered table-hover align-middle mb-0 small" id="gradebook">
    <thead style="background:#f0f4ff;">
        <tr>
            <th style="min-width:160px;position:sticky;left:0;background:#f0f4ff;z-index:2;">Nama Siswa</th>
            @foreach($assignments as $a)
            <th class="text-center" style="min-width:100px;">
                <div class="fw-semibold" title="{{ $a->title }}">{{ Str::limit($a->title,14) }}</div>
                <div style="font-size:.65rem;" class="text-muted">
                    <span class="badge {{ $a->type === 'lkpd' ? 'text-bg-info' : ($a->type === 'ujian_harian' ? 'text-bg-warning' : 'text-bg-secondary') }}">{{ strtoupper($a->type) }}</span>
                    /{{ (int)$a->max_score }}
                </div>
            </th>
            @endforeach
            <th class="text-center">Rata-rata</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $s)
        @php
            $total = 0; $filled = 0;
        @endphp
        <tr>
            <td style="position:sticky;left:0;background:#fff;z-index:1;">
                <div class="fw-semibold">{{ $s->name }}</div>
            </td>
            @foreach($assignments as $a)
            @php
                $sub = $scores["{$s->id}_{$a->id}"] ?? null;
                $total += $sub?->score ?? 0;
                if ($sub?->score !== null) $filled++;
            @endphp
            <td class="text-center p-1">
                @if($sub)
                <div class="input-group input-group-sm" style="width:80px;margin:auto;">
                    <input type="number" min="0" max="{{ $a->max_score }}" step="0.5"
                           class="form-control text-center score-input p-1"
                           value="{{ $sub->score ?? '' }}"
                           data-sub="{{ $sub->id }}"
                           style="font-size:.8rem;">
                </div>
                @else
                <span class="text-muted" style="font-size:.7rem;">—</span>
                @endif
            </td>
            @endforeach
            <td class="text-center fw-semibold" style="color:#1B3D8C;">
                {{ $filled > 0 ? number_format($total / $filled, 1) : '—' }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
</div>

<div class="mt-3 d-flex gap-2">
    <button class="btn btn-sm" style="background:#1B3D8C;color:#fff;" onclick="saveAll()">
        <i class="bi bi-save me-1"></i>Simpan Semua Perubahan
    </button>
    <span id="save-status" class="text-muted small align-self-center"></span>
</div>
@endif

<script>
async function saveAll() {
    const inputs = document.querySelectorAll('.score-input');
    const scores = Array.from(inputs)
        .filter(i => i.value !== '')
        .map(i => ({ submission_id: i.dataset.sub, score: i.value }));

    if (!scores.length) return;

    document.getElementById('save-status').textContent = 'Menyimpan...';
    const res = await fetch('{{ route("nilai.bulk") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ scores })
    });

    const json = await res.json();
    document.getElementById('save-status').textContent = json.ok ? '✓ Tersimpan' : '✗ Gagal';
    setTimeout(() => document.getElementById('save-status').textContent = '', 2500);
}
</script>
@endsection
