@extends('layouts.app')
@section('title', 'Data Siswa')
@section('heading', 'Data Siswa')
@section('content')

@if(session('status'))
<div class="alert alert-success alert-dismissible fade show small py-2">
    {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Header --}}
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
    <div>
        <h5 class="fw-bold mb-0">Data Siswa</h5>
        <div class="small text-muted">Kelola data siswa dan penugasan kelas.</div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        {{-- Import --}}
        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalImport">
            <i class="bi bi-upload me-1"></i>Import Excel
        </button>
        {{-- Template --}}
        <a href="{{ route('admin.siswa.template') }}" class="btn btn-outline-success">
            <i class="bi bi-file-earmark-excel me-1"></i>Unduh Template
        </a>
        <a href="{{ route('admin.siswa.create') }}" class="btn fw-semibold" style="background:#1B3D8C;color:#fff;">
            <i class="bi bi-plus-lg me-1"></i>Tambah Siswa
        </a>
    </div>
</div>

{{-- Filter --}}
<form method="GET" class="card mb-4">
    <div class="card-body py-2">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Cari nama, email, atau NIS…"
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="kelas" class="form-select form-select-sm">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $k)
                    <option value="{{ $k->id }}" {{ request('kelas') == $k->id ? 'selected' : '' }}>
                        {{ $k->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="aktif"    {{ request('status') === 'aktif'    ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-fill">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                <a href="{{ route('admin.siswa.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </div>
    </div>
</form>

{{-- Tabel --}}
@if($siswa->isEmpty())
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-people fs-1 d-block mb-2" style="opacity:.2;color:#1B3D8C;"></i>
        Belum ada data siswa.
    </div>
</div>
@else
<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter table-hover mb-0 small">
            <thead>
                <tr>
                    <th style="width:3rem" class="text-center">#</th>
                    <th>Siswa</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th>No. HP</th>
                    <th class="text-center">L/P</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($siswa as $i => $s)
            <tr>
                <td class="text-center text-muted">{{ $siswa->firstItem() + $i }}</td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <span class="avatar avatar-xs" style="background:#1B3D8C;font-size:.6rem;">
                            {{ $s->initials }}
                        </span>
                        <div>
                            <div class="fw-semibold">{{ $s->name }}</div>
                            <div class="text-muted" style="font-size:.72rem;">{{ $s->email }}</div>
                        </div>
                    </div>
                </td>
                <td class="text-muted">{{ $s->nis_nip ?? '—' }}</td>
                <td>
                    @forelse($s->classrooms as $kelas)
                        <span class="badge rounded-pill" style="background:#1B3D8C1a;color:#1B3D8C;font-size:.65rem;">
                            {{ $kelas->name }}
                        </span>
                    @empty
                        <span class="text-muted">—</span>
                    @endforelse
                </td>
                <td class="text-muted">{{ $s->phone ?? '—' }}</td>
                <td class="text-center">
                    @if($s->gender === 'L')
                        <span class="badge bg-blue-lt text-primary" style="font-size:.65rem;">L</span>
                    @elseif($s->gender === 'P')
                        <span class="badge bg-pink-lt text-danger" style="font-size:.65rem;">P</span>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td class="text-center">
                    @if($s->is_active)
                        <span class="badge bg-success-lt text-success rounded-pill">Aktif</span>
                    @else
                        <span class="badge bg-secondary-lt text-secondary rounded-pill">Nonaktif</span>
                    @endif
                </td>
                <td class="text-end">
                    <div class="d-flex gap-1 justify-content-end">
                        <a href="{{ route('admin.siswa.edit', $s) }}"
                           class="btn btn-sm btn-outline-secondary" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.siswa.destroy', $s) }}"
                              onsubmit="return confirm('Arsipkan siswa {{ addslashes($s->name) }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="Arsipkan">
                                <i class="bi bi-archive"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer text-muted small">
        Total: {{ $siswa->total() }} siswa
    </div>
</div>

@if($siswa->hasPages())
<div class="mt-3">{{ $siswa->links() }}</div>
@endif
@endif

{{-- Modal Import --}}
<div class="modal fade" id="modalImport" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.siswa.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold">Import Siswa dari Excel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info small py-2 mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Gunakan template yang sudah disediakan.
                        <a href="{{ route('admin.siswa.template') }}" class="fw-semibold">
                            Unduh template &rarr;
                        </a>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">File Excel <span class="text-danger">*</span></label>
                        <input type="file" name="file" class="form-control"
                               accept=".xlsx,.xls" required>
                        <div class="form-text">Format: .xlsx atau .xls, maks. 5 MB</div>
                    </div>
                    <div class="small text-muted">
                        <strong>Catatan:</strong>
                        <ul class="mb-0 ps-3 mt-1">
                            <li>Baris contoh (abu-abu) harus dihapus dari file sebelum upload.</li>
                            <li>Data duplikat (email sama) akan diperbarui, tidak dibuat ulang.</li>
                            <li>Kolom <strong>Kelas</strong> harus sesuai nama kelas di sistem.</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn fw-semibold" style="background:#1B3D8C;color:#fff;">
                        <i class="bi bi-upload me-1"></i>Upload & Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
