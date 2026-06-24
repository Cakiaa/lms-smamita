@extends('layouts.app')
@section('title', 'Role & Hak Akses')
@section('heading', 'Role & Hak Akses')
@section('subheading', 'RBAC dinamis — atur permission tiap role')
@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Role Baru</a>
</div>
<div class="row g-3">
    @foreach ($roles as $role)
        <div class="col-md-6 col-xl-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h6 class="fw-bold mb-0">{{ $role->display_name }}</h6>
                        @if ($role->is_system)<span class="badge text-bg-info">Sistem</span>@endif
                    </div>
                    <code class="small text-muted">{{ $role->name }}</code>
                    <p class="small text-muted mt-2 mb-3">{{ $role->description ?? '—' }}</p>
                    <div class="d-flex gap-3 small mb-3">
                        <span><i class="bi bi-people"></i> {{ $role->users_count }} user</span>
                        <span><i class="bi bi-key"></i> {{ $role->permissions_count }} izin</span>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-outline-primary">Edit Izin</a>
                        @unless ($role->is_system)
                            <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Hapus role?')">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                        @endunless
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
