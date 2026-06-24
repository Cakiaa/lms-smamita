@extends('layouts.app')
@section('title', $announcement->title)
@section('heading','Pengumuman')
@section('content')

<div class="card border-0 shadow-sm" style="border-top:4px solid #1B3D8C !important;">
    <div class="card-header" style="background:#1B3D8C;color:#fff;">
        <h5 class="mb-0 fw-bold">{{ $announcement->title }}</h5>
    </div>
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2 align-items-center mb-4 small text-muted">
            <span><i class="bi bi-person me-1"></i>{{ $announcement->creator->name }}</span>
            <span>·</span>
            <span><i class="bi bi-clock me-1"></i>{{ $announcement->published_at?->translatedFormat('d F Y, H:i') }}</span>
            <span>·</span>
            <span class="badge text-bg-light border">{{ $announcement->audienceLabel() }}</span>
            @if($announcement->classroom)
            <span class="badge text-bg-light border">
                <i class="bi bi-people me-1"></i>{{ $announcement->classroom->name }}
            </span>
            @endif
            @if($announcement->expires_at)
            <span class="badge" style="background:#F97316;">
                Berakhir: {{ $announcement->expires_at->format('d/m/Y') }}
            </span>
            @endif
        </div>

        <div class="announcement-content" style="line-height:1.8;white-space:pre-wrap;">{{ $announcement->content }}</div>
    </div>
    <div class="card-footer bg-white">
        <a href="{{ route('announcements.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

@endsection
