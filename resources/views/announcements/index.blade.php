@extends('layouts.app')
@section('title','Pengumuman')
@section('heading','Pengumuman')
@section('content')

@if($announcements->isEmpty())
<div class="card border-0 shadow-sm">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-megaphone d-block fs-1 mb-2" style="opacity:.2;color:#1B3D8C;"></i>
        <h6>Belum ada pengumuman</h6>
    </div>
</div>
@else
<div class="d-flex flex-column gap-3">
@foreach($announcements as $ann)
<div class="card border-0 shadow-sm" style="border-left:4px solid #1B3D8C !important;">
    <div class="card-body">
        <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-2">
            <div>
                <h6 class="fw-bold mb-1">
                    <a href="{{ route('announcements.show', $ann) }}"
                       class="text-decoration-none" style="color:#1B3D8C;">{{ $ann->title }}</a>
                </h6>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <span class="badge text-bg-light border" style="font-size:.65rem;">
                        <i class="bi bi-megaphone me-1"></i>{{ $ann->audienceLabel() }}
                    </span>
                    @if($ann->classroom)
                    <span class="badge text-bg-light border" style="font-size:.65rem;">
                        <i class="bi bi-people me-1"></i>{{ $ann->classroom->name }}
                    </span>
                    @endif
                    <span class="text-muted" style="font-size:.72rem;">
                        <i class="bi bi-clock me-1"></i>
                        {{ $ann->published_at?->diffForHumans() ?? $ann->created_at->diffForHumans() }}
                    </span>
                </div>
            </div>
        </div>
        <p class="text-muted small mb-0" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
            {{ strip_tags($ann->content) }}
        </p>
        <a href="{{ route('announcements.show', $ann) }}" class="btn btn-xs btn-outline-primary mt-2"
           style="font-size:.72rem;">Baca Selengkapnya</a>
    </div>
</div>
@endforeach
</div>
@if($announcements->hasPages())
<div class="mt-3">{{ $announcements->links() }}</div>
@endif
@endif

@endsection
