@extends('layouts.app')
@section('title', isset($ekskul) ? 'Edit Ekskul' : 'Tambah Ekstrakulikuler')
@section('heading', isset($ekskul) ? 'Edit Ekstrakulikuler' : 'Tambah Ekstrakulikuler')
@section('content')

<div class="row justify-content-center">
<div class="col-lg-6">
<div class="card border-0 shadow-sm">
<div class="card-body p-4">

<form method="POST"
      action="{{ isset($ekskul) ? route('ekskul.update', $ekskul) : route('ekskul.store') }}">
    @csrf
    @if(isset($ekskul)) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label fw-semibold">Nama Ekstrakulikuler <span class="text-danger">*</span></label>
        <input type="text" name="name" maxlength="100"
               value="{{ old('name', $ekskul->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror"
               placeholder="Contoh: Pramuka, Futsal, Paduan Suara..." required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Guru Pembina</label>
        <select name="pembina_id" class="form-select @error('pembina_id') is-invalid @enderror">
            <option value="">— Tidak ditentukan —</option>
            @foreach($teachers as $t)
            <option value="{{ $t->id }}"
                {{ old('pembina_id', $ekskul->pembina_id ?? '') == $t->id ? 'selected' : '' }}>
                {{ $t->name }}
            </option>
            @endforeach
        </select>
        @error('pembina_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Deskripsi</label>
        <textarea name="description" rows="3" class="form-control"
                  placeholder="Deskripsi singkat ekstrakulikuler...">{{ old('description', $ekskul->description ?? '') }}</textarea>
    </div>

    <div class="mb-4">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                   id="isActive"
                   {{ old('is_active', $ekskul->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="isActive">
                <strong>Ekskul Aktif</strong>
            </label>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn" style="background:#1B3D8C;color:#fff;">
            <i class="bi bi-save me-1"></i>
            {{ isset($ekskul) ? 'Perbarui' : 'Simpan' }}
        </button>
        <a href="{{ route('ekskul.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>

</div>
</div>
</div>
</div>
@endsection
