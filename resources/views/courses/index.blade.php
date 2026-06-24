@extends('layouts.app')
@section('title','Katalog Kursus')@section('heading','Katalog Kursus')
@section('content')
<form method="GET" class="mb-3"><input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari kursus..." style="max-width:280px;"></form>
<div class="row g-3">
@forelse ($courses as $c)
    <div class="col-md-6 col-xl-4"><div class="card h-100">
        <div class="ratio ratio-16x9 bg-light d-grid rounded-top" style="place-items:center;">
            @if ($c->thumbnail)<img src="{{ Storage::url($c->thumbnail) }}" class="object-fit-cover rounded-top">@else<i class="bi bi-journal-bookmark fs-1 text-muted"></i>@endif
        </div>
        <div class="card-body">
            <span class="badge text-bg-light mb-2">{{ $c->category?->name }}</span>
            <h6 class="fw-bold">{{ $c->title }}</h6>
            <p class="small text-muted">{{ Str::limit($c->short_description, 80) }}</p>
            <div class="d-flex justify-content-between align-items-center">
                <span class="small text-muted"><i class="bi bi-people"></i> {{ $c->enrollments_count }}</span>
                <a href="{{ route('courses.show', $c) }}" class="btn btn-sm btn-primary">Lihat</a>
            </div>
        </div>
    </div></div>
@empty
    <div class="col-12"><div class="card"><div class="card-body text-center text-muted py-5">Belum ada kursus dipublikasikan.</div></div></div>
@endforelse
</div>
<div class="mt-3">{{ $courses->links() }}</div>
@endsection
