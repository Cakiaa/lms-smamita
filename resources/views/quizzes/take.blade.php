@extends('layouts.app')
@section('title', $quiz->title)
@section('heading', '')

@push('styles')
<style>
/* ── Exam shell ─────────────────────────────────────────────────── */
#examBar {
    position: sticky; top: 0; z-index: 1040;
    background: #fff; border-bottom: 1px solid #dee2e6;
    padding: .5rem 0;
}
.exam-layout { display: grid; grid-template-columns: 1fr 260px; gap: 1.25rem; align-items: start; }
@media (max-width: 768px) { .exam-layout { grid-template-columns: 1fr; } #navSidebar { order: -1; } }

/* ── Question cards ─────────────────────────────────────────────── */
.q-card { scroll-margin-top: 70px; }
.q-card.answered { border-left: 3px solid #17c653; }

/* ── Option rows ────────────────────────────────────────────────── */
.opt-label {
    display: flex; align-items: flex-start; gap: .75rem;
    padding: .65rem .9rem; border-radius: .5rem;
    border: 1px solid #dee2e6; cursor: pointer;
    transition: background .12s, border-color .12s;
    margin-bottom: .4rem;
}
.opt-label:hover { background: #f8f9fa; border-color: #adb5bd; }
.opt-label input[type=radio]:checked  + .opt-body,
.opt-label input[type=checkbox]:checked + .opt-body { color: inherit; }
.opt-label:has(input:checked) { background: var(--quiz-bg); border-color: var(--quiz-color); }
.opt-letter {
    flex-shrink: 0; width: 28px; height: 28px; border-radius: 50%;
    background: #e9ecef; display: flex; align-items: center; justify-content: center;
    font-size: .78rem; font-weight: 700;
}
.opt-label:has(input:checked) .opt-letter { background: var(--quiz-color); color: #fff; }
.opt-body { flex: 1; font-size: .9rem; line-height: 1.5; padding-top: 3px; }

/* ── Navigator ──────────────────────────────────────────────────── */
.nav-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: .3rem; }
.nav-btn {
    aspect-ratio: 1; border: 1.5px solid #dee2e6; border-radius: .35rem;
    background: #fff; font-size: .75rem; font-weight: 600; cursor: pointer;
    transition: background .12s, border-color .12s;
}
.nav-btn:hover { background: #f1f3f5; }
.nav-btn.answered { background: var(--quiz-color); border-color: var(--quiz-color); color: #fff; }
.nav-btn.current { outline: 2px solid var(--quiz-color); outline-offset: 1px; }

/* ── Timer ──────────────────────────────────────────────────────── */
#timerBox { font-variant-numeric: tabular-nums; min-width: 80px; text-align: center; }
#timerBox.warn { background: #fff3cd !important; color: #7d5a00 !important; }
#timerBox.danger { background: #f8d7da !important; color: #842029 !important; animation: pulse 1s infinite; }
@keyframes pulse { 0%,100% { opacity:1; } 50% { opacity:.6; } }

/* ── Essay ──────────────────────────────────────────────────────── */
.essay-box { resize: vertical; min-height: 100px; }

/* ── True/False ─────────────────────────────────────────────────── */
.tf-btn {
    flex: 1; padding: .6rem; border-radius: .5rem; border: 1.5px solid #dee2e6;
    font-weight: 700; cursor: pointer; background: #fff; transition: all .12s;
    display: flex; align-items: center; justify-content: center; gap: .4rem;
}
.tf-btn.benar:has(input:checked) { background: #d1fae5; border-color: #17c653; color: #0a7040; }
.tf-btn.salah:has(input:checked) { background: #fee2e2; border-color: #dc3545; color: #842029; }
</style>
@endpush

@section('content')

@php
    $color    = $quiz->type === 'uts' ? '#F97316' : '#1B3D8C';
    $colorBg  = $quiz->type === 'uts' ? '#fff5ee' : '#eff3fb';
    $saved    = $existing->autosave ?? [];
    $letters  = range('A', 'Z');
@endphp
<style>:root { --quiz-color:{{ $color }}; --quiz-bg:{{ $colorBg }}; }</style>

{{-- ── Sticky Top Bar ───────────────────────────────────────────── --}}
<div id="examBar">
    <div class="container-xl">
        <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">

            <div class="d-flex align-items-center gap-2 min-w-0">
                <span class="badge rounded-pill fw-semibold" style="background:{{ $color }}1a;color:{{ $color }};">
                    {{ $quiz->typeLabel() }}
                </span>
                <span class="fw-semibold text-truncate small">{{ $quiz->title }}</span>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="small text-muted" id="saveStatus">
                    <i class="bi bi-cloud-check me-1"></i>Auto-save aktif
                </div>
                <span id="timerBox" class="badge fs-6 px-3 py-2"
                      style="background:{{ $color }};color:#fff;">
                    <i class="bi bi-clock me-1"></i><span id="timer">--:--</span>
                </span>
            </div>

        </div>
    </div>
</div>

{{-- ── Progress bar ──────────────────────────────────────────────── --}}
<div class="progress mb-3" style="height:4px;border-radius:0;">
    <div id="progressBar" class="progress-bar" role="progressbar" style="width:0%;background:{{ $color }}"></div>
</div>

{{-- ── Main Layout ──────────────────────────────────────────────── --}}
<div class="exam-layout">

    {{-- ── Questions ──────────────────────────────────────────────── --}}
    <div>
        <form id="quizForm" method="POST" action="{{ route('quizzes.submit', $existing) }}">
            @csrf

            @foreach($questions as $i => $q)
            @php
                $qId = $q->id;
                $savedVal = $saved[$qId] ?? null;
            @endphp

            <div class="card mb-3 q-card {{ $savedVal ? 'answered' : '' }}" id="q{{ $qId }}" data-qid="{{ $qId }}">
                <div class="card-body">

                    {{-- Question header --}}
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold fs-5" style="color:{{ $color }};">{{ $i + 1 }}</span>
                            <span class="badge rounded-pill text-muted bg-light border" style="font-size:.65rem;">
                                @if($q->type === 'single') Pilihan Ganda
                                @elseif($q->type === 'multiple') Pilihan Ganda Kompleks
                                @elseif($q->type === 'true_false') Salah / Benar
                                @else Uraian
                                @endif
                            </span>
                        </div>
                        <span class="badge text-muted bg-light border" style="font-size:.65rem;" title="Bobot">
                            <i class="bi bi-star me-1"></i>{{ number_format($q->pivot->score ?? $q->score, 1) }} poin
                        </span>
                    </div>

                    {{-- Question content --}}
                    <div class="fw-semibold mb-3" style="line-height:1.6;">
                        {!! $q->content !!}
                    </div>

                    @if($q->image)
                    <img src="{{ Storage::url($q->image) }}"
                         class="img-fluid rounded mb-3" style="max-height:280px;">
                    @endif

                    {{-- ── Pilihan Ganda (single) ────────────────── --}}
                    @if($q->type === 'single')
                        @foreach($q->options as $j => $opt)
                        <label class="opt-label d-flex">
                            <input type="radio" class="d-none q-input"
                                   name="answers[{{ $qId }}]"
                                   value="{{ $opt->id }}"
                                   {{ (string)($savedVal) === (string)$opt->id ? 'checked' : '' }}>
                            <span class="opt-letter">{{ $letters[$j] }}</span>
                            <span class="opt-body">{!! $opt->content !!}</span>
                        </label>
                        @endforeach

                    {{-- ── Pilihan Ganda Kompleks (multiple) ────────── --}}
                    @elseif($q->type === 'multiple')
                        @php $savedArr = is_array($savedVal) ? array_map('strval', $savedVal) : []; @endphp
                        @foreach($q->options as $j => $opt)
                        <label class="opt-label d-flex">
                            <input type="checkbox" class="d-none q-input"
                                   name="answers[{{ $qId }}][]"
                                   value="{{ $opt->id }}"
                                   {{ in_array((string)$opt->id, $savedArr) ? 'checked' : '' }}>
                            <span class="opt-letter">{{ $letters[$j] }}</span>
                            <span class="opt-body">{!! $opt->content !!}</span>
                        </label>
                        @endforeach
                        <div class="small text-muted mt-1">
                            <i class="bi bi-info-circle me-1"></i>Pilih semua jawaban yang benar.
                        </div>

                    {{-- ── Salah / Benar ─────────────────────────────── --}}
                    @elseif($q->type === 'true_false')
                        @php
                            $benarOpt = $q->options->firstWhere('content', 'Benar');
                            $salahOpt = $q->options->firstWhere('content', 'Salah');
                        @endphp
                        <div class="d-flex gap-2 mt-1">
                            <label class="tf-btn benar">
                                <input type="radio" class="d-none q-input"
                                       name="answers[{{ $qId }}]"
                                       value="{{ $benarOpt?->id }}"
                                       {{ $benarOpt && (string)$savedVal === (string)$benarOpt->id ? 'checked' : '' }}>
                                <i class="bi bi-check-circle-fill text-success"></i> BENAR
                            </label>
                            <label class="tf-btn salah">
                                <input type="radio" class="d-none q-input"
                                       name="answers[{{ $qId }}]"
                                       value="{{ $salahOpt?->id }}"
                                       {{ $salahOpt && (string)$savedVal === (string)$salahOpt->id ? 'checked' : '' }}>
                                <i class="bi bi-x-circle-fill text-danger"></i> SALAH
                            </label>
                        </div>

                    {{-- ── Uraian (essay) ─────────────────────────────── --}}
                    @else
                        <textarea class="form-control essay-box q-input"
                                  name="answers[{{ $qId }}]"
                                  rows="5"
                                  placeholder="Tulis jawaban Anda di sini…">{{ is_string($savedVal) ? $savedVal : '' }}</textarea>
                        <div class="text-end mt-1 small text-muted">
                            <i class="bi bi-pencil me-1"></i>Dinilai manual oleh guru.
                        </div>
                    @endif

                </div>
            </div>
            @endforeach

            {{-- ── Submit ─────────────────────────────────────────── --}}
            <div class="card" style="border-top:3px solid {{ $color }}">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                        <div class="small">
                            <span class="fw-semibold" id="answeredCount">0</span> /
                            {{ $questions->count() }} soal dijawab
                        </div>
                        <div id="unansweredAlert" class="small text-danger d-none">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            Masih ada soal yang belum dijawab.
                        </div>
                    </div>

                    <button type="submit" id="submitBtn"
                            class="btn w-100 fw-semibold"
                            style="background:{{ $color }};color:#fff;">
                        <i class="bi bi-send-fill me-2"></i>Selesai &amp; Kumpulkan
                    </button>
                    <div class="text-center small text-muted mt-2">
                        <i class="bi bi-shield-lock me-1"></i>Jawaban tidak dapat diubah setelah dikumpulkan.
                    </div>
                </div>
            </div>

        </form>
    </div>

    {{-- ── Navigator Sidebar ────────────────────────────────────── --}}
    <div id="navSidebar">
        <div class="card" style="position:sticky;top:70px;">
            <div class="card-header py-2" style="background:{{ $color }};color:#fff;">
                <span class="fw-semibold small">Navigasi Soal</span>
                <span class="float-end small" id="navProgress">0/{{ $questions->count() }}</span>
            </div>
            <div class="card-body p-2">
                <div class="nav-grid" id="navGrid">
                    @foreach($questions as $i => $q)
                    <button type="button"
                            class="nav-btn {{ ($saved[$q->id] ?? null) ? 'answered' : '' }}"
                            id="nav{{ $q->id }}"
                            onclick="scrollTo('{{ $q->id }}')">
                        {{ $i + 1 }}
                    </button>
                    @endforeach
                </div>
                <div class="d-flex gap-2 mt-2 small text-muted">
                    <span class="d-flex align-items-center gap-1">
                        <span style="width:12px;height:12px;background:{{ $color }};border-radius:2px;display:inline-block;"></span>Dijawab
                    </span>
                    <span class="d-flex align-items-center gap-1">
                        <span style="width:12px;height:12px;background:#dee2e6;border-radius:2px;display:inline-block;"></span>Belum
                    </span>
                </div>
            </div>
            @if($quiz->duration_minutes)
            <div class="card-footer py-2 text-center small text-muted">
                <i class="bi bi-clock me-1"></i>Durasi: {{ $quiz->duration_minutes }} menit
            </div>
            @endif
        </div>
    </div>

</div>

@push('scripts')
<script>
(function () {
    const QUIZ_COLOR   = '{{ $color }}';
    const DURATION_SEC = {{ $quiz->duration_minutes }} * 60;
    const STARTED_AT   = new Date("{{ $existing->started_at->toIso8601String() }}").getTime();
    const CSRF         = document.querySelector('meta[name=csrf-token]').content;
    const AUTOSAVE_URL = "{{ route('quizzes.autosave', $existing) }}";
    const form         = document.getElementById('quizForm');
    const timerEl      = document.getElementById('timer');
    const timerBox     = document.getElementById('timerBox');
    const saveStatus   = document.getElementById('saveStatus');
    const progressBar  = document.getElementById('progressBar');
    const answeredCount = document.getElementById('answeredCount');
    const navProgress  = document.getElementById('navProgress');
    const totalQ       = {{ $questions->count() }};

    // ── Timer ──────────────────────────────────────────────────────
    function tick() {
        const elapsed = Math.floor((Date.now() - STARTED_AT) / 1000);
        let left = DURATION_SEC - elapsed;
        if (left <= 0) { left = 0; form.submit(); }

        const m = String(Math.floor(left / 60)).padStart(2, '0');
        const s = String(left % 60).padStart(2, '0');
        timerEl.textContent = m + ':' + s;

        timerBox.classList.remove('warn', 'danger');
        if (left < 60) timerBox.classList.add('danger');
        else if (left < 300) timerBox.classList.add('warn');
    }
    setInterval(tick, 1000); tick();

    // ── Answer tracking ────────────────────────────────────────────
    function isAnswered(qCard) {
        const qid = qCard.dataset.qid;
        const inputs = qCard.querySelectorAll('.q-input');
        return [...inputs].some(inp => {
            if (inp.type === 'radio' || inp.type === 'checkbox') return inp.checked;
            return inp.value.trim().length > 0;
        });
    }

    function updateCard(qCard) {
        const answered = isAnswered(qCard);
        qCard.classList.toggle('answered', answered);
        const navBtn = document.getElementById('nav' + qCard.dataset.qid);
        if (navBtn) navBtn.classList.toggle('answered', answered);
        updateProgress();
    }

    function updateProgress() {
        const cards = document.querySelectorAll('.q-card');
        let count = 0;
        cards.forEach(c => { if (isAnswered(c)) count++; });
        const pct = totalQ > 0 ? Math.round(count / totalQ * 100) : 0;
        progressBar.style.width = pct + '%';
        answeredCount.textContent = count;
        navProgress.textContent = count + '/' + totalQ;
    }

    // Attach listeners to all inputs
    document.querySelectorAll('.q-input').forEach(inp => {
        inp.addEventListener('change', () => updateCard(inp.closest('.q-card')));
        inp.addEventListener('input',  () => updateCard(inp.closest('.q-card')));
    });
    updateProgress(); // initial state from restored answers

    // ── Navigator scroll ───────────────────────────────────────────
    window.scrollTo = function (qid) {
        document.getElementById('q' + qid)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };

    // Highlight current question in navigator on scroll
    const observer = new IntersectionObserver(entries => {
        entries.forEach(e => {
            const btn = document.getElementById('nav' + e.target.dataset.qid);
            if (btn) btn.classList.toggle('current', e.isIntersecting);
        });
    }, { rootMargin: '-60px 0px -60% 0px', threshold: 0 });
    document.querySelectorAll('.q-card').forEach(c => observer.observe(c));

    // ── Collect answers ────────────────────────────────────────────
    function collect() {
        const data = {};
        new FormData(form).forEach((v, k) => {
            const m = k.match(/answers\[(\d+)\](\[\])?/);
            if (!m) return;
            const id = m[1];
            if (m[2]) { (data[id] = data[id] || []).push(v); }
            else { data[id] = v; }
        });
        return data;
    }

    // ── Auto-save every 15 s ───────────────────────────────────────
    setInterval(() => {
        fetch(AUTOSAVE_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ answers: collect() })
        })
        .then(r => r.json())
        .then(d => {
            saveStatus.innerHTML = '<i class="bi bi-cloud-check me-1"></i>Tersimpan ' + d.at;
        })
        .catch(() => {
            saveStatus.innerHTML = '<i class="bi bi-cloud-slash me-1 text-warning"></i>Gagal auto-save';
        });
    }, 15000);

    // ── Submit guard ───────────────────────────────────────────────
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const cards    = document.querySelectorAll('.q-card');
        let unanswered = 0;
        cards.forEach(c => { if (!isAnswered(c)) unanswered++; });

        const alertEl = document.getElementById('unansweredAlert');
        if (unanswered > 0) alertEl.classList.remove('d-none');
        else alertEl.classList.add('d-none');

        const msg = unanswered > 0
            ? `${unanswered} soal belum dijawab.\n\nYakin ingin mengumpulkan sekarang?`
            : 'Kumpulkan semua jawaban sekarang?\nTindakan ini tidak dapat dibatalkan.';

        if (confirm(msg)) {
            window.onbeforeunload = null;
            this.submit();
        }
    });

    // ── Anti-cheat ────────────────────────────────────────────────
    let tabSwitches = 0;
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            tabSwitches++;
            saveStatus.innerHTML = `<i class="bi bi-exclamation-triangle text-warning me-1"></i>Pindah tab terdeteksi (${tabSwitches}×)`;
        }
    });
    ['copy', 'cut', 'paste', 'contextmenu'].forEach(ev =>
        document.addEventListener(ev, e => e.preventDefault())
    );
    window.addEventListener('beforeunload', e => { e.preventDefault(); e.returnValue = ''; });
})();
</script>
@endpush

@endsection
