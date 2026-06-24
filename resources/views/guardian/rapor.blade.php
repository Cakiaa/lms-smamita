@extends('layouts.app')
@section('title','Rapor — '.$child->name)
@section('heading','Rapor Siswa')
@section('content')

@php $mengajiLabels = ['iqra'=>'Iqra','tahsin'=>'Tahsin','tahfidz'=>'Tahfidz']; @endphp

{{-- Selector anak --}}
@if($children->count() > 1)
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2 px-3 d-flex align-items-center gap-2 flex-wrap">
        <span class="small fw-semibold text-muted">Siswa:</span>
        @foreach($children as $c)
        <a href="{{ route('guardian.rapor', ['student_id'=>$c->id]) }}"
           class="btn btn-sm {{ $child->id===$c->id ? '' : 'btn-outline-secondary' }}"
           style="{{ $child->id===$c->id ? 'background:#1B3D8C;color:#fff;' : '' }}">{{ $c->name }}</a>
        @endforeach
    </div>
</div>
@endif

{{-- Toolbar semester --}}
<div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-4">
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('guardian.rapor', ['student_id'=>$child->id,'semester'=>1,'academic_year'=>$academicYear]) }}"
           class="btn btn-sm {{ $semester===1 ? 'btn-primary' : 'btn-outline-secondary' }}">Semester 1</a>
        <a href="{{ route('guardian.rapor', ['student_id'=>$child->id,'semester'=>2,'academic_year'=>$academicYear]) }}"
           class="btn btn-sm {{ $semester===2 ? 'btn-primary' : 'btn-outline-secondary' }}">Semester 2</a>
        <select class="form-select form-select-sm" style="width:130px;"
                onchange="window.location='{{ route('guardian.rapor',['student_id'=>$child->id]) }}?semester={{ $semester }}&academic_year='+this.value">
            @foreach([date('Y').'/'.((int)date('Y')+1), ((int)date('Y')-1).'/'.date('Y')] as $yr)
            <option value="{{ $yr }}" {{ $academicYear===$yr ? 'selected' : '' }}>{{ $yr }}</option>
            @endforeach
        </select>
    </div>
    <a href="{{ route('guardian.rapor-pdf', ['student_id'=>$child->id,'semester'=>$semester,'academic_year'=>$academicYear]) }}"
       class="btn btn-sm btn-danger" target="_blank">
        <i class="bi bi-file-earmark-pdf me-1"></i>Unduh PDF
    </a>
</div>

{{-- Identitas --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="row g-3 align-items-center">
            <div class="col-auto">
                <div class="avatar rounded-circle d-flex align-items-center justify-content-center"
                     style="width:60px;height:60px;background:#1B3D8C;color:#fff;font-size:1.3rem;font-weight:700;">
                    {{ $child->initials }}
                </div>
            </div>
            <div class="col">
                <h5 class="fw-bold mb-1">{{ $child->name }}</h5>
                <div class="text-muted small">
                    NIS: <strong>{{ $child->nis_nip ?? '-' }}</strong>
                    @if($classroom) &nbsp;·&nbsp; Kelas: <strong>{{ $classroom->name }}</strong> @endif
                    &nbsp;·&nbsp; Semester <strong>{{ $semester }}</strong>
                    &nbsp;·&nbsp; TA <strong>{{ $academicYear }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">

    {{-- Nilai Tugas --}}
    <div class="col-lg-6">
    <div class="card border-0 shadow-sm h-100">
        <div class="card-header" style="background:#1B3D8C;color:#fff;">
            <h6 class="mb-0 fw-bold"><i class="bi bi-file-earmark-text me-2"></i>Nilai Tugas / LKPD</h6>
        </div>
        <div class="card-body p-0">
            @if($submissions->isEmpty())
            <div class="text-center text-muted py-4 small">Belum ada tugas yang dinilai.</div>
            @else
            <div class="table-responsive">
            <table class="table table-sm mb-0 small">
                <thead class="table-light"><tr><th>Tugas</th><th class="text-center">Nilai</th></tr></thead>
                <tbody>
                @foreach($submissions->take(10) as $sub)
                <tr>
                    <td class="text-truncate" style="max-width:200px;">{{ $sub->assignment?->title }}</td>
                    <td class="text-center fw-bold" style="color:{{ $sub->score >= 75 ? '#16a34a' : '#dc2626' }};">
                        {{ number_format($sub->score, 0) }}
                    </td>
                </tr>
                @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr><td class="fw-bold">Rata-rata</td>
                    <td class="text-center fw-bold" style="color:#1B3D8C;">{{ $avgTugas ?? '—' }}</td></tr>
                </tfoot>
            </table>
            </div>
            @endif
        </div>
    </div>
    </div>

    {{-- Nilai Ujian --}}
    <div class="col-lg-6">
    <div class="card border-0 shadow-sm h-100">
        <div class="card-header" style="background:#F97316;color:#fff;">
            <h6 class="mb-0 fw-bold"><i class="bi bi-file-earmark-check me-2"></i>Nilai Ujian</h6>
        </div>
        <div class="card-body p-0">
            @if($attempts->isEmpty())
            <div class="text-center text-muted py-4 small">Belum ada nilai ujian.</div>
            @else
            <div class="table-responsive">
            <table class="table table-sm mb-0 small">
                <thead class="table-light"><tr><th>Ujian</th><th class="text-center">Nilai</th><th class="text-center">KKM</th></tr></thead>
                <tbody>
                @foreach($attempts->take(10) as $attempt)
                <tr>
                    <td class="text-truncate" style="max-width:180px;">{{ $attempt->quiz?->title }}</td>
                    <td class="text-center fw-bold"
                        style="color:{{ $attempt->score >= ($attempt->quiz?->passing_score ?? 60) ? '#16a34a' : '#dc2626' }};">
                        {{ number_format($attempt->score, 0) }}
                    </td>
                    <td class="text-center text-muted">{{ (int)($attempt->quiz?->passing_score ?? 60) }}</td>
                </tr>
                @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr><td class="fw-bold" colspan="2">Rata-rata</td>
                    <td class="text-center fw-bold" style="color:#F97316;">{{ $avgUjian ?? '—' }}</td></tr>
                </tfoot>
            </table>
            </div>
            @endif
        </div>
    </div>
    </div>

    {{-- Absensi --}}
    <div class="col-lg-4">
    <div class="card border-0 shadow-sm h-100">
        <div class="card-header" style="background:#16a34a;color:#fff;">
            <h6 class="mb-0 fw-bold"><i class="bi bi-calendar-check me-2"></i>Absensi</h6>
        </div>
        <div class="card-body">
            <div class="row g-2 text-center mb-3">
                @foreach(['present'=>['Hadir','#16a34a'],'late'=>['Terlambat','#F97316'],'absent'=>['Tidak Hadir','#dc2626'],'sick'=>['Sakit','#7c3aed'],'excused'=>['Izin','#0891b2']] as $key => [$label, $color])
                <div class="col-4">
                    <div class="rounded-3 py-2" style="background:{{ $color }}15;border:1.5px solid {{ $color }}40;">
                        <div class="fw-bold" style="color:{{ $color }};">{{ $attendance[$key] }}</div>
                        <div class="text-muted" style="font-size:.65rem;">{{ $label }}</div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="progress mb-1" style="height:10px;">
                <div class="progress-bar" style="width:{{ $attendancePct }}%;background:{{ $attendancePct>=75 ? '#16a34a' : '#dc2626' }};"></div>
            </div>
            <div class="d-flex justify-content-between small">
                <span class="text-muted">Kehadiran</span>
                <span class="fw-bold" style="color:{{ $attendancePct>=75 ? '#16a34a' : '#dc2626' }};">{{ $attendancePct }}%</span>
            </div>
        </div>
    </div>
    </div>

    {{-- Mengaji --}}
    <div class="col-lg-4">
    <div class="card border-0 shadow-sm h-100">
        <div class="card-header" style="background:#0891b2;color:#fff;">
            <h6 class="mb-0 fw-bold"><i class="bi bi-book-half me-2"></i>Progres Mengaji</h6>
        </div>
        <div class="card-body p-0">
            @if($mengaji->isEmpty())
            <div class="text-center text-muted py-4 small">Belum ada catatan mengaji.</div>
            @else
            @foreach($mengajiLabels as $cat => $catLabel)
            @if($m = $mengaji->get($cat))
            <div class="d-flex align-items-center gap-3 px-3 py-2 border-bottom">
                <div><div class="fw-semibold small">{{ $catLabel }}</div>
                <div class="text-muted" style="font-size:.7rem;">{{ $m->pencapaian }}</div></div>
                <div class="ms-auto text-center">
                    <div class="fw-bold" style="color:#0891b2;">{{ $m->nilai }}</div>
                    <div class="text-muted" style="font-size:.65rem;">Nilai</div>
                </div>
            </div>
            @endif
            @endforeach
            @endif
        </div>
    </div>
    </div>

    {{-- Ekskul --}}
    <div class="col-lg-4">
    <div class="card border-0 shadow-sm h-100">
        <div class="card-header" style="background:#7c3aed;color:#fff;">
            <h6 class="mb-0 fw-bold"><i class="bi bi-star-half me-2"></i>Ekstrakulikuler</h6>
        </div>
        <div class="card-body p-0">
            @if($ekskul->isEmpty())
            <div class="text-center text-muted py-4 small">Belum ada nilai ekskul.</div>
            @else
            @foreach($ekskul as $e)
            <div class="d-flex align-items-center gap-2 px-3 py-2 border-bottom">
                <div class="flex-fill">
                    <div class="fw-semibold small">{{ $e->extracurricular?->name }}</div>
                    @if($e->notes)<div class="text-muted" style="font-size:.7rem;">{{ $e->notes }}</div>@endif
                </div>
                <div class="text-center">
                    <div class="fw-bold" style="color:#7c3aed;">{{ $e->score }}</div>
                    <div class="badge" style="font-size:.6rem;background:#7c3aed;">{{ $e->predikat() }}</div>
                </div>
            </div>
            @endforeach
            @endif
        </div>
    </div>
    </div>

    {{-- Prestasi --}}
    @if($prestasi->isNotEmpty())
    <div class="col-12">
    <div class="card border-0 shadow-sm">
        <div class="card-header" style="background:#EA580C;color:#fff;">
            <h6 class="mb-0 fw-bold"><i class="bi bi-trophy me-2"></i>Prestasi</h6>
        </div>
        <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-sm mb-0 small">
            <thead class="table-light"><tr><th>Prestasi</th><th class="d-none d-md-table-cell">Kategori</th><th>Peringkat</th><th class="d-none d-md-table-cell">Tanggal</th></tr></thead>
            <tbody>
            @foreach($prestasi as $p)
            <tr>
                <td class="fw-semibold">{{ $p->title }}</td>
                <td class="d-none d-md-table-cell"><span class="badge" style="background:{{ $p->categoryColor() }};">{{ $p->categoryLabel() }}</span></td>
                <td class="fw-bold" style="color:#F97316;">{{ $p->peringkat ?? '—' }}</td>
                <td class="d-none d-md-table-cell text-muted">{{ $p->event_date->format('d/m/Y') }}</td>
            </tr>
            @endforeach
            </tbody>
        </table>
        </div>
        </div>
    </div>
    </div>
    @endif

</div>
@endsection
