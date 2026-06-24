@extends('layouts.app')
@section('title', $bank->name)
@section('heading', 'Bank Soal')
@section('content')

@if(session('status'))
<div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
    {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Header --}}
<div class="d-flex flex-wrap gap-2 align-items-start justify-content-between mb-3">
    <div>
        <h5 class="fw-bold mb-0">{{ $bank->name }}</h5>
        <div class="text-muted small mt-1">
            @if($bank->subject)<span class="badge text-bg-light border me-1">{{ $bank->subject }}</span>@endif
            {{ $questions->total() }} soal tersedia
        </div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        @if($canEdit)
        <a href="{{ route('bank-soal.question.create', $bank) }}"
           class="btn btn-sm" style="background:#F97316;color:#fff;">
            <i class="bi bi-plus-lg me-1"></i>Tambah Soal
        </a>
        <button class="btn btn-sm btn-outline-success"
                data-bs-toggle="modal" data-bs-target="#importModal">
            <i class="bi bi-file-earmark-arrow-up me-1"></i>Import Excel
        </button>
        <a href="{{ route('bank-soal.template') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-download me-1"></i>Template
        </a>
        @endif
        <a href="{{ route('bank-soal.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

{{-- Attach to quiz --}}
@if($questions->isNotEmpty() && $canEdit)
<div class="card border-0 shadow-sm mb-3" style="border-left:4px solid #1B3D8C !important;">
    <div class="card-body py-2 px-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <span class="small fw-semibold" style="color:#1B3D8C;">
            <i class="bi bi-link-45deg me-1"></i>Lampirkan soal dari bank ini ke Ujian/Kuis
        </span>
        <button class="btn btn-sm" style="background:#1B3D8C;color:#fff;"
                data-bs-toggle="modal" data-bs-target="#attachModal">
            <i class="bi bi-paperclip me-1"></i>Lampirkan ke Ujian
        </button>
    </div>
</div>
@endif

{{-- Daftar soal --}}
<div class="card border-0 shadow-sm">
<div class="card-header d-flex justify-content-between align-items-center" style="background:#f0f4ff;">
    <span class="fw-semibold small" style="color:#1B3D8C;">Daftar Soal</span>
    <span class="badge" style="background:#1B3D8C;">{{ $questions->total() }}</span>
</div>
<div class="card-body p-0">
@forelse($questions as $i => $q)
<div class="border-bottom px-3 py-3">
    <div class="d-flex gap-3 align-items-start">
        {{-- Nomor --}}
        <div class="fw-bold flex-shrink-0 mt-1" style="color:#1B3D8C;min-width:28px;">
            {{ ($questions->currentPage()-1) * $questions->perPage() + $i + 1 }}.
        </div>
        {{-- Konten soal --}}
        <div class="flex-fill">
            <div class="fw-semibold mb-1" style="font-size:.9rem;">{!! nl2br(e($q->content)) !!}</div>

            {{-- Tipe + kesulitan + poin --}}
            <div class="d-flex gap-1 mb-2 flex-wrap">
                <span class="badge text-bg-light border" style="font-size:.65rem;">
                    {{ $types[$q->type] ?? $q->type }}
                </span>
                <span class="badge" style="font-size:.65rem;background:{{ match($q->difficulty) {
                    'easy'   => '#16a34a',
                    'medium' => '#F97316',
                    'hard'   => '#dc2626',
                    default  => '#6b7280',
                } }};">{{ $difficulties[$q->difficulty] ?? $q->difficulty }}</span>
                <span class="badge text-bg-light border" style="font-size:.65rem;">
                    {{ $q->score }} poin
                </span>
            </div>

            {{-- Opsi jawaban --}}
            @if(in_array($q->type, ['single','multiple','true_false']) && $q->options->isNotEmpty())
            <div class="row g-1 mt-1">
                @foreach($q->options as $opt)
                <div class="col-12 col-md-6">
                    <div class="d-flex align-items-start gap-2 rounded px-2 py-1 small"
                         style="background:{{ $opt->is_correct ? '#f0fdf4' : '#f9fafb' }};
                                border:1px solid {{ $opt->is_correct ? '#86efac' : '#e5e7eb' }};">
                        <i class="bi bi-{{ $opt->is_correct ? 'check-circle-fill text-success' : 'circle text-muted' }} flex-shrink-0 mt-1"
                           style="font-size:.75rem;"></i>
                        <span>{{ $opt->content }}</span>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            {{-- Kunci jawaban / penjelasan esai --}}
            @if($q->answer_key)
            <div class="mt-2 p-2 rounded small text-muted" style="background:#fefce8;border:1px solid #fde68a;">
                <i class="bi bi-lightbulb me-1 text-warning"></i><strong>Kunci:</strong> {{ $q->answer_key }}
            </div>
            @endif
        </div>

        {{-- Aksi --}}
        @if($canEdit)
        <div class="flex-shrink-0 d-flex gap-1">
            <a href="{{ route('bank-soal.question.edit', [$bank, $q]) }}"
               class="btn btn-xs btn-outline-secondary" style="font-size:.7rem;padding:.15rem .4rem;">
                <i class="bi bi-pencil"></i>
            </a>
            <form method="POST" action="{{ route('bank-soal.question.destroy', [$bank, $q]) }}"
                  class="d-inline" onsubmit="return confirm('Hapus soal ini?')">
                @csrf @method('DELETE')
                <button class="btn btn-xs btn-outline-danger" style="font-size:.7rem;padding:.15rem .4rem;">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
        </div>
        @endif
    </div>
</div>
@empty
<div class="text-center text-muted py-5">
    <i class="bi bi-file-earmark-x d-block fs-2 mb-2" style="opacity:.25;"></i>
    Belum ada soal.
    @if($canEdit)<a href="{{ route('bank-soal.question.create', $bank) }}">Tambah soal pertama</a>.@endif
</div>
@endforelse
</div>
@if($questions->hasPages())
<div class="card-footer bg-white">{{ $questions->links() }}</div>
@endif
</div>

{{-- Modal: import soal dari Excel --}}
@if($canEdit)
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('bank-soal.import', $bank) }}"
                  enctype="multipart/form-data">
                @csrf
                <div class="modal-header" style="background:#16a34a;">
                    <h6 class="modal-title text-white fw-bold">
                        <i class="bi bi-file-earmark-arrow-up me-2"></i>Import Soal dari Excel
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info py-2 small mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Gunakan format template resmi agar import berhasil.
                        <a href="{{ route('bank-soal.template') }}" class="alert-link">
                            Download template di sini.
                        </a>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">File Excel / CSV</label>
                        <input type="file" name="file" class="form-control form-control-sm"
                               accept=".xlsx,.xls,.csv" required>
                        <div class="form-text">Maks. 5 MB. Format: .xlsx, .xls, .csv</div>
                    </div>
                    <div class="small text-muted">
                        <strong>Tipe soal yang didukung:</strong><br>
                        <code>single</code> – Pilihan ganda (1 jawaban) &nbsp;|&nbsp;
                        <code>multiple</code> – Pilihan ganda (banyak) &nbsp;|&nbsp;
                        <code>true_false</code> – Benar/Salah &nbsp;|&nbsp;
                        <code>essay</code> – Uraian
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm" style="background:#16a34a;color:#fff;">
                        <i class="bi bi-upload me-1"></i>Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

{{-- Modal: lampirkan ke ujian --}}
@if($canEdit)
<div class="modal fade" id="attachModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('bank-soal.attach', $bank) }}">@csrf
                <div class="modal-header" style="background:#1B3D8C;">
                    <h6 class="modal-title text-white fw-bold">
                        <i class="bi bi-paperclip me-2"></i>Lampirkan ke Ujian
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Pilih Ujian / Kuis</label>
                        <select name="quiz_id" class="form-select form-select-sm" required>
                            <option value="">— Pilih Ujian —</option>
                            @foreach($quizzes as $quiz)
                            <option value="{{ $quiz->id }}">{{ $quiz->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-1">
                        <label class="form-label fw-semibold small">Pilih Soal</label>
                        <div class="d-flex gap-2 mb-2">
                            <button type="button" class="btn btn-xs btn-outline-secondary" onclick="toggleAll(true)">Pilih Semua</button>
                            <button type="button" class="btn btn-xs btn-outline-secondary" onclick="toggleAll(false)">Batal Semua</button>
                        </div>
                        <div style="max-height:240px;overflow-y:auto;border:1px solid #e5e7eb;border-radius:6px;">
                        @foreach($questions as $i => $q)
                        <label class="d-flex align-items-start gap-2 px-3 py-2 border-bottom" style="cursor:pointer;">
                            <input type="checkbox" name="question_ids[]" value="{{ $q->id }}"
                                   class="form-check-input q-check mt-1" checked>
                            <span class="small">
                                <strong>{{ $i+1 }}. </strong>{{ Str::limit($q->content, 80) }}
                            </span>
                        </label>
                        @endforeach
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
                        <i class="bi bi-paperclip me-1"></i>Lampirkan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
function toggleAll(checked) {
    document.querySelectorAll('.q-check').forEach(cb => cb.checked = checked);
}
</script>
@endpush

@endsection
