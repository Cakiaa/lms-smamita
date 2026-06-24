@extends('layouts.app')
@section('title', isset($supervision) ? 'Edit Supervisi' : 'Tambah Supervisi Guru')
@section('heading', isset($supervision) ? 'Edit Data Supervisi' : 'Input Data Supervisi Guru')
@section('content')

@if($errors->any())
    <div class="alert alert-danger py-2 small">
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form method="POST"
      action="{{ isset($supervision) ? route('supervisions.update', $supervision) : route('supervisions.store') }}">
    @csrf
    @if(isset($supervision)) @method('PUT') @endif

    <div class="row g-3">

        {{-- ── Kiri: Identitas Supervisi ──────────────────────────────────── --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header" style="background:#f0f4ff;font-size:.8rem;font-weight:600;color:#1B3D8C;">
                    Identitas Supervisi
                </div>
                <div class="card-body">

                    {{-- Guru --}}
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Guru yang Disupervisi <span class="text-danger">*</span></label>
                        <select name="supervised_id" class="form-select @error('supervised_id') is-invalid @enderror" required>
                            <option value="">— Pilih Guru —</option>
                            @foreach($teachers as $t)
                            <option value="{{ $t->id }}"
                                {{ old('supervised_id', $supervision->supervised_id ?? $selectedTeacher?->id) == $t->id ? 'selected' : '' }}>
                                {{ $t->name }}{{ $t->nis_nip ? ' ('.$t->nis_nip.')' : '' }}
                            </option>
                            @endforeach
                        </select>
                        @error('supervised_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Tahun Ajaran --}}
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tahun Ajaran <span class="text-danger">*</span></label>
                        <input type="text" name="academic_year" maxlength="10"
                               value="{{ old('academic_year', $supervision->academic_year ?? date('Y').'/'.((int)date('Y')+1)) }}"
                               class="form-control @error('academic_year') is-invalid @enderror"
                               placeholder="2025/2026" required>
                        @error('academic_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Semester --}}
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Semester <span class="text-danger">*</span></label>
                        <div class="d-flex gap-3 pt-1">
                            @foreach([1 => 'Semester 1 (Ganjil)', 2 => 'Semester 2 (Genap)'] as $val => $lbl)
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="semester"
                                       id="sem{{ $val }}" value="{{ $val }}"
                                       {{ old('semester', $supervision->semester ?? 1) == $val ? 'checked' : '' }} required>
                                <label class="form-check-label small" for="sem{{ $val }}">{{ $lbl }}</label>
                            </div>
                            @endforeach
                        </div>
                        @error('semester')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    {{-- Tanggal --}}
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tanggal Supervisi <span class="text-danger">*</span></label>
                        <input type="date" name="supervisi_date"
                               value="{{ old('supervisi_date', isset($supervision) ? $supervision->supervisi_date->format('Y-m-d') : today()->format('Y-m-d')) }}"
                               class="form-control @error('supervisi_date') is-invalid @enderror" required>
                        @error('supervisi_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Status --}}
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft"     {{ old('status', $supervision->status ?? 'draft') === 'draft'     ? 'selected' : '' }}>Draft</option>
                            <option value="submitted" {{ old('status', $supervision->status ?? '') === 'submitted' ? 'selected' : '' }}>Selesai / Finalisasi</option>
                        </select>
                    </div>

                    {{-- Catatan Keseluruhan --}}
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Catatan Keseluruhan</label>
                        <textarea name="overall_notes" rows="4" class="form-control"
                                  placeholder="Catatan umum hasil supervisi, rekomendasi tindak lanjut...">{{ old('overall_notes', $supervision->overall_notes ?? '') }}</textarea>
                    </div>

                </div>
            </div>
        </div>

        {{-- ── Kanan: Penilaian Per Aspek ─────────────────────────────────── --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header d-flex align-items-center justify-content-between"
                     style="background:#f0f4ff;font-size:.8rem;font-weight:600;color:#1B3D8C;">
                    <span>Penilaian Per Aspek <span class="text-muted fw-normal">(Skor 0–100)</span></span>
                    <span class="badge text-bg-info" id="avg-badge">Rata-rata: —</span>
                </div>
                <div class="card-body p-0">

                    {{-- Panduan Predikat --}}
                    <div class="d-flex gap-2 flex-wrap px-3 pt-3 pb-2" style="font-size:.72rem;">
                        @foreach(['Amat Baik' => ['min'=>86,'color'=>'#16a34a'], 'Baik' => ['min'=>71,'color'=>'#1B3D8C'], 'Cukup' => ['min'=>56,'color'=>'#F97316'], 'Kurang' => ['min'=>0,'color'=>'#dc2626']] as $p => $cfg)
                        <span class="badge" style="background:{{ $cfg['color'] }};">{{ $p }} (≥{{ $cfg['min'] }})</span>
                        @endforeach
                    </div>

                    <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0 small">
                        <thead style="background:#f8faff;">
                            <tr>
                                <th style="width:40%;">Aspek Penilaian</th>
                                <th style="width:18%;" class="text-center">Skor (0–100)</th>
                                <th>Catatan Aspek</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($aspects as $key => $label)
                            @php
                                $item      = isset($supervision) ? $supervision->items->firstWhere('aspect_key', $key) : null;
                                $oldScore  = old("scores.$key",  $item?->score  ?? 75);
                                $oldNotes  = old("item_notes.$key", $item?->notes ?? '');
                            @endphp
                            <tr>
                                <td class="fw-semibold" style="background:#fafbff;">
                                    {{ $label }}
                                </td>
                                <td class="text-center">
                                    <input type="number" name="scores[{{ $key }}]"
                                           class="form-control form-control-sm text-center score-input"
                                           min="0" max="100" value="{{ $oldScore }}"
                                           style="width:80px;margin:0 auto;" required>
                                </td>
                                <td>
                                    <input type="text" name="item_notes[{{ $key }}]"
                                           class="form-control form-control-sm"
                                           value="{{ $oldNotes }}"
                                           placeholder="Catatan untuk aspek ini...">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot style="background:#f0f4ff;">
                            <tr>
                                <td class="fw-bold text-end" style="color:#1B3D8C;">Nilai Rata-rata</td>
                                <td class="text-center fw-bold fs-5" id="avg-display" style="color:#1B3D8C;">—</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn" style="background:#1B3D8C;color:#fff;">
                    <i class="bi bi-save me-1"></i>
                    {{ isset($supervision) ? 'Perbarui Supervisi' : 'Simpan Supervisi' }}
                </button>
                <a href="{{ route('supervisions.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </div>

    </div>
</form>

<script>
(function() {
    const inputs  = document.querySelectorAll('.score-input');
    const display = document.getElementById('avg-display');
    const badge   = document.getElementById('avg-badge');

    function calcAvg() {
        let sum = 0, count = 0;
        inputs.forEach(i => {
            const v = parseFloat(i.value);
            if (!isNaN(v)) { sum += v; count++; }
        });
        if (!count) { display.textContent = '—'; badge.textContent = 'Rata-rata: —'; return; }
        const avg = (sum / count).toFixed(1);
        display.textContent = avg;
        badge.textContent   = 'Rata-rata: ' + avg;

        // Warna predikat
        const color = avg >= 86 ? '#16a34a' : avg >= 71 ? '#1B3D8C' : avg >= 56 ? '#F97316' : '#dc2626';
        display.style.color = color;
        badge.style.background = color;
    }

    inputs.forEach(i => i.addEventListener('input', calcAvg));
    calcAvg();
})();
</script>

@endsection
