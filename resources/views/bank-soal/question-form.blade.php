@extends('layouts.app')
@section('title', isset($question) ? 'Edit Soal' : 'Tambah Soal')
@section('heading', 'Bank Soal — ' . $bank->name)
@section('content')

<div class="row justify-content-center">
<div class="col-12 col-xl-9">

<div class="card border-0 shadow-sm">
    <div class="card-header" style="background:#1B3D8C;color:#fff;">
        <h6 class="mb-0 fw-bold">
            <i class="bi bi-{{ isset($question) ? 'pencil' : 'plus-lg' }} me-2"></i>
            {{ isset($question) ? 'Edit Soal' : 'Tambah Soal Baru' }}
        </h6>
    </div>
    <div class="card-body">
        <form method="POST"
              action="{{ isset($question)
                ? route('bank-soal.question.update', [$bank, $question])
                : route('bank-soal.question.store', $bank) }}"
              id="questionForm">
            @csrf
            @if(isset($question)) @method('PUT') @endif

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Tipe Soal <span class="text-danger">*</span></label>
                    <select name="type" id="typeSelect" class="form-select form-select-sm" required>
                        @foreach($types as $val => $label)
                        <option value="{{ $val }}" {{ old('type', $question->type ?? 'single') === $val ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Tingkat Kesulitan</label>
                    <select name="difficulty" class="form-select form-select-sm">
                        @foreach($difficulties as $val => $label)
                        <option value="{{ $val }}" {{ old('difficulty', $question->difficulty ?? 'medium') === $val ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Bobot / Skor</label>
                    <input type="number" name="score" class="form-control form-control-sm"
                           min="0" max="100" value="{{ old('score', $question->score ?? 1) }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Pertanyaan / Soal <span class="text-danger">*</span></label>
                <textarea name="content" class="form-control @error('content') is-invalid @enderror"
                          rows="4" required placeholder="Tulis soal di sini...">{{ old('content', $question->content ?? '') }}</textarea>
                @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- === Opsi jawaban (pilihan ganda) === --}}
            <div id="optionsSection">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <label class="form-label fw-semibold small mb-0">Pilihan Jawaban</label>
                    <button type="button" id="addOption"
                            class="btn btn-xs btn-outline-primary" style="font-size:.7rem;padding:.15rem .5rem;">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Opsi
                    </button>
                </div>
                <div class="text-muted mb-2" style="font-size:.72rem;">
                    <i class="bi bi-info-circle me-1"></i>Centang kotak untuk menandai jawaban benar.
                </div>

                <div id="optionsList">
                    @php
                        $existingOptions = isset($question) ? $question->options : collect();
                        $blankCount = max(0, 4 - $existingOptions->count());
                    @endphp

                    @foreach($existingOptions as $idx => $opt)
                    <div class="option-row d-flex gap-2 align-items-center mb-2">
                        <input type="checkbox" name="options[{{ $idx }}][is_correct]"
                               value="1" class="form-check-input correct-check"
                               {{ $opt->is_correct ? 'checked' : '' }}
                               title="Jawaban benar">
                        <input type="text" name="options[{{ $idx }}][content]"
                               class="form-control form-control-sm flex-fill"
                               value="{{ old("options.$idx.content", $opt->content) }}"
                               placeholder="Opsi {{ chr(65+$idx) }}">
                        <button type="button" class="btn btn-xs btn-outline-danger remove-option"
                                style="font-size:.7rem;padding:.15rem .4rem;">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                    @endforeach

                    @for($i = $existingOptions->count(); $i < max($existingOptions->count(), 4); $i++)
                    <div class="option-row d-flex gap-2 align-items-center mb-2">
                        <input type="checkbox" name="options[{{ $i }}][is_correct]"
                               value="1" class="form-check-input correct-check" title="Jawaban benar">
                        <input type="text" name="options[{{ $i }}][content]"
                               class="form-control form-control-sm flex-fill"
                               value="{{ old("options.$i.content") }}"
                               placeholder="Opsi {{ chr(65+$i) }}">
                        <button type="button" class="btn btn-xs btn-outline-danger remove-option"
                                style="font-size:.7rem;padding:.15rem .4rem;">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                    @endfor
                </div>
            </div>

            {{-- === Benar / Salah === --}}
            <div id="trueFalseSection" style="display:none;">
                <label class="form-label fw-semibold small">Jawaban Benar</label>
                @php
                    $tfCorrect = isset($question) ? ($question->options->firstWhere('is_correct', true)?->content ?? 'Benar') : 'Benar';
                @endphp
                <div class="d-flex gap-3">
                    <label class="d-flex align-items-center gap-2">
                        <input type="radio" name="options[0][content]" value="Benar"
                               {{ $tfCorrect === 'Benar' ? 'checked' : '' }}>
                        <input type="hidden" name="options[0][is_correct]" value="1">
                        <span>Benar</span>
                    </label>
                    <label class="d-flex align-items-center gap-2">
                        <input type="radio" name="options[0][content]" value="Salah"
                               {{ $tfCorrect === 'Salah' ? 'checked' : '' }}>
                        <span>Salah</span>
                    </label>
                </div>
            </div>

            {{-- Kunci / Penjelasan --}}
            <div class="mt-3">
                <label class="form-label fw-semibold small">Kunci Jawaban / Penjelasan <span class="text-muted">(opsional)</span></label>
                <textarea name="answer_key" class="form-control" rows="2"
                          placeholder="Penjelasan atau kunci jawaban untuk esai...">{{ old('answer_key', $question->answer_key ?? '') }}</textarea>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-sm px-4" style="background:#1B3D8C;color:#fff;">
                    <i class="bi bi-save me-1"></i>{{ isset($question) ? 'Simpan' : 'Tambah Soal' }}
                </button>
                <a href="{{ route('bank-soal.show', $bank) }}" class="btn btn-sm btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

</div>
</div>

@push('scripts')
<script>
(function () {
    const typeSelect     = document.getElementById('typeSelect');
    const optionsSection = document.getElementById('optionsSection');
    const trueFalse      = document.getElementById('trueFalseSection');
    const optionsList    = document.getElementById('optionsList');
    const addBtn         = document.getElementById('addOption');

    function updateSections() {
        const t = typeSelect.value;
        optionsSection.style.display = (t === 'single' || t === 'multiple') ? '' : 'none';
        trueFalse.style.display      = (t === 'true_false')                  ? '' : 'none';
    }
    typeSelect.addEventListener('change', updateSections);
    updateSections();

    // Single: uncheck others when one is checked
    optionsList.addEventListener('change', function (e) {
        if (!e.target.classList.contains('correct-check')) return;
        if (typeSelect.value === 'single' && e.target.checked) {
            document.querySelectorAll('.correct-check').forEach(cb => {
                if (cb !== e.target) cb.checked = false;
            });
        }
    });

    // Add option
    let counter = optionsList.querySelectorAll('.option-row').length;
    addBtn.addEventListener('click', function () {
        const idx   = counter++;
        const label = String.fromCharCode(65 + idx);
        const div   = document.createElement('div');
        div.className = 'option-row d-flex gap-2 align-items-center mb-2';
        div.innerHTML = `
            <input type="checkbox" name="options[${idx}][is_correct]" value="1"
                   class="form-check-input correct-check" title="Jawaban benar">
            <input type="text" name="options[${idx}][content]"
                   class="form-control form-control-sm flex-fill" placeholder="Opsi ${label}">
            <button type="button" class="btn btn-xs btn-outline-danger remove-option"
                    style="font-size:.7rem;padding:.15rem .4rem;"><i class="bi bi-x"></i></button>`;
        optionsList.appendChild(div);
    });

    // Remove option
    optionsList.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-option');
        if (!btn) return;
        if (optionsList.querySelectorAll('.option-row').length <= 2) return;
        btn.closest('.option-row').remove();
    });
})();
</script>
@endpush

@endsection
