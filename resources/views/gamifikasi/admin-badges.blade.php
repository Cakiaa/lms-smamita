@extends('layouts.app')
@section('title','Kelola Badge')
@section('heading','Kelola Badge & Gamifikasi')
@section('content')

@if(session('status'))
<div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
    {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row g-4">

    {{-- ── Daftar badge ── --}}
    <div class="col-lg-8">
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between" style="background:#1B3D8C;">
            <h6 class="mb-0 fw-bold text-white"><i class="bi bi-shield-fill-check me-2" style="color:#F97316;"></i>Daftar Badge</h6>
        </div>
        <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead style="background:#f0f4ff;">
                <tr>
                    <th>Ikon</th>
                    <th>Nama Badge</th>
                    <th class="text-center d-none d-md-table-cell">Poin Syarat</th>
                    <th class="text-center d-none d-md-table-cell">Diperoleh</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($badges as $b)
            <tr>
                <td>
                    <div class="avatar rounded-2" style="background:#FFF7ED;">
                        <i class="bi {{ $b->icon ?? 'bi-shield-fill' }}" style="color:#F97316;font-size:1.1rem;"></i>
                    </div>
                </td>
                <td>
                    <div class="fw-semibold">{{ $b->name }}</div>
                    @if($b->description)<div class="text-muted" style="font-size:.72rem;">{{ $b->description }}</div>@endif
                </td>
                <td class="text-center d-none d-md-table-cell">
                    <span class="badge" style="background:#1B3D8C;">{{ number_format($b->points_required) }}</span>
                </td>
                <td class="text-center d-none d-md-table-cell text-muted">{{ $b->users_count }} siswa</td>
                <td class="text-end">
                    <button class="btn btn-xs btn-outline-primary"
                            style="font-size:.7rem;padding:.15rem .4rem;"
                            data-bs-toggle="modal" data-bs-target="#editBadge{{ $b->id }}">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <form method="POST" action="{{ route('gamifikasi.badge.destroy', $b) }}"
                          class="d-inline" onsubmit="return confirm('Hapus badge ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-xs btn-outline-danger" style="font-size:.7rem;padding:.15rem .4rem;">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted py-4">
                    <i class="bi bi-shield-x d-block fs-2 mb-2" style="opacity:.25;"></i>
                    Belum ada badge.
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </div>
    </div>

{{-- Modal edit badge — ditempatkan di luar table agar HTML valid --}}
@foreach($badges as $b)
<div class="modal fade" id="editBadge{{ $b->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('gamifikasi.badge.update', $b) }}">@csrf @method('PUT')
                <div class="modal-header" style="background:#1B3D8C;">
                    <h6 class="modal-title text-white fw-bold">Edit Badge</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @include('gamifikasi._badge-fields', ['badge' => $b])
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-sm" style="background:#1B3D8C;color:#fff;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

    {{-- ── Form badge baru + beri poin ── --}}
    <div class="col-lg-4">

        {{-- Tambah Badge --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header" style="background:#F97316;color:#fff;">
                <h6 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah Badge Baru</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('gamifikasi.badge.store') }}">@csrf
                    @include('gamifikasi._badge-fields')
                    <button type="submit" class="btn btn-sm w-100 mt-2" style="background:#F97316;color:#fff;">
                        <i class="bi bi-plus-lg me-1"></i>Buat Badge
                    </button>
                </form>
            </div>
        </div>

        {{-- Beri Poin ke Siswa --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header" style="background:#16a34a;color:#fff;">
                <h6 class="mb-0 fw-bold"><i class="bi bi-star-fill me-2"></i>Beri Poin ke Siswa</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('gamifikasi.award-points') }}">@csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold mb-1">Siswa</label>
                        <select name="user_id" class="form-select form-select-sm" required>
                            <option value="">Pilih Siswa</option>
                            @foreach($students as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold mb-1">Jumlah Poin</label>
                        <input type="number" name="points" class="form-control form-control-sm" min="1" max="1000" value="10" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold mb-1">Alasan</label>
                        <input type="text" name="reason" class="form-control form-control-sm"
                               placeholder="mis. Juara kelas, aktif berdiskusi..." required maxlength="200">
                    </div>
                    <button type="submit" class="btn btn-sm w-100" style="background:#16a34a;color:#fff;">
                        <i class="bi bi-send me-1"></i>Beri Poin
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection
