@extends('layouts.app')
@section('title','Hasil Ujian — '.$quiz->title)
@section('heading','Hasil Ujian')
@section('content')

@php
$passed  = $attempt->score !== null && $attempt->score >= $quiz->passing_score;
$correct = $answers->filter(fn($a) => $a->is_correct === true)->count();
$wrong   = $answers->filter(fn($a) => $a->is_correct === false)->count();
$manual  = $answers->filter(fn($a) => $a->is_correct === null)->count();
@endphp

{{-- Skor utama --}}
<div class="card border-0 shadow-sm mb-4 text-center"
     style="border-top:4px solid {{ $passed ? '#16a34a' : '#dc2626' }} !important;">
    <div class="card-body py-5">
        <div style="font-size:4.5rem;font-weight:900;line-height:1;color:{{ $passed ? '#16a34a' : '#dc2626' }};">
            {{ number_format($attempt->score ?? 0, 0) }}
        </div>
        <div class="text-muted mb-3">dari 100</div>
        <span class="badge px-3 py-2 fs-6"
              style="background:{{ $passed ? '#16a34a' : '#dc2626' }};">
            <i class="bi bi-{{ $passed ? 'check-circle' : 'x-circle' }} me-2"></i>
            {{ $passed ? 'LULUS' : 'BELUM LULUS' }}
        </span>
        <div class="mt-3 text-muted small">
            KKM: <strong>{{ number_format($quiz->passing_score, 0) }}</strong>
            &nbsp;·&nbsp;
            Selesai: <strong>{{ $attempt->submitted_at?->format('d/m/Y H:i') ?? '-' }}</strong>
        </div>

        {{-- Ringkasan jawaban --}}
        <div class="d-flex justify-content-center gap-4 mt-4">
            <div class="text-center">
                <div class="h4 fw-bold mb-0" style="color:#16a34a;">{{ $correct }}</div>
                <div class="text-muted small">Benar</div>
            </div>
            <div class="text-center">
                <div class="h4 fw-bold mb-0" style="color:#dc2626;">{{ $wrong }}</div>
                <div class="text-muted small">Salah</div>
            </div>
            @if($manual > 0)
            <div class="text-center">
                <div class="h4 fw-bold mb-0" style="color:#F97316;">{{ $manual }}</div>
                <div class="text-muted small">Dinilai Manual</div>
            </div>
            @endif
            <div class="text-center">
                <div class="h4 fw-bold mb-0" style="color:#6b7280;">{{ $answers->count() }}</div>
                <div class="text-muted small">Total Soal</div>
            </div>
        </div>
    </div>
    <div class="card-footer bg-white d-flex gap-2 justify-content-center">
        <a href="{{ route('quizzes.show', $quiz) }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Ujian
        </a>
        <a href="{{ route('quizzes.index') }}" class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
            <i class="bi bi-collection me-1"></i>Semua Ujian
        </a>
    </div>
</div>

{{-- Review jawaban (jika diizinkan) --}}
@if($showAnswers)
<div class="card border-0 shadow-sm">
    <div class="card-header d-flex align-items-center justify-content-between" style="background:#1B3D8C;color:#fff;">
        <h6 class="mb-0 fw-bold"><i class="bi bi-list-check me-2"></i>Review Jawaban</h6>
        <span class="badge bg-white text-dark">{{ $quiz->questions->count() }} soal</span>
    </div>
    <div class="card-body p-0">
    @foreach($quiz->questions as $i => $q)
    @php
        $ans      = $answers->get($q->id);
        $correct  = $ans?->is_correct;
        $selected = collect($ans?->selected_options ?? []);
        $statusColor = match(true) {
            $correct === true  => '#16a34a',
            $correct === false => '#dc2626',
            default            => '#F97316',
        };
        $statusIcon = match(true) {
            $correct === true  => 'check-circle-fill',
            $correct === false => 'x-circle-fill',
            default            => 'hourglass-split',
        };
    @endphp
    <div class="border-bottom px-4 py-3">
        <div class="d-flex gap-3 align-items-start">
            {{-- Status icon --}}
            <div class="flex-shrink-0 mt-1">
                <i class="bi bi-{{ $statusIcon }}" style="color:{{ $statusColor }};font-size:1.1rem;"></i>
            </div>
            <div class="flex-fill">
                {{-- Nomor + tipe + skor --}}
                <div class="d-flex flex-wrap gap-1 align-items-center mb-1">
                    <span class="fw-bold small" style="color:#1B3D8C;">{{ $i+1 }}.</span>
                    <span class="badge text-bg-light border" style="font-size:.65rem;">{{ $q->type }}</span>
                    <span class="badge text-bg-light border" style="font-size:.65rem;">
                        {{ number_format($ans?->score ?? 0, 1) }} / {{ number_format($q->pivot->score ?? $q->score, 1) }} poin
                    </span>
                </div>

                {{-- Teks soal --}}
                <div class="fw-semibold mb-2" style="font-size:.9rem;">{!! nl2br(e($q->content)) !!}</div>

                {{-- Opsi jawaban --}}
                @if(in_array($q->type, ['single','multiple','true_false']) && $q->options->isNotEmpty())
                <div class="row g-1 mt-1">
                    @foreach($q->options as $opt)
                    @php
                        $isSelected = $selected->contains((string)$opt->id) || $selected->contains($opt->id);
                        $isCorrectOpt = $opt->is_correct;
                    @endphp
                    <div class="col-12 col-md-6">
                        <div class="d-flex align-items-start gap-2 rounded px-2 py-1 small"
                             style="background:{{ $isCorrectOpt ? '#f0fdf4' : ($isSelected && !$isCorrectOpt ? '#fef2f2' : '#f9fafb') }};
                                    border:1.5px solid {{ $isCorrectOpt ? '#86efac' : ($isSelected && !$isCorrectOpt ? '#fca5a5' : '#e5e7eb') }};">
                            <i class="bi bi-{{ $isCorrectOpt ? 'check-circle-fill text-success' : ($isSelected ? 'x-circle-fill text-danger' : 'circle text-muted') }} flex-shrink-0 mt-1"
                               style="font-size:.75rem;"></i>
                            <span>{{ $opt->content }}</span>
                            @if($isSelected)
                            <span class="ms-auto badge" style="background:{{ $isCorrectOpt ? '#16a34a' : '#dc2626' }};font-size:.6rem;">
                                Jawaban Saya
                            </span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Jika tidak menjawab --}}
                @if($selected->isEmpty() || $selected->filter()->isEmpty())
                <div class="alert alert-warning py-1 px-2 mt-2 small mb-0">
                    <i class="bi bi-exclamation-triangle me-1"></i>Tidak dijawab
                </div>
                @endif

                @elseif($q->type === 'essay' && $ans?->answer_text)
                <div class="mt-2 p-2 rounded small" style="background:#f9fafb;border:1px solid #e5e7eb;">
                    <strong>Jawaban Anda:</strong> {{ $ans->answer_text }}
                </div>
                @if($correct === null)
                <div class="text-muted mt-1 small">
                    <i class="bi bi-hourglass-split me-1 text-warning"></i>Menunggu penilaian guru
                </div>
                @endif
                @endif

                {{-- Kunci jawaban --}}
                @if($q->answer_key && $correct !== true)
                <div class="mt-2 p-2 rounded small" style="background:#fefce8;border:1px solid #fde68a;">
                    <i class="bi bi-lightbulb text-warning me-1"></i>
                    <strong>Kunci:</strong> {{ $q->answer_key }}
                </div>
                @endif
            </div>
        </div>
    </div>
    @endforeach
    </div>
</div>
@else
<div class="card border-0 shadow-sm">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-eye-slash d-block fs-2 mb-2" style="opacity:.3;"></i>
        Pembahasan jawaban tidak ditampilkan untuk ujian ini.
    </div>
</div>
@endif

@endsection
