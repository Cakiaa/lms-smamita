@extends('layouts.app')
@section('title','Bank Soal')
@section('heading','Bank Soal')
@section('content')

@if(session('status'))
<div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
    {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="d-flex flex-column flex-md-row gap-2 align-items-md-center justify-content-between mb-3">
    <div>
        <h5 class="fw-bold mb-0">Daftar Bank Soal</h5>
        <small class="text-muted">Kumpulan soal untuk digunakan dalam ujian / kuis</small>
    </div>
    <a href="{{ route('bank-soal.create') }}" class="btn btn-sm" style="background:#F97316;color:#fff;">
        <i class="bi bi-plus-lg me-1"></i>Bank Soal Baru
    </a>
</div>

{{-- Filter --}}
<form method="GET" class="row g-2 mb-3">
    <div class="col-12 col-md-6 col-lg-4">
        <input type="text" name="search" class="form-control form-control-sm"
               placeholder="Cari judul atau mata pelajaran..." value="{{ request('search') }}">
    </div>
    <div class="col-auto">
        <button class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-search me-1"></i>Cari
        </button>
        @if(request('search'))
        <a href="{{ route('bank-soal.index') }}" class="btn btn-sm btn-light ms-1">Reset</a>
        @endif
    </div>
</form>

<div class="card border-0 shadow-sm">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0 small">
    <thead style="background:#1B3D8C;">
        <tr style="color:#fff;">
            <th>Nama Bank Soal</th>
            <th class="d-none d-md-table-cell">Mata Pelajaran</th>
            <th class="text-center d-none d-sm-table-cell">Soal</th>
            <th class="d-none d-md-table-cell">Dibuat</th>
            <th class="text-end">Aksi</th>
        </tr>
    </thead>
    <tbody>
    @forelse($banks as $bank)
    <tr>
        <td>
            <div class="fw-semibold">{{ $bank->name }}</div>
            {{-- Mobile: mapel + jumlah soal --}}
            <div class="d-md-none mt-1 d-flex gap-2 flex-wrap">
                @if($bank->subject)
                <span class="badge text-bg-light border" style="font-size:.65rem;">{{ $bank->subject }}</span>
                @endif
                <span class="badge d-sm-none" style="background:#1B3D8C;font-size:.65rem;">{{ $bank->questions_count }} soal</span>
            </div>
        </td>
        <td class="d-none d-md-table-cell text-muted">{{ $bank->subject ?? '—' }}</td>
        <td class="text-center d-none d-sm-table-cell">
            <span class="badge" style="background:#1B3D8C;">{{ $bank->questions_count }}</span>
        </td>
        <td class="d-none d-md-table-cell text-muted">{{ $bank->created_at->format('d/m/Y') }}</td>
        <td class="text-end">
            <a href="{{ route('bank-soal.show', $bank) }}" class="btn btn-xs btn-outline-primary"
               style="font-size:.7rem;padding:.15rem .5rem;" title="Lihat Soal">
                <i class="bi bi-eye"></i><span class="d-none d-sm-inline ms-1">Soal</span>
            </a>
            @if($isAdmin || $bank->owner_id === auth()->id())
            <a href="{{ route('bank-soal.edit', $bank) }}" class="btn btn-xs btn-outline-secondary"
               style="font-size:.7rem;padding:.15rem .5rem;" title="Edit">
                <i class="bi bi-pencil"></i>
            </a>
            <form method="POST" action="{{ route('bank-soal.destroy', $bank) }}"
                  class="d-inline" onsubmit="return confirm('Hapus bank soal ini beserta seluruh soalnya?')">
                @csrf @method('DELETE')
                <button class="btn btn-xs btn-outline-danger"
                        style="font-size:.7rem;padding:.15rem .5rem;" title="Hapus">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
            @endif
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="5" class="text-center text-muted py-5">
            <i class="bi bi-collection d-block fs-2 mb-2" style="opacity:.25;"></i>
            Belum ada bank soal.
            <a href="{{ route('bank-soal.create') }}" class="d-block mt-2 small">+ Buat bank soal pertama</a>
        </td>
    </tr>
    @endforelse
    </tbody>
</table>
</div>
@if($banks->hasPages())
<div class="card-footer bg-white">{{ $banks->links() }}</div>
@endif
</div>

@endsection
