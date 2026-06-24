@extends('layouts.app')
@section('title', isset($tagihan) ? 'Edit Tagihan' : 'Buat Tagihan')
@section('heading', isset($tagihan) ? 'Edit Tagihan' : 'Buat Tagihan Sekolah')
@section('content')

@php
    $isEdit     = isset($tagihan);
    $typeLabels = \App\Models\SchoolBill::$types;
    $months     = \App\Models\SchoolBill::$months;
@endphp

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('tagihan.manage') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kelola Tagihan
    </a>
</div>

@if($errors->any())
<div class="alert alert-danger small py-2 mb-3">
    <strong>Ada kesalahan:</strong>
    <ul class="mb-0 ps-3">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
    </ul>
</div>
@endif

<form method="POST"
      action="{{ $isEdit ? route('tagihan.update', $tagihan) : route('tagihan.store') }}">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header"><span class="fw-semibold">Detail Tagihan</span></div>
                <div class="card-body">

                    {{-- Siswa --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Siswa <span class="text-danger">*</span>
                            @if(!$isEdit)
                            <span class="text-muted small fw-normal">(boleh pilih lebih dari satu)</span>
                            @endif
                        </label>
                        @if($isEdit)
                        <select name="student_id" class="form-select @error('student_id') is-invalid @enderror">
                            @foreach($students as $s)
                            <option value="{{ $s->id }}" {{ $tagihan->student_id == $s->id ? 'selected' : '' }}>
                                {{ $s->name }}{{ $s->nis_nip ? ' — NIS: '.$s->nis_nip : '' }}
                            </option>
                            @endforeach
                        </select>
                        @else
                        <select name="student_id[]" class="form-select @error('student_id') is-invalid @enderror"
                                multiple size="6">
                            @foreach($students as $s)
                            <option value="{{ $s->id }}"
                                {{ in_array($s->id, (array) old('student_id', [])) ? 'selected' : '' }}>
                                {{ $s->name }}{{ $s->nis_nip ? ' — NIS: '.$s->nis_nip : '' }}
                            </option>
                            @endforeach
                        </select>
                        <div class="form-text">Tahan Ctrl/Cmd untuk memilih beberapa siswa sekaligus.</div>
                        @endif
                        @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Jenis & Judul --}}
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jenis Tagihan <span class="text-danger">*</span></label>
                            <select name="type" class="form-select @error('type') is-invalid @enderror"
                                    onchange="updateTitle(this)">
                                @foreach($typeLabels as $val => $lbl)
                                <option value="{{ $val }}"
                                    {{ old('type', $isEdit ? $tagihan->type : 'spp') === $val ? 'selected' : '' }}>
                                    {{ $lbl }}
                                </option>
                                @endforeach
                            </select>
                            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold" for="title">Keterangan / Nama Tagihan <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title"
                                   class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title', $isEdit ? $tagihan->title : '') }}"
                                   placeholder="Contoh: SPP Bulan Juli 2026">
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    {{-- Jumlah --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="amount">Jumlah (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="amount" id="amount"
                                   class="form-control @error('amount') is-invalid @enderror"
                                   value="{{ old('amount', $isEdit ? (int)$tagihan->amount : '') }}"
                                   min="1000" step="1000" placeholder="0">
                        </div>
                        @error('amount')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    {{-- Catatan --}}
                    <div class="mb-0">
                        <label class="form-label fw-semibold" for="note">
                            Catatan <span class="text-muted small fw-normal">(opsional)</span>
                        </label>
                        <textarea name="note" id="note" rows="2"
                                  class="form-control"
                                  placeholder="Keterangan tambahan…">{{ old('note', $isEdit ? $tagihan->note : '') }}</textarea>
                    </div>

                </div>
            </div>

            <div class="card">
                <div class="card-header"><span class="fw-semibold">Periode & Jatuh Tempo</span></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" for="month">
                                Bulan <span class="text-muted small fw-normal">(opsional)</span>
                            </label>
                            <select name="month" id="month" class="form-select">
                                <option value="">— Tidak ada —</option>
                                @foreach($months as $num => $lbl)
                                <option value="{{ $num }}"
                                    {{ old('month', $isEdit ? $tagihan->month : '') == $num ? 'selected' : '' }}>
                                    {{ $lbl }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" for="year">Tahun <span class="text-danger">*</span></label>
                            <input type="number" name="year" id="year"
                                   class="form-control @error('year') is-invalid @enderror"
                                   value="{{ old('year', $isEdit ? $tagihan->year : now()->year) }}"
                                   min="2020" max="2100">
                            @error('year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" for="due_date">Jatuh Tempo <span class="text-danger">*</span></label>
                            <input type="date" name="due_date" id="due_date"
                                   class="form-control @error('due_date') is-invalid @enderror"
                                   value="{{ old('due_date', $isEdit ? $tagihan->due_date->format('Y-m-d') : '') }}">
                            @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom kanan --}}
        <div class="col-lg-4">
            <div class="card mb-3" style="border-top:3px solid #1B3D8C;">
                <div class="card-body">
                    <div class="small text-muted mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        @if($isEdit)
                            Perubahan akan langsung tersimpan.
                        @else
                            Jika memilih lebih dari satu siswa, tagihan yang sama akan dibuat untuk setiap siswa yang dipilih.
                        @endif
                    </div>

                    @if($isEdit)
                    <div class="small text-muted">
                        <div class="mb-1"><i class="bi bi-person me-1"></i>{{ $tagihan->student->name }}</div>
                        <div><i class="bi bi-circle-fill me-1 text-{{ ['paid'=>'success','overdue'=>'danger','unpaid'=>'warning'][$tagihan->status] }}" style="font-size:.5rem;"></i>
                            {{ ['paid'=>'Lunas','overdue'=>'Jatuh Tempo','unpaid'=>'Belum Lunas'][$tagihan->status] }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn fw-semibold" style="background:#1B3D8C;color:#fff;">
                    <i class="bi bi-floppy me-1"></i>
                    {{ $isEdit ? 'Simpan Perubahan' : 'Buat Tagihan' }}
                </button>
                <a href="{{ route('tagihan.manage') }}" class="btn btn-light">Batal</a>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
const typeTitles = {
    spp:      'SPP Bulan … {{ now()->year }}',
    dsp:      'Dana Sumbangan Pembangunan {{ now()->year }}',
    kegiatan: 'Biaya Kegiatan …',
    seragam:  'Biaya Seragam {{ now()->year }}',
    lainnya:  '',
};
function updateTitle(sel) {
    const titleEl = document.getElementById('title');
    if (!titleEl.value) titleEl.placeholder = typeTitles[sel.value] || 'Keterangan tagihan…';
}
</script>
@endpush

@endsection
