@extends('layouts.app')
@section('title','Jurnal — ' . $jurnal->topik_materi)
@section('heading','Detail Jurnal Mengajar')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex gap-2">
        <span class="badge {{ $jurnal->status === 'submitted' ? 'text-bg-success' : 'text-bg-warning' }}">
            {{ $jurnal->status === 'submitted' ? 'Diajukan' : 'Draft' }}
        </span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('jurnal.edit', $jurnal) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="{{ route('jurnal.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3" style="color:#1B3D8C;">Identitas</h6>
                <dl class="row small mb-0">
                    <dt class="col-5 text-muted">Tanggal</dt>
                    <dd class="col-7">{{ $jurnal->tanggal->isoFormat('dddd, D MMMM Y') }}</dd>
                    <dt class="col-5 text-muted">Mata Pelajaran</dt>
                    <dd class="col-7">{{ $jurnal->course?->title ?? '-' }}</dd>
                    <dt class="col-5 text-muted">Kelas</dt>
                    <dd class="col-7">{{ $jurnal->classroom?->name ?? '-' }}</dd>
                    <dt class="col-5 text-muted">Jam Pelajaran</dt>
                    <dd class="col-7">{{ $jurnal->jam_pelajaran }} JP</dd>
                    <dt class="col-5 text-muted">Topik</dt>
                    <dd class="col-7">{{ $jurnal->topik_materi }}</dd>
                    <dt class="col-5 text-muted">Kehadiran</dt>
                    <dd class="col-7">{{ $jurnal->hadir }} hadir / {{ $jurnal->tidak_hadir }} tidak hadir</dd>
                </dl>
            </div>
        </div>

        @if($cpList->count())
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold mb-2" style="color:#1B3D8C;">Capaian Pembelajaran</h6>
                @foreach($cpList as $cp)
                <div class="mb-2 small p-2 rounded" style="background:#f0f4ff;">
                    <span class="badge text-bg-primary me-1" style="font-size:.65rem;">{{ $cp->kode }}</span>
                    {{ $cp->deskripsi }}
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                @foreach([
                    ['label'=>'Kegiatan Pendahuluan','field'=>'kegiatan_pendahuluan','icon'=>'bi-play-circle'],
                    ['label'=>'Kegiatan Inti','field'=>'kegiatan_inti','icon'=>'bi-activity'],
                    ['label'=>'Kegiatan Penutup','field'=>'kegiatan_penutup','icon'=>'bi-stop-circle'],
                    ['label'=>'Catatan / Refleksi','field'=>'catatan_refleksi','icon'=>'bi-lightbulb'],
                ] as $section)
                @if($jurnal->{$section['field']})
                <div class="mb-3">
                    <h6 class="fw-semibold small mb-1" style="color:#1B3D8C;">
                        <i class="bi {{ $section['icon'] }} me-1"></i>{{ $section['label'] }}
                    </h6>
                    <div class="p-2 rounded small" style="background:#f8f9ff;white-space:pre-line;">{{ $jurnal->{$section['field']} }}</div>
                </div>
                @endif
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
