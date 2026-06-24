@extends('layouts.app')
@section('title', isset($quiz) ? 'Edit Ujian' : 'Buat Ujian Baru')
@section('heading', isset($quiz) ? 'Edit Ujian' : 'Buat Ujian Baru')
@section('content')

@php
    $isEdit  = isset($quiz);
    $type    = old('type', $isEdit ? $quiz->type : 'ujian_harian');
    $color   = $type === 'uts' ? '#F97316' : '#1B3D8C';
@endphp

{{-- Breadcrumb --}}
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('quizzes.manage', ['type' => $type]) }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kelola Ujian
    </a>
    <i class="bi bi-chevron-right text-muted small"></i>
    <span class="small text-muted">{{ $isEdit ? 'Edit: ' . $quiz->title : 'Buat Ujian Baru' }}</span>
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
      action="{{ $isEdit ? route('quizzes.update', $quiz) : route('quizzes.store') }}"
      id="quizMetaForm">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="row g-3">

        {{-- ── Kolom Utama ─────────────────────────────────────── --}}
        <div class="col-lg-8">

            {{-- Informasi Dasar --}}
            <div class="card mb-3">
                <div class="card-header"><span class="fw-semibold">Informasi Ujian</span></div>
                <div class="card-body">

                    {{-- Jenis Ujian --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jenis Ujian <span class="text-danger">*</span></label>
                        <div class="d-flex gap-3">
                            <label class="d-flex align-items-center gap-2 p-3 border rounded flex-fill type-radio"
                                   style="cursor:pointer;" data-color="#1B3D8C">
                                <input type="radio" name="type" value="ujian_harian"
                                       class="form-check-input m-0"
                                       {{ $type === 'ujian_harian' ? 'checked' : '' }}
                                       onchange="updateColor(this)">
                                <div>
                                    <div class="fw-semibold small">Ujian Harian</div>
                                    <div class="text-muted" style="font-size:.75rem;">Evaluasi rutin per KD</div>
                                </div>
                            </label>
                            <label class="d-flex align-items-center gap-2 p-3 border rounded flex-fill type-radio"
                                   style="cursor:pointer;" data-color="#F97316">
                                <input type="radio" name="type" value="uts"
                                       class="form-check-input m-0"
                                       {{ $type === 'uts' ? 'checked' : '' }}
                                       onchange="updateColor(this)">
                                <div>
                                    <div class="fw-semibold small">UTS</div>
                                    <div class="text-muted" style="font-size:.75rem;">Ujian Tengah Semester</div>
                                </div>
                            </label>
                        </div>
                        @error('type')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    {{-- Judul --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="title">Judul Ujian <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $isEdit ? $quiz->title : '') }}"
                               placeholder="Contoh: Ujian Harian Bab 3 — Fungsi Kuadrat">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="description">
                            Keterangan <span class="text-muted small fw-normal">(opsional)</span>
                        </label>
                        <textarea name="description" id="description" rows="2"
                                  class="form-control"
                                  placeholder="Petunjuk singkat atau materi yang diujikan…">{{ old('description', $isEdit ? $quiz->description : '') }}</textarea>
                    </div>

                    {{-- Mapel / Kursus --}}
                    @if($courses->isNotEmpty())
                    <div class="mb-0">
                        <label class="form-label fw-semibold" for="course_id">
                            Mata Pelajaran <span class="text-muted small fw-normal">(opsional)</span>
                        </label>
                        <select name="course_id" id="course_id" class="form-select">
                            <option value="">— Tidak terikat mapel —</option>
                            @foreach($courses as $c)
                            <option value="{{ $c->id }}"
                                {{ old('course_id', $isEdit ? $quiz->course_id : '') == $c->id ? 'selected' : '' }}>
                                {{ $c->title }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                </div>
            </div>

            {{-- Pengaturan Pelaksanaan --}}
            <div class="card mb-3">
                <div class="card-header"><span class="fw-semibold">Waktu Pelaksanaan</span></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="start_at">
                                Waktu Mulai <span class="text-muted small fw-normal">(opsional)</span>
                            </label>
                            <input type="datetime-local" name="start_at" id="start_at"
                                   class="form-control @error('start_at') is-invalid @enderror"
                                   value="{{ old('start_at', $isEdit && $quiz->start_at ? $quiz->start_at->format('Y-m-d\TH:i') : '') }}">
                            <div class="form-text">Siswa bisa mulai ab jam ini.</div>
                            @error('start_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="end_at">
                                Waktu Berakhir <span class="text-muted small fw-normal">(opsional)</span>
                            </label>
                            <input type="datetime-local" name="end_at" id="end_at"
                                   class="form-control @error('end_at') is-invalid @enderror"
                                   value="{{ old('end_at', $isEdit && $quiz->end_at ? $quiz->end_at->format('Y-m-d\TH:i') : '') }}">
                            <div class="form-text">Setelah jam ini ujian tutup otomatis.</div>
                            @error('end_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pengaturan Soal --}}
            <div class="card mb-3">
                <div class="card-header"><span class="fw-semibold">Pengaturan Soal</span></div>
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" for="duration_minutes">Durasi (menit) <span class="text-danger">*</span></label>
                            <input type="number" name="duration_minutes" id="duration_minutes"
                                   class="form-control @error('duration_minutes') is-invalid @enderror"
                                   value="{{ old('duration_minutes', $isEdit ? $quiz->duration_minutes : 90) }}"
                                   min="1" max="480">
                            @error('duration_minutes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" for="passing_score">KKM / Nilai Lulus <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="passing_score" id="passing_score"
                                       class="form-control @error('passing_score') is-invalid @enderror"
                                       value="{{ old('passing_score', $isEdit ? $quiz->passing_score : 75) }}"
                                       min="0" max="100" step="0.5">
                                <span class="input-group-text">%</span>
                            </div>
                            @error('passing_score')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" for="max_attempts">Maks. Percobaan <span class="text-danger">*</span></label>
                            <input type="number" name="max_attempts" id="max_attempts"
                                   class="form-control @error('max_attempts') is-invalid @enderror"
                                   value="{{ old('max_attempts', $isEdit ? $quiz->max_attempts : 1) }}"
                                   min="1" max="10">
                            @error('max_attempts')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check">
                            <input type="hidden" name="shuffle_questions" value="0">
                            <input class="form-check-input" type="checkbox" name="shuffle_questions"
                                   id="shuffle_questions" value="1"
                                   {{ old('shuffle_questions', $isEdit ? $quiz->shuffle_questions : false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="shuffle_questions">Acak urutan soal</label>
                        </div>
                        <div class="form-check">
                            <input type="hidden" name="shuffle_options" value="0">
                            <input class="form-check-input" type="checkbox" name="shuffle_options"
                                   id="shuffle_options" value="1"
                                   {{ old('shuffle_options', $isEdit ? $quiz->shuffle_options : false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="shuffle_options">Acak pilihan jawaban</label>
                        </div>
                        <div class="form-check">
                            <input type="hidden" name="show_result" value="0">
                            <input class="form-check-input" type="checkbox" name="show_result"
                                   id="show_result" value="1"
                                   {{ old('show_result', $isEdit ? $quiz->show_result : true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="show_result">Tampilkan hasil ke siswa</label>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ── Kolom Kanan ─────────────────────────────────────── --}}
        <div class="col-lg-4">
            <div class="card mb-3" id="statusCard" style="border-top:3px solid {{ $color }}">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Publikasi</label>
                        <div class="form-check form-switch">
                            <input type="hidden" name="is_published" value="0">
                            <input class="form-check-input" type="checkbox" name="is_published"
                                   id="is_published" value="1" role="switch"
                                   {{ old('is_published', $isEdit ? $quiz->is_published : false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_published">
                                <span id="publishLabel">
                                    {{ old('is_published', $isEdit ? $quiz->is_published : false) ? 'Dipublikasikan' : 'Draft (tidak terlihat siswa)' }}
                                </span>
                            </label>
                        </div>
                    </div>

                    @if($isEdit)
                    <hr class="my-2">
                    <div class="small text-muted mb-1">
                        <i class="bi bi-list-check me-1"></i>
                        Soal: <strong>{{ $quiz->questions()->count() }}</strong>
                    </div>
                    <div class="small text-muted">
                        <i class="bi bi-people me-1"></i>
                        Percobaan: <strong>{{ $quiz->attempts()->count() }}</strong>
                    </div>
                    @endif
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn fw-semibold" id="submitBtn" style="background:{{ $color }};color:#fff;">
                    <i class="bi bi-floppy me-1"></i>
                    {{ $isEdit ? 'Simpan Perubahan' : 'Buat Ujian' }}
                </button>
                @if(!$isEdit)
                <p class="text-center small text-muted mb-0">
                    Setelah disimpan, Anda akan diarahkan ke halaman pengelolaan soal.
                </p>
                @endif
                <a href="{{ route('quizzes.manage', ['type' => $type]) }}" class="btn btn-light">
                    Batal
                </a>
            </div>
        </div>

    </div>
</form>

@push('scripts')
<script>
// Update accent color when quiz type changes
function updateColor(radio) {
    const colors = { ujian_harian: '#1B3D8C', uts: '#F97316' };
    const c = colors[radio.value] || '#1B3D8C';
    document.getElementById('statusCard').style.borderTopColor = c;
    document.getElementById('submitBtn').style.background = c;
}

// Publish toggle label
document.getElementById('is_published').addEventListener('change', function () {
    document.getElementById('publishLabel').textContent = this.checked
        ? 'Dipublikasikan' : 'Draft (tidak terlihat siswa)';
});

// Highlight selected type card
document.querySelectorAll('input[name=type]').forEach(r => {
    const label = r.closest('.type-radio');
    const setActive = () => {
        document.querySelectorAll('.type-radio').forEach(l => l.style.borderColor = '');
        if (r.checked) label.style.borderColor = r.value === 'uts' ? '#F97316' : '#1B3D8C';
    };
    r.addEventListener('change', setActive);
    if (r.checked) setTimeout(setActive, 0);
});
</script>
@endpush

@endsection
