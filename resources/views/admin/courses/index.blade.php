@extends('layouts.app')
@section('title', 'Kelola Kursus')
@section('heading', 'Kelola Kursus')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <form method="GET"><input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari kursus..." style="max-width:260px;"></form>
    <a href="{{ route('admin.courses.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Kursus Baru</a>
</div>
<div class="row g-3">
    @forelse ($courses as $c)
        <div class="col-md-6 col-xl-4">
            <div class="card h-100">
                <div class="ratio ratio-16x9 bg-light rounded-top d-grid" style="place-items:center;">
                    @if ($c->thumbnail)<img src="{{ Storage::url($c->thumbnail) }}" class="object-fit-cover rounded-top" alt="">
                    @else <i class="bi bi-image text-muted fs-1"></i>@endif
                </div>
                <div class="card-body">
                    <span class="badge text-bg-{{ $c->status === 'published' ? 'success' : 'secondary' }} mb-2">{{ $c->status }}</span>
                    <h6 class="fw-bold">{{ $c->title }}</h6>
                    <div class="small text-muted">{{ $c->category?->name }} · {{ $c->instructor?->name }}</div>
                    <div class="small text-muted mb-3"><i class="bi bi-people"></i> {{ $c->enrollments_count }} siswa · {{ ucfirst($c->level) }}</div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.courses.show', $c) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                        <a href="{{ route('admin.courses.edit', $c) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="POST" action="{{ route('admin.courses.destroy', $c) }}" onsubmit="return confirm('Hapus kursus?')">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card"><div class="card-body text-center text-muted py-5">Belum ada kursus.</div></div></div>
    @endforelse
</div>
<div class="mt-3">{{ $courses->links() }}</div>
@endsection
