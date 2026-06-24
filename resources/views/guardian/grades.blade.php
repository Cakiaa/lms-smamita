@extends('layouts.app')
@section('title','Nilai Siswa — '.$child->name)
@section('heading','Nilai Siswa')
@section('content')

{{-- Selector anak --}}
@if($children->count() > 1)
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2 px-3">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="small fw-semibold text-muted">Siswa:</span>
            @foreach($children as $c)
            <a href="{{ route('guardian.grades', ['student_id' => $c->id]) }}"
               class="btn btn-sm {{ $child->id === $c->id ? '' : 'btn-outline-secondary' }}"
               style="{{ $child->id === $c->id ? 'background:#1B3D8C;color:#fff;' : '' }}">
                {{ $c->name }}
            </a>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- Header profil anak --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3 d-flex align-items-center gap-3">
        <span class="avatar flex-shrink-0" style="background:#1B3D8C;font-size:1rem;width:44px;height:44px;">
            {{ $child->initials }}
        </span>
        <div>
            <div class="fw-bold">{{ $child->name }}</div>
            <div class="text-muted small">NIS: {{ $child->nis_nip ?? '-' }}</div>
        </div>
    </div>
</div>

{{-- ── NILAI UJIAN ──────────────────────────────────────────────────────── --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header d-flex align-items-center gap-2"
         style="background:#f0f4ff;font-size:.85rem;font-weight:600;color:#1B3D8C;">
        <i class="bi bi-file-earmark-check me-1"></i>Nilai Ujian Harian & UTS
        <span class="badge text-bg-secondary ms-auto">{{ $attempts->count() }}</span>
    </div>
    @if($attempts->isNotEmpty())
    <div class="table-responsive">
    <table class="table table-hover align-middle mb-0 small">
        <thead style="background:#f8faff;">
            <tr>
                <th>Ujian</th>
                <th class="text-center">Tipe</th>
                <th class="text-center">Nilai</th>
                <th class="text-center">KKM</th>
                <th class="text-center">Keterangan</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attempts as $a)
            @php $lulus = $a->score >= ($a->quiz->passing_score ?? 0); @endphp
            <tr>
                <td class="fw-semibold">{{ $a->quiz->title ?? '-' }}</td>
                <td class="text-center">
                    <span class="badge {{ $a->quiz?->type === 'uts' ? 'text-bg-warning' : 'text-bg-primary' }}">
                        {{ $a->quiz?->type === 'uts' ? 'UTS' : 'Harian' }}
                    </span>
                </td>
                <td class="text-center fw-bold fs-6"
                    style="color:{{ $lulus ? '#16a34a' : '#dc2626' }};">
                    {{ number_format($a->score, 1) }}
                </td>
                <td class="text-center text-muted">{{ $a->quiz->passing_score ?? '-' }}</td>
                <td class="text-center">
                    <span class="badge {{ $lulus ? 'text-bg-success' : 'text-bg-danger' }}">
                        {{ $lulus ? 'Lulus' : 'Belum Lulus' }}
                    </span>
                </td>
                <td class="text-muted text-nowrap">
                    {{ $a->submitted_at ? $a->submitted_at->format('d/m/Y') : '-' }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    @else
    <div class="card-body text-center text-muted py-4 small">Belum ada nilai ujian.</div>
    @endif
</div>

{{-- ── NILAI TUGAS / LKPD ──────────────────────────────────────────────── --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header d-flex align-items-center gap-2"
         style="background:#f0f4ff;font-size:.85rem;font-weight:600;color:#1B3D8C;">
        <i class="bi bi-file-earmark-text me-1"></i>Nilai Tugas / LKPD
        <span class="badge text-bg-secondary ms-auto">{{ $submissions->count() }}</span>
    </div>
    @if($submissions->isNotEmpty())
    <div class="table-responsive">
    <table class="table table-hover align-middle mb-0 small">
        <thead style="background:#f8faff;">
            <tr>
                <th>Tugas</th>
                <th class="text-center">Nilai</th>
                <th class="text-center">Maks</th>
                <th>Feedback</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($submissions as $s)
            <tr>
                <td class="fw-semibold">{{ $s->assignment->title ?? '-' }}</td>
                <td class="text-center fw-bold fs-6"
                    style="color:{{ $s->score >= ($s->assignment->max_score * 0.6) ? '#16a34a' : '#dc2626' }};">
                    {{ number_format($s->score, 1) }}
                </td>
                <td class="text-center text-muted">{{ number_format($s->assignment->max_score ?? 100, 0) }}</td>
                <td class="text-muted" style="max-width:200px;">
                    {{ $s->feedback ? \Str::limit($s->feedback, 60) : '-' }}
                </td>
                <td class="text-muted text-nowrap">
                    {{ $s->submitted_at ? $s->submitted_at->format('d/m/Y') : '-' }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    @else
    <div class="card-body text-center text-muted py-4 small">Belum ada nilai tugas.</div>
    @endif
</div>

{{-- ── NILAI EKSKUL ──────────────────────────────────────────────────────── --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header d-flex align-items-center gap-2"
         style="background:#f0f4ff;font-size:.85rem;font-weight:600;color:#1B3D8C;">
        <i class="bi bi-star-half me-1"></i>Nilai Ekstrakulikuler
        <span class="badge text-bg-secondary ms-auto">{{ $ekskul->count() }}</span>
    </div>
    @if($ekskul->isNotEmpty())
    <div class="table-responsive">
    <table class="table align-middle mb-0 small">
        <thead style="background:#f8faff;">
            <tr>
                <th>Ekstrakulikuler</th>
                <th class="text-center">Tahun Ajaran</th>
                <th class="text-center">Semester</th>
                <th class="text-center">Nilai</th>
                <th class="text-center">Predikat</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ekskul as $e)
            <tr>
                <td class="fw-semibold">{{ $e->extracurricular->name ?? '-' }}</td>
                <td class="text-center">{{ $e->academic_year }}</td>
                <td class="text-center">
                    <span class="badge {{ $e->semester == 1 ? 'text-bg-primary' : 'text-bg-warning' }}">
                        Smt {{ $e->semester }}
                    </span>
                </td>
                <td class="text-center fw-bold" style="color:{{ $e->predikatColor() }};">{{ $e->score }}</td>
                <td class="text-center">
                    <span class="badge" style="background:{{ $e->predikatColor() }};">
                        {{ $e->predikat() }} — {{ $e->predikatLabel() }}
                    </span>
                </td>
                <td class="text-muted">{{ $e->notes ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    @else
    <div class="card-body text-center text-muted py-4 small">Belum ada nilai ekstrakulikuler.</div>
    @endif
</div>

{{-- ── PROGRES MENGAJI ──────────────────────────────────────────────────── --}}
<div class="card border-0 shadow-sm">
    <div class="card-header d-flex align-items-center gap-2"
         style="background:#f0f4ff;font-size:.85rem;font-weight:600;color:#1B3D8C;">
        <i class="bi bi-book-half me-1"></i>Progres Mengaji
    </div>
    @if($mengaji->isNotEmpty())
    <div class="row g-0">
        @foreach($mengaji as $m)
        <div class="col-md-4 border-end">
            <div class="p-3">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi {{ $m->categoryIcon() }}" style="color:{{ $m->categoryColor() }};"></i>
                    <span class="fw-semibold small" style="color:{{ $m->categoryColor() }};">
                        {{ $m->categoryLabel() }}
                    </span>
                </div>
                <div class="fw-bold small">{{ $m->pencapaian }}</div>
                <div class="d-flex align-items-center gap-2 mt-1">
                    <span class="badge" style="background:{{ $m->predikatColor() }};">
                        {{ $m->nilai }} — {{ $m->predikat() }}
                    </span>
                    <span class="text-muted" style="font-size:.7rem;">
                        {{ $m->tanggal->format('d/m/Y') }}
                    </span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="card-body text-center text-muted py-4 small">Belum ada catatan progres mengaji.</div>
    @endif
</div>

@endsection
