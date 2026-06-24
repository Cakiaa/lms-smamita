@extends('layouts.app')
@section('title', 'Manajemen User')
@section('heading', 'Manajemen User')
@section('subheading', 'CRUD, import/export, role & aktivitas')
@section('content')
<div class="d-flex flex-column flex-md-row gap-2 justify-content-between mb-3">
    <form class="d-flex gap-2 flex-wrap" method="GET">
        <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari nama/email..." style="min-width:160px;max-width:240px;">
        <select name="role" class="form-select form-select-sm" style="min-width:140px;max-width:200px;">
            <option value="">Semua role</option>
            @foreach ($roles as $r)<option value="{{ $r->name }}" @selected(($filters['role'] ?? '')===$r->name)>{{ $r->display_name }}</option>@endforeach
        </select>
        <button class="btn btn-sm btn-outline-secondary">Filter</button>
    </form>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.users.export.excel') }}" class="btn btn-sm btn-success" title="Export Excel">
            <i class="bi bi-file-earmark-excel"></i><span class="d-none d-sm-inline ms-1">Excel</span>
        </a>
        <a href="{{ route('admin.users.export.pdf') }}" class="btn btn-sm btn-danger" title="Export PDF">
            <i class="bi bi-file-earmark-pdf"></i><span class="d-none d-sm-inline ms-1">PDF</span>
        </a>
        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#importModal" title="Import">
            <i class="bi bi-upload"></i><span class="d-none d-sm-inline ms-1">Import</span>
        </button>
        <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg"></i><span class="d-none d-sm-inline ms-1">Tambah</span>
        </a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>User</th><th class="d-none d-sm-table-cell">Role</th><th>Status</th><th class="d-none d-md-table-cell">Bergabung</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($users as $u)
                <tr class="{{ $u->trashed() ? 'opacity-50' : '' }}">
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle bg-primary-subtle text-primary d-grid" style="width:36px;height:36px;place-items:center;font-size:.78rem;">{{ $u->initials }}</span>
                            <div><div class="fw-semibold small">{{ $u->name }}</div><div class="text-muted" style="font-size:.78rem;">{{ $u->email }}</div></div>
                        </div>
                    </td>
                    <td class="d-none d-sm-table-cell">@foreach ($u->roles as $r)<span class="badge text-bg-light">{{ $r->display_name }}</span> @endforeach</td>
                    <td>
                        @if ($u->trashed())
                            <span class="badge text-bg-secondary">Diarsipkan</span>
                        @else
                            <form method="POST" action="{{ route('admin.users.toggle', $u) }}" class="d-inline">@csrf @method('PATCH')
                                <button class="badge border-0 {{ $u->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</button>
                            </form>
                        @endif
                    </td>
                    <td class="small text-muted d-none d-md-table-cell">{{ $u->created_at?->format('d M Y') }}</td>
                    <td class="text-end">
                        @if ($u->trashed())
                            <form method="POST" action="{{ route('admin.users.restore', $u->id) }}" class="d-inline">@csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-success"><i class="bi bi-arrow-counterclockwise"></i></button></form>
                        @else
                            <a href="{{ route('admin.users.activity', $u) }}" class="btn btn-sm btn-outline-secondary" title="Aktivitas"><i class="bi bi-clock-history"></i></a>
                            <form method="POST" action="{{ route('admin.users.reset', $u) }}" class="d-inline">@csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-warning" title="Reset password" onclick="return confirm('Reset password user ini?')"><i class="bi bi-key"></i></button></form>
                            <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Arsipkan user ini?')">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $users->links() }}</div>

<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <form method="POST" action="{{ route('admin.users.import') }}" enctype="multipart/form-data">@csrf
            <div class="modal-header"><h6 class="modal-title">Import User dari Excel</h6><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <p class="small text-muted">Kolom: <code>nama, email, phone, role, password</code></p>
                <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
            </div>
            <div class="modal-footer"><button class="btn btn-primary">Import</button></div>
        </form>
    </div></div>
</div>
@endsection
