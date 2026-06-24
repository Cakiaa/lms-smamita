@extends('layouts.app')
@section('title', 'Soal: ' . $quiz->title)
@section('heading', 'Kelola Soal')
@section('content')

@php
    $color      = $quiz->type === 'uts' ? '#F97316' : '#1B3D8C';
    $typeLabels = ['single'=>'Pilihan Ganda','multiple'=>'Pilihan Ganda Kompleks','true_false'=>'Salah/Benar','essay'=>'Uraian'];
    $diffLabels = ['easy'=>'Mudah','medium'=>'Sedang','hard'=>'Sulit'];
    $diffColors = ['easy'=>'success','medium'=>'warning','hard'=>'danger'];
@endphp

@if(session('status'))
    <div class="alert alert-success alert-dismissible fade show small py-2">
        {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Header --}}
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <a href="{{ route('quizzes.index', ['type' => $quiz->type]) }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
            <span class="badge rounded-pill" style="background:{{ $color }}1a;color:{{ $color }};">
                {{ $quiz->typeLabel() }}
            </span>
        </div>
        <h5 class="fw-bold mb-0">{{ $quiz->title }}</h5>
        <div class="text-muted small">
            {{ $questions->count() }} soal
            · Total bobot: <strong>{{ number_format($questions->sum(fn($q) => $q->pivot->score ?? $q->score), 1) }}</strong>
        </div>
    </div>
    <a href="{{ route('quizzes.questions.create', $quiz) }}"
       class="btn fw-semibold" style="background:{{ $color }};color:#fff;">
        <i class="bi bi-plus-lg me-1"></i>Tambah Soal
    </a>
</div>

@if($questions->isEmpty())
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-journal-x fs-1 d-block mb-2" style="opacity:.2;color:{{ $color }}"></i>
        Belum ada soal. Klik <strong>Tambah Soal</strong> untuk mulai.
    </div>
</div>
@else

{{-- Daftar Soal --}}
<div id="soalList">
@foreach($questions as $i => $q)
@php
    $pivotScore = $q->pivot->score ?? $q->score;
@endphp
<div class="card mb-2 soal-item" data-id="{{ $q->id }}" style="border-left:3px solid {{ $color }}">
    <div class="card-body py-3">
        <div class="d-flex align-items-start gap-3">

            {{-- Drag handle --}}
            <div class="text-muted mt-1 drag-handle" style="cursor:grab;" title="Seret untuk ubah urutan">
                <i class="bi bi-grip-vertical fs-5"></i>
            </div>

            {{-- Nomor --}}
            <div class="flex-shrink-0 fw-bold text-center" style="width:28px;color:{{ $color }}">
                {{ $i + 1 }}
            </div>

            {{-- Konten --}}
            <div class="flex-fill">
                <div class="d-flex flex-wrap gap-1 mb-1">
                    <span class="badge rounded-pill" style="background:{{ $color }}1a;color:{{ $color }};font-size:.65rem;">
                        {{ $typeLabels[$q->type] ?? $q->type }}
                    </span>
                    <span class="badge bg-{{ $diffColors[$q->difficulty] ?? 'secondary' }}-lt text-{{ $diffColors[$q->difficulty] ?? 'secondary' }} rounded-pill" style="font-size:.65rem;">
                        {{ $diffLabels[$q->difficulty] ?? $q->difficulty }}
                    </span>
                    <span class="badge bg-light border text-dark rounded-pill" style="font-size:.65rem;">
                        <i class="bi bi-star-fill me-1" style="color:#F5A623;font-size:.6rem;"></i>{{ number_format($pivotScore, 1) }} poin
                    </span>
                </div>

                <div class="small fw-semibold text-dark mb-1" style="white-space:pre-line;">
                    {!! Str::limit(strip_tags($q->content), 200) !!}
                </div>

                @if(in_array($q->type, ['single','multiple','true_false']))
                <div class="d-flex flex-wrap gap-2 mt-1">
                    @foreach($q->options as $opt)
                    <span class="badge rounded-pill {{ $opt->is_correct ? 'bg-success' : 'bg-light border text-dark' }}" style="font-size:.7rem;">
                        @if($opt->is_correct)<i class="bi bi-check-lg me-1"></i>@endif{{ $opt->content }}
                    </span>
                    @endforeach
                </div>
                @elseif($q->type === 'essay' && $q->answer_key)
                <div class="small text-muted fst-italic mt-1">
                    <i class="bi bi-key me-1"></i>Kunci: {{ Str::limit($q->answer_key, 80) }}
                </div>
                @endif
            </div>

            {{-- Aksi --}}
            <div class="d-flex gap-1 flex-shrink-0">
                <a href="{{ route('quizzes.questions.edit', [$quiz, $q]) }}"
                   class="btn btn-sm btn-outline-secondary" title="Edit">
                    <i class="bi bi-pencil"></i>
                </a>
                <form method="POST" action="{{ route('quizzes.questions.destroy', [$quiz, $q]) }}"
                      onsubmit="return confirm('Hapus soal ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger" title="Hapus">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endforeach
</div>

<div class="text-end mt-3">
    <a href="{{ route('quizzes.questions.create', $quiz) }}"
       class="btn" style="background:{{ $color }};color:#fff;">
        <i class="bi bi-plus-lg me-1"></i>Tambah Soal Lagi
    </a>
</div>
@endif

@push('scripts')
<script>
// Sortable drag-and-drop (vanilla JS, no library needed for simple lists)
(function () {
    const list = document.getElementById('soalList');
    if (!list) return;

    let dragging = null;

    list.querySelectorAll('.soal-item').forEach(item => {
        const handle = item.querySelector('.drag-handle');
        item.setAttribute('draggable', true);

        item.addEventListener('dragstart', e => {
            dragging = item;
            setTimeout(() => item.style.opacity = '.4', 0);
        });
        item.addEventListener('dragend', () => {
            item.style.opacity = '';
            dragging = null;
            saveOrder();
        });
        item.addEventListener('dragover', e => {
            e.preventDefault();
            const after = getDragAfterElement(list, e.clientY);
            if (after == null) list.appendChild(dragging);
            else list.insertBefore(dragging, after);
        });
    });

    function getDragAfterElement(container, y) {
        const els = [...container.querySelectorAll('.soal-item:not([style*="opacity"])')];
        return els.reduce((closest, el) => {
            const box = el.getBoundingClientRect();
            const offset = y - box.top - box.height / 2;
            return offset < 0 && offset > closest.offset ? { offset, element: el } : closest;
        }, { offset: Number.NEGATIVE_INFINITY }).element;
    }

    function saveOrder() {
        const ids = [...list.querySelectorAll('.soal-item')].map(el => el.dataset.id);
        fetch("{{ route('quizzes.questions.reorder', $quiz) }}", {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
            body: JSON.stringify({ order: ids })
        });
        // Renomor visual
        list.querySelectorAll('.soal-item').forEach((el, i) => {
            const numEl = el.querySelectorAll('.flex-shrink-0.fw-bold')[0];
            if (numEl) numEl.textContent = i + 1;
        });
    }
})();
</script>
@endpush

@endsection
