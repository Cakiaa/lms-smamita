@extends('layouts.app')
@section('title','Catatan Perkembangan Saya')
@section('heading','Catatan Perkembangan Saya')
@section('content')

{{-- Filter kategori --}}
<form method="GET" class="d-flex flex-wrap gap-2 align-items-center mb-3">
    <select name="category" class="form-select form-select-sm" style="width:170px;"
            onchange="this.form.submit()">
        <option value="">Semua Kategori</option>
        @foreach($categories as $key => $label)
            <option value="{{ $key }}" {{ request('category') === $key ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
    @if(request('category'))
        <a href="{{ route('student-notes.mine') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
    @endif
</form>

@forelse($notes as $note)
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-4">
        <div class="d-flex align-items-start gap-3">
            <div class="flex-shrink-0 pt-1">
                <span class="badge px-2 py-1"
                      style="background:{{ \App\Models\StudentNote::$categoryColors[$note->category] ?? '#6b7280' }};">
                    {{ $note->categoryLabel() }}
                </span>
            </div>
            <div class="flex-fill">
                <div class="fw-semibold mb-1">{{ $note->title }}</div>
                <div class="text-muted small mb-2">
                    {{ $note->happened_at->translatedFormat('d F Y') }}
                    &nbsp;·&nbsp;oleh {{ $note->author->name }}
                </div>
                <div class="border-start border-3 ps-3" style="border-color:{{ \App\Models\StudentNote::$categoryColors[$note->category] ?? '#6b7280' }} !important; white-space:pre-wrap; font-size:.88rem; color:#374151;">{{ $note->content }}</div>
            </div>
        </div>
    </div>
</div>
@empty
<div class="card border-0 shadow-sm">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-journal-check fs-1 d-block mb-3" style="color:#1B3D8C;opacity:.4;"></i>
        <p class="mb-0">Belum ada catatan perkembangan untuk Anda.</p>
    </div>
</div>
@endforelse

@if($notes->hasPages())
<div class="mt-3">{{ $notes->links() }}</div>
@endif

@endsection
