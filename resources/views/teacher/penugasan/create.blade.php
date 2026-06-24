@extends('layouts.app')
@section('title', isset($assignment) ? 'Edit Penugasan' : 'Buat Penugasan')
@section('heading', isset($assignment) ? 'Edit Penugasan' : 'Buat Tugas / LKPD / Ujian Harian')
@section('content')

@if($errors->any())
    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

@php $isEdit = isset($assignment); @endphp

<form method="POST"
      action="{{ $isEdit ? route('assignments.update', $assignment) : route('assignments.store') }}"
      enctype="multipart/form-data">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="row g-3">
        {{-- Kiri: konfigurasi -----------------------------------------------}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header" style="background:#f0f4ff;font-size:.8rem;font-weight:600;color:#1B3D8C;">Pengaturan</div>
                <div class="card-body">

                    {{-- Tipe --}}
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Jenis <span class="text-danger">*</span></label>
                        <div class="d-flex gap-2">
                            @foreach(['tugas'=>'Tugas','lkpd'=>'LKPD','ujian_harian'=>'Ujian Harian'] as $val => $lbl)
                            <div class="form-check flex-fill text-center border rounded p-2 type-opt" style="cursor:pointer;" data-val="{{ $val }}">
                                <input type="radio" name="type" id="type_{{ $val }}" value="{{ $val }}" class="form-check-input d-none"
                                       {{ old('type', $assignment->type ?? 'tugas') === $val ? 'checked' : '' }}>
                                <label for="type_{{ $val }}" class="form-check-label small fw-semibold d-block" style="cursor:pointer;">{{ $lbl }}</label>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mata Pelajaran</label>
                        <select name="course_id" class="form-select">
                            <option value="">-- Pilih (opsional) --</option>
                            @foreach($courses as $c)
                            <option value="{{ $c->id }}" {{ old('course_id', $assignment->course_id ?? '') == $c->id ? 'selected' : '' }}>{{ $c->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kelas</label>
                        <select name="classroom_id" class="form-select">
                            <option value="">-- Pilih (opsional) --</option>
                            @foreach($classrooms as $k)
                            <option value="{{ $k->id }}" {{ old('classroom_id', $assignment->classroom_id ?? '') == $k->id ? 'selected' : '' }}>{{ $k->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Nilai Maks <span class="text-danger">*</span></label>
                            <input type="number" name="max_score" class="form-control" min="1" max="100"
                                   value="{{ old('max_score', $assignment->max_score ?? 100) }}" required>
                        </div>
                        <div class="col-6" id="durasi-field" style="{{ old('type', $assignment->type ?? 'tugas') !== 'ujian_harian' ? 'display:none' : '' }}">
                            <label class="form-label small fw-semibold">Durasi (menit)</label>
                            <input type="number" name="durasi_menit" class="form-control" min="5" max="300"
                                   value="{{ old('durasi_menit', $assignment->durasi_menit ?? 60) }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Waktu Buka <span class="text-muted fw-normal">(opsional)</span></label>
                        <input type="datetime-local" name="open_at" class="form-control"
                               value="{{ old('open_at', isset($assignment->open_at) ? $assignment->open_at->format('Y-m-d\TH:i') : '') }}">
                        <div class="form-text">Siswa hanya bisa melihat & mengumpulkan tugas setelah waktu ini.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Batas Waktu <span class="text-muted fw-normal">(opsional)</span></label>
                        <input type="datetime-local" name="deadline" class="form-control"
                               value="{{ old('deadline', isset($assignment->deadline) ? $assignment->deadline->format('Y-m-d\TH:i') : '') }}">
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="allow_revision" id="allow_revision" value="1"
                                   {{ old('allow_revision', $assignment->allow_revision ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="allow_revision">Izinkan revisi</label>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Lampiran (opsional)</label>
                        <input type="file" name="attachment" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip">
                    </div>
                </div>
            </div>
        </div>

        {{-- Kanan: konten ---------------------------------------------------}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header" style="background:#f0f4ff;font-size:.8rem;font-weight:600;color:#1B3D8C;">Konten</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Judul <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control"
                               value="{{ old('title', $assignment->title ?? '') }}" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Deskripsi / Instruksi</label>
                        <textarea name="description" class="form-control" rows="10"
                                  placeholder="Tuliskan instruksi, soal, atau panduan pengerjaan...">{{ old('description', $assignment->description ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button class="btn" style="background:#1B3D8C;color:#fff;">
                    <i class="bi bi-save me-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Buat' }}
                </button>
                <a href="{{ route('assignments.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </div>
    </div>
</form>

<style>
.type-opt { transition:.15s; }
.type-opt:has(input:checked) { background:#1B3D8C; }
.type-opt:has(input:checked) label { color:#fff !important; }
</style>

<script>
document.querySelectorAll('.type-opt').forEach(opt => {
    opt.addEventListener('click', () => {
        opt.querySelector('input').checked = true;
        updateTypeUI();
    });
});

function updateTypeUI() {
    const type = document.querySelector('input[name=type]:checked')?.value;
    document.getElementById('durasi-field').style.display = (type === 'ujian_harian') ? '' : 'none';
}

updateTypeUI();
</script>
@endsection
