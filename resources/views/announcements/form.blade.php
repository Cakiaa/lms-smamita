@extends('layouts.app')
@section('title', isset($announcement) ? 'Edit Pengumuman' : 'Buat Pengumuman')
@section('heading', 'Pengumuman')
@section('content')

<div class="row justify-content-center">
<div class="col-12 col-lg-8">
<div class="card border-0 shadow-sm">
    <div class="card-header" style="background:#1B3D8C;color:#fff;">
        <h6 class="mb-0 fw-bold">
            <i class="bi bi-{{ isset($announcement) ? 'pencil' : 'megaphone' }} me-2"></i>
            {{ isset($announcement) ? 'Edit Pengumuman' : 'Buat Pengumuman Baru' }}
        </h6>
    </div>
    <div class="card-body">
        <form method="POST"
              action="{{ isset($announcement) ? route('announcements.update', $announcement) : route('announcements.store') }}">
            @csrf
            @if(isset($announcement)) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label fw-semibold">Judul <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title', $announcement->title ?? '') }}"
                       required maxlength="200" placeholder="Judul pengumuman...">
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Isi Pengumuman <span class="text-danger">*</span></label>
                <textarea name="content" rows="8" class="form-control @error('content') is-invalid @enderror"
                          required placeholder="Tulis isi pengumuman di sini...">{{ old('content', $announcement->content ?? '') }}</textarea>
                @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Target Penerima</label>
                    <select name="audience" class="form-select">
                        @foreach($audiences as $val => $label)
                        <option value="{{ $val }}" {{ old('audience', $announcement->audience ?? 'all') === $val ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kelas Spesifik <span class="text-muted">(opsional)</span></label>
                    <select name="classroom_id" class="form-select">
                        <option value="">Semua Kelas</option>
                        @foreach($classrooms as $c)
                        <option value="{{ $c->id }}" {{ old('classroom_id', $announcement->classroom_id ?? '') == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Berlaku Hingga <span class="text-muted">(opsional)</span></label>
                    <input type="datetime-local" name="expires_at" class="form-control"
                           value="{{ old('expires_at', isset($announcement->expires_at) ? $announcement->expires_at->format('Y-m-d\TH:i') : '') }}">
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check mb-2">
                        <input type="hidden" name="is_published" value="0">
                        <input type="checkbox" name="is_published" value="1" id="isPub" class="form-check-input"
                               {{ old('is_published', $announcement->is_published ?? true) ? 'checked' : '' }}>
                        <label for="isPub" class="form-check-label fw-semibold">Langsung Publikasikan</label>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-sm px-4" style="background:#1B3D8C;color:#fff;">
                    <i class="bi bi-save me-1"></i>{{ isset($announcement) ? 'Simpan' : 'Terbitkan' }}
                </button>
                <a href="{{ route('announcements.admin') }}" class="btn btn-sm btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>

@endsection
