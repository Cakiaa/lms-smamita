@extends('layouts.app')
@section('title', isset($question) ? 'Edit Soal' : 'Tambah Soal')
@section('heading', isset($question) ? 'Edit Soal' : 'Tambah Soal')

@push('styles')
<style>
.opt-row { transition: background .15s; }
.opt-row:hover { background: #f8f9fa; }
.type-tab { cursor: pointer; border: 2px solid transparent; border-radius: .5rem; padding: .5rem .9rem; font-size: .85rem; display: flex; align-items: center; gap: .4rem; }
.type-tab.active { border-color: var(--quiz-color); color: var(--quiz-color); background: var(--quiz-color-lt); font-weight: 600; }
.type-tab:not(.active) { color: #6c757d; }
.type-tab:not(.active):hover { background: #f1f3f5; }
#options-section { transition: opacity .2s; }
</style>
@endpush

@section('content')

@php
    $isEdit  = isset($question);
    $color   = $quiz->type === 'uts' ? '#F97316' : '#1B3D8C';
    $colorLt = $quiz->type === 'uts' ? '#fff5ee' : '#eff3fb';
    $qType   = old('type', $isEdit ? $question->type : 'single');

    // Load raw options from old() or from the question being edited
    $rawOpts = old('options', $isEdit
        ? $question->options->map(fn($o) => ['content' => $o->content, 'is_correct' => $o->is_correct])->toArray()
        : []);

    // For 'single' type, old() stores the correct answer as 'correct_index' key,
    // not inside each option — extract it then strip non-numeric keys
    $correctIdx = isset($rawOpts['correct_index']) ? (string) $rawOpts['correct_index'] : null;
    $options    = array_values(array_filter($rawOpts, fn($k) => is_numeric($k), ARRAY_FILTER_USE_KEY));

    // Normalize: ensure every option row has both 'content' and 'is_correct'
    $options = array_map(function ($opt, $idx) use ($correctIdx, $qType) {
        if (!is_array($opt)) {
            return ['content' => '', 'is_correct' => false];
        }
        $isCorrect = isset($opt['is_correct'])
            ? (bool) $opt['is_correct']
            : ($qType === 'single' && $correctIdx !== null && (string) $idx === $correctIdx);
        return ['content' => $opt['content'] ?? '', 'is_correct' => $isCorrect];
    }, $options, array_keys($options));

    $tfCorrect = $isEdit && $qType === 'true_false'
        ? ($question->options->firstWhere('content', 'Benar')?->is_correct ? '0' : '1')
        : old('tf_correct', '0');

    // Ensure at least 4 option slots for single/multiple
    if (in_array($qType, ['single', 'multiple']) && count($options) < 4) {
        $options = array_pad($options, 4, ['content' => '', 'is_correct' => false]);
    }
@endphp
<style>:root { --quiz-color: {{ $color }}; --quiz-color-lt: {{ $colorLt }}; }</style>

{{-- Breadcrumb --}}
<div class="d-flex align-items-center gap-2 mb-4 flex-wrap">
    <a href="{{ route('quizzes.index', ['type' => $quiz->type]) }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Daftar Ujian
    </a>
    <i class="bi bi-chevron-right text-muted small"></i>
    <a href="{{ route('quizzes.questions.index', $quiz) }}" class="text-decoration-none small">{{ Str::limit($quiz->title, 40) }}</a>
    <i class="bi bi-chevron-right text-muted small"></i>
    <span class="small text-muted">{{ $isEdit ? 'Edit Soal' : 'Tambah Soal' }}</span>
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
      action="{{ $isEdit ? route('quizzes.questions.update', [$quiz, $question]) : route('quizzes.questions.store', $quiz) }}"
      id="soalForm">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="row g-3">

        {{-- ── Kolom Utama ─────────────────────────────────────── --}}
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-body">

                    {{-- Tipe Soal --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Jenis Soal</label>
                        <div class="d-flex flex-wrap gap-2" id="typeTabs">
                            @foreach(['single'=>['Pilihan Ganda','bi-ui-radios'],'multiple'=>['Pilihan Ganda Kompleks','bi-ui-checks-grid'],'true_false'=>['Salah / Benar','bi-toggle-on'],'essay'=>['Uraian','bi-pencil-square']] as $val => $info)
                            <button type="button" class="type-tab {{ $qType === $val ? 'active' : '' }}"
                                    data-type="{{ $val }}" onclick="setType('{{ $val }}')">
                                <i class="bi {{ $info[1] }}"></i>{{ $info[0] }}
                            </button>
                            @endforeach
                        </div>
                        <input type="hidden" name="type" id="typeInput" value="{{ $qType }}">
                    </div>

                    {{-- Konten Soal --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="content">Pertanyaan <span class="text-danger">*</span></label>
                        <textarea name="content" id="content" rows="4"
                                  class="form-control @error('content') is-invalid @enderror"
                                  placeholder="Tulis pertanyaan di sini…">{{ old('content', $isEdit ? $question->content : '') }}</textarea>
                        @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- ── Opsi Jawaban ─────────────────────────────── --}}
                    <div id="options-section">

                        {{-- Pilihan Ganda / Kompleks --}}
                        <div id="opts-single-multiple" class="{{ in_array($qType, ['single','multiple']) ? '' : 'd-none' }}">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-semibold mb-0">Pilihan Jawaban</label>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addOption()">
                                    <i class="bi bi-plus-sm me-1"></i>Tambah Pilihan
                                </button>
                            </div>
                            <div id="optionList">
                                @foreach($options as $i => $opt)
                                @php $letter = chr(65 + $i); @endphp
                                <div class="opt-row d-flex align-items-center gap-2 mb-2 p-2 rounded border" data-index="{{ $i }}">
                                    <span class="fw-bold text-muted" style="width:22px;flex-shrink:0;">{{ $letter }}</span>
                                    <input type="text" name="options[{{ $i }}][content]"
                                           class="form-control form-control-sm"
                                           placeholder="Pilihan {{ $letter }}"
                                           value="{{ $opt['content'] }}">
                                    <div class="flex-shrink-0 d-flex align-items-center gap-1">
                                        <input type="{{ $qType === 'multiple' ? 'checkbox' : 'radio' }}"
                                               name="{{ $qType === 'multiple' ? 'options['.$i.'][is_correct]' : 'options[correct_index]' }}"
                                               id="correct_{{ $i }}"
                                               class="form-check-input correct-toggle"
                                               value="{{ $i }}"
                                               {{ $opt['is_correct'] ? 'checked' : '' }}
                                               title="Jawaban benar">
                                        <label for="correct_{{ $i }}" class="form-check-label small text-success" title="Tandai benar">
                                            <i class="bi bi-check-circle"></i>
                                        </label>
                                        <button type="button" class="btn btn-sm text-danger p-0 ms-1" onclick="removeOption(this)" title="Hapus">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <div class="small text-muted mt-1">
                                <i class="bi bi-info-circle me-1"></i>
                                <span id="correctHint">Pilih satu jawaban yang benar.</span>
                            </div>
                        </div>

                        {{-- Salah / Benar --}}
                        <div id="opts-true-false" class="{{ $qType === 'true_false' ? '' : 'd-none' }}">
                            <label class="form-label fw-semibold">Jawaban yang Benar</label>
                            <div class="d-flex gap-3">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="tf_correct" id="tf_benar" value="0" {{ $tfCorrect == '0' ? 'checked' : '' }}>
                                    <label class="form-check-label text-success fw-semibold" for="tf_benar">
                                        <i class="bi bi-check-circle me-1"></i>BENAR
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="tf_correct" id="tf_salah" value="1" {{ $tfCorrect == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label text-danger fw-semibold" for="tf_salah">
                                        <i class="bi bi-x-circle me-1"></i>SALAH
                                    </label>
                                </div>
                            </div>
                            {{-- hidden inputs so syncOptions receives it --}}
                            <input type="hidden" name="options[0][content]" value="Benar">
                            <input type="hidden" name="options[1][content]" value="Salah">
                        </div>

                        {{-- Uraian --}}
                        <div id="opts-essay" class="{{ $qType === 'essay' ? '' : 'd-none' }}">
                            <label class="form-label fw-semibold" for="answer_key">Kunci Jawaban / Rubrik <span class="text-muted small">(opsional)</span></label>
                            <textarea name="answer_key" id="answer_key" rows="3"
                                      class="form-control"
                                      placeholder="Tuliskan kunci jawaban atau rubrik penilaian…">{{ old('answer_key', $isEdit ? $question->answer_key : '') }}</textarea>
                            <div class="small text-muted mt-1">
                                <i class="bi bi-info-circle me-1"></i>Soal uraian dinilai secara manual oleh guru.
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        {{-- ── Kolom Kanan ─────────────────────────────────────── --}}
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-body">

                    {{-- Tingkat Kesulitan --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tingkat Kesulitan <span class="text-danger">*</span></label>
                        <select name="difficulty" class="form-select @error('difficulty') is-invalid @enderror">
                            <option value="easy"   {{ old('difficulty', $isEdit ? $question->difficulty : 'medium') === 'easy'   ? 'selected' : '' }}>Mudah</option>
                            <option value="medium" {{ old('difficulty', $isEdit ? $question->difficulty : 'medium') === 'medium' ? 'selected' : '' }}>Sedang</option>
                            <option value="hard"   {{ old('difficulty', $isEdit ? $question->difficulty : 'medium') === 'hard'   ? 'selected' : '' }}>Sulit</option>
                        </select>
                        @error('difficulty')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Bobot / Poin --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="score">Bobot Poin <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="score" id="score"
                                   class="form-control @error('score') is-invalid @enderror"
                                   value="{{ old('score', $isEdit ? $question->score : 1) }}"
                                   min="0.5" max="100" step="0.5">
                            <span class="input-group-text text-muted small">poin</span>
                        </div>
                        @error('score')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Info ujian --}}
                    <div class="rounded p-2 small" style="background:{{ $colorLt }};border:1px solid {{ $color }}33;">
                        <div class="fw-semibold mb-1" style="color:{{ $color }}">
                            <i class="bi bi-info-circle me-1"></i>{{ $quiz->typeLabel() }}
                        </div>
                        <div class="text-muted">{{ $quiz->title }}</div>
                    </div>

                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn fw-semibold" style="background:{{ $color }};color:#fff;">
                    <i class="bi bi-floppy me-1"></i>
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Soal' }}
                </button>
                @if(!$isEdit)
                <button type="submit" form="soalForm" name="_continue" value="1"
                        class="btn btn-outline-secondary">
                    <i class="bi bi-plus-lg me-1"></i>Simpan & Tambah Lagi
                </button>
                @endif
                <a href="{{ route('quizzes.questions.index', $quiz) }}" class="btn btn-light">
                    Batal
                </a>
            </div>
        </div>

    </div>

</form>

@push('scripts')
<script>
// ── Option list logic ────────────────────────────────────────────────────────
let optCount = {{ count($options) }};

function addOption() {
    const list   = document.getElementById('optionList');
    const idx    = optCount++;
    const letter = String.fromCharCode(65 + idx);
    const isMulti = document.getElementById('typeInput').value === 'multiple';
    const row = document.createElement('div');
    row.className = 'opt-row d-flex align-items-center gap-2 mb-2 p-2 rounded border';
    row.dataset.index = idx;
    row.innerHTML = `
        <span class="fw-bold text-muted" style="width:22px;flex-shrink:0;">${letter}</span>
        <input type="text" name="options[${idx}][content]" class="form-control form-control-sm"
               placeholder="Pilihan ${letter}">
        <div class="flex-shrink-0 d-flex align-items-center gap-1">
            <input type="${isMulti ? 'checkbox' : 'radio'}"
                   name="${isMulti ? 'options['+idx+'][is_correct]' : 'options[correct_index]'}"
                   id="correct_${idx}" class="form-check-input correct-toggle"
                   value="${idx}" title="Jawaban benar">
            <label for="correct_${idx}" class="form-check-label small text-success" title="Tandai benar">
                <i class="bi bi-check-circle"></i>
            </label>
            <button type="button" class="btn btn-sm text-danger p-0 ms-1" onclick="removeOption(this)" title="Hapus">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>`;
    list.appendChild(row);
    renumberOptions();
}

function removeOption(btn) {
    const list = document.getElementById('optionList');
    if (list.children.length <= 2) return; // min 2 opsi
    btn.closest('.opt-row').remove();
    renumberOptions();
}

function renumberOptions() {
    const rows = document.querySelectorAll('#optionList .opt-row');
    rows.forEach((row, i) => {
        const letter = String.fromCharCode(65 + i);
        row.querySelector('span').textContent = letter;
        const inp = row.querySelector('input[type=text]');
        if (inp) inp.placeholder = 'Pilihan ' + letter;
    });
}

// ── Type switcher ─────────────────────────────────────────────────────────────
function setType(type) {
    document.getElementById('typeInput').value = type;

    // Update tab highlight
    document.querySelectorAll('.type-tab').forEach(t => {
        t.classList.toggle('active', t.dataset.type === type);
    });

    // Show/hide panels
    document.getElementById('opts-single-multiple').classList.toggle('d-none', !['single','multiple'].includes(type));
    document.getElementById('opts-true-false').classList.toggle('d-none', type !== 'true_false');
    document.getElementById('opts-essay').classList.toggle('d-none', type !== 'essay');

    // Adjust radio vs checkbox for single/multiple
    if (['single','multiple'].includes(type)) {
        const isMulti = type === 'multiple';
        document.getElementById('correctHint').textContent = isMulti
            ? 'Centang semua pilihan yang benar (bisa lebih dari satu).'
            : 'Pilih satu jawaban yang benar.';
        document.querySelectorAll('.correct-toggle').forEach((el, idx) => {
            el.type = isMulti ? 'checkbox' : 'radio';
            el.name = isMulti ? `options[${idx}][is_correct]` : 'options[correct_index]';
        });
    }
}

// ── "Simpan & Tambah Lagi" sets hidden field ─────────────────────────────────
document.getElementById('soalForm').addEventListener('submit', function (e) {
    const clicked = document.activeElement;
    if (clicked && clicked.name === '_continue') {
        const h = document.createElement('input');
        h.type = 'hidden'; h.name = '_continue'; h.value = '1';
        this.appendChild(h);
    }
});
</script>
@endpush

@endsection
