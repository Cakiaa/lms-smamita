@extends('layouts.app')
@section('title','Nilai Ujian — '.$attempt->user->name)
@section('heading','Penilaian Ujian')
@section('content')

@if(session('status'))
<div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
    {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2 d-flex flex-wrap align-items-center gap-3">
        <div>
            <div class="fw-bold">{{ $quiz->title }}</div>
            <div class="text-muted small">
                Siswa: <span class="fw-semibold" style="color:#1B3D8C;">{{ $attempt->user->name }}</span>
                &nbsp;·&nbsp; Dikumpulkan: {{ $attempt->submitted_at?->format('d/m/Y H:i') ?? '-' }}
                @if($attempt->score !== null)
                &nbsp;·&nbsp; Nilai sekarang: <span class="fw-bold" style="color:#1B3D8C;">{{ number_format($attempt->score,0) }}</span>
                @endif
            </div>
        </div>
        <a href="{{ route('quizzes.grade-list', $quiz) }}" class="btn btn-sm btn-outline-secondary ms-auto">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<form method="POST" action="{{ route('quizzes.grade.store', $attempt) }}">@csrf

@foreach($answers as $i => $ans)
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between"
         style="background:#f8f9fa;">
        <span class="fw-semibold small">No. {{ $i+1 }} —
            <span class="badge text-bg-secondary" style="font-size:.65rem;">{{ strtoupper($ans->question->type ?? 'essay') }}</span>
        </span>
        <span class="text-muted small">Bobot: {{ $ans->question->score ?? 1 }}</span>
    </div>
    <div class="card-body">
        <div class="fw-semibold small mb-2">{!! nl2br(e($ans->question->question_text)) !!}</div>

        @if($ans->question->type === 'essay')
        <div class="bg-light rounded p-2 mb-3 small" style="min-height:60px;white-space:pre-wrap;">{{ $ans->answer_text ?? '—' }}</div>

        <div class="d-flex align-items-center gap-3">
            <label class="form-label fw-semibold small mb-0">Nilai (0 – {{ $ans->question->score ?? 1 }}):</label>
            <input type="number" name="scores[{{ $ans->id }}]"
                   class="form-control form-control-sm text-center"
                   value="{{ old("scores.{$ans->id}", $ans->score) }}"
                   min="0" max="{{ $ans->question->score ?? 1 }}" step="0.5"
                   style="width:80px;">
        </div>
        @else
        {{-- Pilihan ganda: tampilkan saja status benar/salah --}}
        @php
            $selected = collect(json_decode($ans->answer_text ?? '[]', true));
            $correctIds = $ans->question->options->where('is_correct', true)->pluck('id')->map(fn($id)=>(string)$id);
        @endphp
        @foreach($ans->question->options as $opt)
        <div class="d-flex align-items-center gap-2 py-1">
            @php
                $isSelected = $selected->contains((string)$opt->id);
                $isCorrect  = (bool)$opt->is_correct;
                $style = $isSelected && $isCorrect ? 'color:#16a34a;font-weight:bold;'
                       : ($isSelected && !$isCorrect ? 'color:#dc2626;' : 'color:#6b7280;');
            @endphp
            <i class="bi bi-{{ $isSelected ? 'check-circle-fill' : 'circle' }}" style="{{ $style }}"></i>
            <span class="small" style="{{ $style }}">{{ $opt->option_text }}</span>
            @if($isCorrect && !$isSelected)
            <span class="badge text-bg-success" style="font-size:.6rem;">kunci</span>
            @endif
        </div>
        @endforeach
        <input type="hidden" name="scores[{{ $ans->id }}]" value="{{ $ans->score ?? '' }}">
        @endif
    </div>
</div>
@endforeach

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
        <i class="bi bi-save me-1"></i>Simpan Nilai
    </button>
</div>
</form>

@endsection
