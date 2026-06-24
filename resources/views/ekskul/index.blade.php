@extends('layouts.app')
@section('title','Ekstrakulikuler')
@section('heading','Nilai Ekstrakulikuler')
@section('content')

@if(session('status'))
    <div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
        {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($isAdmin)
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('ekskul.create') }}" class="btn btn-sm"
       style="background:#1B3D8C;color:#fff;">
        <i class="bi bi-plus-lg me-1"></i>Tambah Ekskul
    </a>
</div>
@endif

<div class="row g-3">
    @forelse($ekskuls as $e)
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-start gap-3">
                    <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center"
                         style="width:48px;height:48px;background:#f0f4ff;">
                        <i class="bi bi-star-fill" style="color:#1B3D8C;font-size:1.2rem;"></i>
                    </div>
                    <div class="flex-fill">
                        <div class="fw-bold">{{ $e->name }}</div>
                        @if($e->pembina)
                        <div class="text-muted small">Pembina: {{ $e->pembina->name }}</div>
                        @endif
                        @if($e->description)
                        <div class="text-muted small mt-1">{{ Str::limit($e->description, 80) }}</div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-top d-flex gap-2">
                @if($isAdmin || auth()->user()->isTeacher())
                <a href="{{ route('ekskul.nilai', $e) }}"
                   class="btn btn-sm flex-fill" style="background:#1B3D8C;color:#fff;">
                    <i class="bi bi-pencil-square me-1"></i>Input Nilai
                </a>
                @endif
                @if($isAdmin)
                <a href="{{ route('ekskul.edit', $e) }}"
                   class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-gear"></i>
                </a>
                <form method="POST" action="{{ route('ekskul.destroy', $e) }}"
                      class="d-inline" onsubmit="return confirm('Hapus ekskul ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5 text-muted">
                <i class="bi bi-star fs-1 d-block mb-2" style="opacity:.3;"></i>
                Belum ada data ekstrakulikuler.
            </div>
        </div>
    </div>
    @endforelse
</div>

@if($ekskuls->hasPages())
<div class="mt-3">{{ $ekskuls->links() }}</div>
@endif

@endsection
