@extends('layouts.app')
@section('title', isset($prestasi) ? 'Edit Prestasi' : 'Tambah Prestasi Siswa')
@section('heading', isset($prestasi) ? 'Edit Prestasi' : 'Tambah Prestasi Siswa')
@section('content')

<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card border-0 shadow-sm">
<div class="card-body p-4">

<form method="POST"
      action="{{ isset($prestasi) ? route('prestasi.update', $prestasi) : route('prestasi.store') }}">
    @csrf
    @if(isset($prestasi)) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label fw-semibold">Siswa <span class="text-danger">*</span></label>
        <select name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
            <option value="">— Pilih Siswa —</option>
            @foreach($students as $s)
            <option value="{{ $s->id }}"
                {{ old('student_id', $prestasi->student_id ?? $selected?->id) == $s->id ? 'selected' : '' }}>
                {{ $s->name }}{{ $s->nis_nip ? ' ('.$s->nis_nip.')' : '' }}
            </option>
            @endforeach
        </select>
        @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6">
            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
            <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                @foreach($categories as $k => $v)
                <option value="{{ $k }}"
                    {{ old('category', $prestasi->category ?? 'akademik') === $k ? 'selected' : '' }}>
                    {{ $v }}
                </option>
                @endforeach
            </select>
            @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-6">
            <label class="form-label fw-semibold">Tingkat <span class="text-danger">*</span></label>
            <select name="level" class="form-select @error('level') is-invalid @enderror" required>
                @foreach($levels as $k => $v)
                <option value="{{ $k }}"
                    {{ old('level', $prestasi->level ?? 'sekolah') === $k ? 'selected' : '' }}>
                    {{ $v }}
                </option>
                @endforeach
            </select>
            @error('level')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Nama Prestasi / Lomba <span class="text-danger">*</span></label>
        <input type="text" name="title" maxlength="200"
               value="{{ old('title', $prestasi->title ?? '') }}"
               class="form-control @error('title') is-invalid @enderror"
               placeholder="Contoh: Olimpiade Matematika SMA Tingkat Provinsi" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="row g-3 mb-3">
        <div class="col-5">
            <label class="form-label fw-semibold">Peringkat / Hasil</label>
            <input type="text" name="peringkat" maxlength="50"
                   value="{{ old('peringkat', $prestasi->peringkat ?? '') }}"
                   class="form-control" list="peringkat-list"
                   placeholder="Juara 1, Finalis, dll.">
            <datalist id="peringkat-list">
                @foreach(['Juara 1','Juara 2','Juara 3','Harapan 1','Harapan 2','Harapan 3','Finalis','Terbaik','Peserta'] as $opt)
                <option value="{{ $opt }}">
                @endforeach
            </datalist>
        </div>
        <div class="col-7">
            <label class="form-label fw-semibold">Tanggal Kegiatan <span class="text-danger">*</span></label>
            <input type="date" name="event_date"
                   value="{{ old('event_date', isset($prestasi) ? $prestasi->event_date->format('Y-m-d') : today()->format('Y-m-d')) }}"
                   class="form-control @error('event_date') is-invalid @enderror" required>
            @error('event_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Penyelenggara</label>
        <input type="text" name="organizer" maxlength="150"
               value="{{ old('organizer', $prestasi->organizer ?? '') }}"
               class="form-control"
               placeholder="Nama instansi/lembaga penyelenggara">
    </div>

    <div class="mb-4">
        <label class="form-label fw-semibold">Keterangan Tambahan</label>
        <textarea name="description" rows="3" class="form-control"
                  placeholder="Deskripsi singkat, tautan bukti, atau informasi lain...">{{ old('description', $prestasi->description ?? '') }}</textarea>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn" style="background:#1B3D8C;color:#fff;">
            <i class="bi bi-save me-1"></i>
            {{ isset($prestasi) ? 'Perbarui' : 'Simpan Prestasi' }}
        </button>
        <a href="{{ route('prestasi.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>

</div>
</div>
</div>
</div>
@endsection
