@extends('layouts.app')
@section('title','Prestasi — '.$child->name)
@section('heading','Prestasi Siswa')
@section('content')

{{-- Selector anak --}}
@if($children->count() > 1)
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2 px-3">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="small fw-semibold text-muted">Siswa:</span>
            @foreach($children as $c)
            <a href="{{ route('guardian.achievements', ['student_id' => $c->id]) }}"
               class="btn btn-sm {{ $child->id === $c->id ? '' : 'btn-outline-secondary' }}"
               style="{{ $child->id === $c->id ? 'background:#1B3D8C;color:#fff;' : '' }}">
                {{ $c->name }}
            </a>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- Header profil anak --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3 d-flex align-items-center gap-3">
        <span class="avatar flex-shrink-0" style="background:#1B3D8C;font-size:1rem;width:44px;height:44px;">
            {{ $child->initials }}
        </span>
        <div class="flex-fill">
            <div class="fw-bold">{{ $child->name }}</div>
            <div class="text-muted small">NIS: {{ $child->nis_nip ?? '-' }}</div>
        </div>
        <div class="text-end">
            <div class="fw-bold fs-4" style="color:#F97316;">{{ $prestasis->total() }}</div>
            <div class="text-muted small">Total Prestasi</div>
        </div>
    </div>
</div>

{{-- Filter kategori --}}
<form method="GET" class="d-flex gap-2 align-items-center mb-3 flex-wrap">
    <input type="hidden" name="student_id" value="{{ $child->id }}">
    <select name="category" class="form-select form-select-sm" style="width:160px;"
            onchange="this.form.submit()">
        <option value="">Semua Kategori</option>
        @foreach($categories as $k => $v)
            <option value="{{ $k }}" {{ request('category') === $k ? 'selected' : '' }}>{{ $v }}</option>
        @endforeach
    </select>
    @if(request('category'))
        <a href="{{ route('guardian.achievements', ['student_id' => $child->id]) }}"
           class="btn btn-sm btn-outline-secondary">Reset</a>
    @endif
</form>

{{-- Daftar prestasi --}}
@forelse($prestasis as $p)
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-4">
        <div class="d-flex align-items-start gap-3">
            <div class="flex-shrink-0">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                     style="width:48px;height:48px;background:{{ $p->categoryColor() }}22;">
                    <i class="bi bi-trophy-fill" style="color:{{ $p->categoryColor() }};font-size:1.3rem;"></i>
                </div>
            </div>
            <div class="flex-fill">
                <div class="d-flex flex-wrap gap-2 mb-1">
                    <span class="badge" style="background:{{ $p->categoryColor() }};">
                        {{ $p->categoryLabel() }}
                    </span>
                    <span class="badge {{ \App\Models\Prestasi::$levelBadge[$p->level] ?? 'text-bg-secondary' }}">
                        {{ $p->levelLabel() }}
                    </span>
                </div>
                <h6 class="fw-bold mb-1">{{ $p->title }}</h6>
                @if($p->peringkat)
                <div class="fw-semibold mb-1" style="color:#F97316;">
                    <i class="bi bi-award me-1"></i>{{ $p->peringkat }}
                </div>
                @endif
                <div class="text-muted small">
                    @if($p->organizer)
                    <i class="bi bi-building me-1"></i>{{ $p->organizer }} &nbsp;·&nbsp;
                    @endif
                    <i class="bi bi-calendar me-1"></i>{{ $p->event_date->translatedFormat('d F Y') }}
                </div>
                @if($p->description)
                <div class="text-muted small mt-1">{{ $p->description }}</div>
                @endif
            </div>
        </div>
    </div>
</div>
@empty
<div class="card border-0 shadow-sm">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-trophy fs-1 d-block mb-2" style="opacity:.3;"></i>
        Belum ada data prestasi.
    </div>
</div>
@endforelse

@if($prestasis->hasPages())
<div class="mt-3">{{ $prestasis->links() }}</div>
@endif

@endsection
