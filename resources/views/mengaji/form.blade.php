@extends('layouts.app')
@section('title', isset($mengaji) ? 'Edit Catatan Mengaji' : 'Tambah Catatan Mengaji')
@section('heading', isset($mengaji) ? 'Edit Catatan Mengaji' : 'Tambah Catatan Progres Mengaji')
@section('content')

<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card border-0 shadow-sm">
<div class="card-body p-4">

<form method="POST"
      action="{{ isset($mengaji) ? route('mengaji.update', $mengaji) : route('mengaji.store') }}">
    @csrf
    @if(isset($mengaji)) @method('PUT') @endif
    @if(request('redirect_to'))
        <input type="hidden" name="redirect_to" value="{{ request('redirect_to') }}">
    @endif

    {{-- Siswa --}}
    <div class="mb-3">
        <label class="form-label fw-semibold">Siswa <span class="text-danger">*</span></label>
        <select name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
            <option value="">— Pilih Siswa —</option>
            @foreach($students as $s)
            <option value="{{ $s->id }}"
                {{ old('student_id', $mengaji->student_id ?? $selected?->id) == $s->id ? 'selected' : '' }}>
                {{ $s->name }}{{ $s->nis_nip ? ' ('.$s->nis_nip.')' : '' }}
            </option>
            @endforeach
        </select>
        @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Kategori --}}
    <div class="mb-3">
        <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
        <div class="row g-2">
            @foreach($categories as $key => $label)
            @php
                $color  = \App\Models\QuranProgress::$categoryColors[$key];
                $icon   = \App\Models\QuranProgress::$categoryIcons[$key];
                $active = old('category', $mengaji->category ?? 'tahsin') === $key;
            @endphp
            <div class="col-4">
                <input type="radio" class="btn-check" name="category"
                       id="cat_{{ $key }}" value="{{ $key }}"
                       {{ $active ? 'checked' : '' }} required>
                <label class="btn btn-outline-secondary w-100 py-2" for="cat_{{ $key }}"
                       style="{{ $active ? "background:$color;border-color:$color;color:#fff;" : "border-color:$color;color:$color;" }}">
                    <i class="bi {{ $icon }} d-block fs-5 mb-1"></i>
                    <span class="small fw-semibold">{{ $label }}</span>
                </label>
            </div>
            @endforeach
        </div>
        @error('category')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    {{-- Tanggal --}}
    <div class="mb-3">
        <label class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
        <input type="date" name="tanggal"
               value="{{ old('tanggal', isset($mengaji) ? $mengaji->tanggal->format('Y-m-d') : today()->format('Y-m-d')) }}"
               class="form-control @error('tanggal') is-invalid @enderror" required>
        @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Pencapaian --}}
    <div class="mb-3">
        <label class="form-label fw-semibold">Pencapaian <span class="text-danger">*</span></label>
        <input type="text" name="pencapaian" maxlength="200"
               value="{{ old('pencapaian', $mengaji->pencapaian ?? '') }}"
               class="form-control @error('pencapaian') is-invalid @enderror"
               id="pencapaianInput"
               placeholder="{{ $hints['tahsin'] }}" required>
        <div class="form-text" id="pencapaianHint">Tulis apa yang dicapai pada pertemuan ini.</div>
        @error('pencapaian')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Nilai --}}
    <div class="mb-3">
        <label class="form-label fw-semibold d-flex justify-content-between">
            <span>Nilai <span class="text-danger">*</span></span>
            <span id="nilaiDisplay" class="fw-bold" style="color:#1B3D8C;">75 — Jayyid Jiddan</span>
        </label>
        <input type="range" name="nilai" id="nilaiRange"
               min="0" max="100"
               value="{{ old('nilai', $mengaji->nilai ?? 75) }}"
               class="form-range">
        <div class="d-flex justify-content-between text-muted" style="font-size:.72rem;">
            <span>0 — Maqbul</span>
            <span>56 — Jayyid</span>
            <span>71 — Jayyid Jiddan</span>
            <span>86 — Mumtaz</span>
        </div>
        <input type="number" id="nilaiNumber" min="0" max="100"
               value="{{ old('nilai', $mengaji->nilai ?? 75) }}"
               class="form-control form-control-sm mt-2" style="width:80px;"
               oninput="syncFromNumber(this.value)">
    </div>

    {{-- Keterangan --}}
    <div class="mb-4">
        <label class="form-label fw-semibold">Catatan / Keterangan</label>
        <textarea name="keterangan" rows="3" class="form-control"
                  placeholder="Tajwid, kelancaran, hal yang perlu diperbaiki...">{{ old('keterangan', $mengaji->keterangan ?? '') }}</textarea>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn" style="background:#1B3D8C;color:#fff;">
            <i class="bi bi-save me-1"></i>
            {{ isset($mengaji) ? 'Perbarui' : 'Simpan Catatan' }}
        </button>
        @if(isset($mengaji))
            <a href="{{ route('mengaji.history', $mengaji->student_id) }}"
               class="btn btn-outline-secondary">Batal</a>
        @else
            <a href="{{ route('mengaji.index') }}" class="btn btn-outline-secondary">Batal</a>
        @endif
    </div>
</form>

</div>
</div>
</div>
</div>

<script>
const hints = @json(\App\Models\QuranProgress::$pencapaianHints);
const colors = {
    mumtaz: '#16a34a', jayyidJiddan: '#1B3D8C', jayyid: '#F97316', maqbul: '#dc2626'
};

function predikat(v) {
    if (v >= 86) return { label: v + ' — Mumtaz',        color: colors.mumtaz };
    if (v >= 71) return { label: v + ' — Jayyid Jiddan', color: colors.jayyidJiddan };
    if (v >= 56) return { label: v + ' — Jayyid',        color: colors.jayyid };
    return           { label: v + ' — Maqbul',           color: colors.maqbul };
}

function updateDisplay(v) {
    const p = predikat(parseInt(v));
    const el = document.getElementById('nilaiDisplay');
    el.textContent  = p.label;
    el.style.color  = p.color;
    document.getElementById('nilaiRange').value  = v;
    document.getElementById('nilaiNumber').value = v;
}

function syncFromNumber(v) { updateDisplay(v); }

document.getElementById('nilaiRange').addEventListener('input', e => updateDisplay(e.target.value));
updateDisplay(document.getElementById('nilaiRange').value);

// Update placeholder berdasarkan kategori
document.querySelectorAll('input[name="category"]').forEach(r => {
    r.addEventListener('change', () => {
        const inp  = document.getElementById('pencapaianInput');
        const hint = document.getElementById('pencapaianHint');
        inp.placeholder  = hints[r.value] ?? '';
        hint.textContent = hints[r.value] ?? '';

        // Update warna label aktif
        document.querySelectorAll('label[for^="cat_"]').forEach(lbl => {
            lbl.style.background = '';
            lbl.style.borderColor = '';
            lbl.style.color = '';
        });
    });
});
</script>

@endsection
