@extends('layouts.app')
@section('title', isset($jurnal) ? 'Edit Jurnal' : 'Tulis Jurnal')
@section('heading', isset($jurnal) ? 'Edit Jurnal Mengajar' : 'Tulis Jurnal Mengajar')
@section('content')

@if($errors->any())
    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

@php $isEdit = isset($jurnal); @endphp

<form method="POST" action="{{ $isEdit ? route('jurnal.update', $jurnal) : route('jurnal.store') }}">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="row g-3">
        {{-- Kiri: identitas ------------------------------------------------}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header" style="background:#f0f4ff;font-size:.8rem;font-weight:600;color:#1B3D8C;">Identitas Pembelajaran</div>
                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                        <select name="course_id" id="course_id" class="form-select" required onchange="loadCp(this.value)">
                            <option value="">-- Pilih --</option>
                            @foreach($courses as $c)
                            <option value="{{ $c->id }}" {{ (old('course_id', $jurnal->course_id ?? '') == $c->id) ? 'selected' : '' }}>{{ $c->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kelas</label>
                        <select name="classroom_id" class="form-select">
                            <option value="">-- Pilih (opsional) --</option>
                            @foreach($classrooms as $k)
                            <option value="{{ $k->id }}" {{ (old('classroom_id', $jurnal->classroom_id ?? '') == $k->id) ? 'selected' : '' }}>{{ $k->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-7">
                            <label class="form-label small fw-semibold">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" class="form-control"
                                   value="{{ old('tanggal', isset($jurnal) ? $jurnal->tanggal->format('Y-m-d') : date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-5">
                            <label class="form-label small fw-semibold">JP <span class="text-danger">*</span></label>
                            <input type="number" name="jam_pelajaran" class="form-control" min="1" max="10"
                                   value="{{ old('jam_pelajaran', $jurnal->jam_pelajaran ?? 2) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Topik Materi <span class="text-danger">*</span></label>
                        <input type="text" name="topik_materi" class="form-control"
                               value="{{ old('topik_materi', $jurnal->topik_materi ?? '') }}" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Hadir</label>
                            <input type="number" name="hadir" class="form-control" min="0"
                                   value="{{ old('hadir', $jurnal->hadir ?? 0) }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Tidak Hadir</label>
                            <input type="number" name="tidak_hadir" class="form-control" min="0"
                                   value="{{ old('tidak_hadir', $jurnal->tidak_hadir ?? 0) }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Capaian Pembelajaran (CP)</label>
                        <div id="cp-list" class="border rounded p-2 bg-light" style="min-height:60px;max-height:160px;overflow-y:auto;">
                            @foreach($cpList ?? [] as $cp)
                            <div class="form-check small">
                                <input class="form-check-input" type="checkbox" name="cp_ids[]"
                                       value="{{ $cp->id }}" id="cp{{ $cp->id }}"
                                       {{ in_array($cp->id, old('cp_ids', $jurnal->cp_ids ?? [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="cp{{ $cp->id }}">
                                    <span class="fw-semibold">{{ $cp->kode }}</span> {{ Str::limit($cp->deskripsi, 60) }}
                                </label>
                            </div>
                            @endforeach
                            @if(empty($cpList ?? []) && !isset($jurnal))
                            <div class="text-muted" style="font-size:.75rem;">Pilih mata pelajaran untuk muat CP.</div>
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft"     {{ old('status', $jurnal->status ?? 'draft') === 'draft'     ? 'selected' : '' }}>Draft</option>
                            <option value="submitted" {{ old('status', $jurnal->status ?? '') === 'submitted' ? 'selected' : '' }}>Ajukan</option>
                        </select>
                    </div>

                </div>
            </div>
        </div>

        {{-- Kanan: kegiatan --------------------------------------------------}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header" style="background:#f0f4ff;font-size:.8rem;font-weight:600;color:#1B3D8C;">Skenario Pembelajaran</div>
                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kegiatan Pendahuluan</label>
                        <textarea name="kegiatan_pendahuluan" class="form-control" rows="3"
                                  placeholder="Apersepsi, motivasi, penyampaian tujuan...">{{ old('kegiatan_pendahuluan', $jurnal->kegiatan_pendahuluan ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kegiatan Inti</label>
                        <textarea name="kegiatan_inti" class="form-control" rows="5"
                                  placeholder="Eksplorasi, diskusi, presentasi, demonstrasi...">{{ old('kegiatan_inti', $jurnal->kegiatan_inti ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kegiatan Penutup</label>
                        <textarea name="kegiatan_penutup" class="form-control" rows="3"
                                  placeholder="Simpulan, refleksi, penugasan, doa...">{{ old('kegiatan_penutup', $jurnal->kegiatan_penutup ?? '') }}</textarea>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Catatan / Refleksi</label>
                        <textarea name="catatan_refleksi" class="form-control" rows="3"
                                  placeholder="Hambatan, hal menarik, rencana perbaikan...">{{ old('catatan_refleksi', $jurnal->catatan_refleksi ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button class="btn" style="background:#1B3D8C;color:#fff;">
                    <i class="bi bi-save me-1"></i>{{ $isEdit ? 'Perbarui Jurnal' : 'Simpan Jurnal' }}
                </button>
                <a href="{{ route('jurnal.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </div>
    </div>
</form>

<script>
async function loadCp(courseId) {
    const box = document.getElementById('cp-list');
    if (!courseId) { box.innerHTML = '<div class="text-muted" style="font-size:.75rem;">Pilih mata pelajaran untuk muat CP.</div>'; return; }

    box.innerHTML = '<div class="text-muted small">Memuat...</div>';
    try {
        const res  = await fetch(`/jurnal/cp-by-course/${courseId}`);
        const list = await res.json();

        if (!list.length) {
            box.innerHTML = '<div class="text-muted" style="font-size:.75rem;">Belum ada CP untuk mapel ini.</div>';
            return;
        }

        box.innerHTML = list.map(cp => `
            <div class="form-check small">
                <input class="form-check-input" type="checkbox" name="cp_ids[]" value="${cp.id}" id="cp${cp.id}">
                <label class="form-check-label" for="cp${cp.id}">
                    <span class="fw-semibold">${cp.kode ?? ''}</span> ${cp.deskripsi.substring(0,70)}${cp.deskripsi.length>70?'…':''}
                </label>
            </div>`).join('');
    } catch { box.innerHTML = '<div class="text-danger small">Gagal memuat CP.</div>'; }
}
</script>
@endsection
