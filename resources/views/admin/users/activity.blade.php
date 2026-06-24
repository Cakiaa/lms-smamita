@extends('layouts.app')
@section('title', 'Aktivitas User')
@section('heading', 'Riwayat Aktivitas')
@section('subheading', $user->name)
@section('content')
<div class="row g-3">
    <div class="col-lg-7"><div class="card h-100">
        <div class="card-header bg-white fw-bold">Audit Log</div>
        <div class="table-responsive"><table class="table mb-0 small align-middle">
            <thead class="table-light"><tr><th>Aksi</th><th>Path</th><th>IP</th><th>Waktu</th></tr></thead>
            <tbody>
            @forelse ($logs as $l)
                <tr><td><span class="badge text-bg-light text-uppercase">{{ $l->action }}</span></td>
                    <td>{{ $l->description }}</td><td>{{ $l->ip_address }}</td>
                    <td class="text-muted">{{ $l->created_at->diffForHumans() }}</td></tr>
            @empty <tr><td colspan="4" class="text-center text-muted py-3">Belum ada aktivitas.</td></tr>@endforelse
            </tbody></table></div>
        <div class="card-body">{{ $logs->links() }}</div>
    </div></div>
    <div class="col-lg-5"><div class="card h-100">
        <div class="card-header bg-white fw-bold">Riwayat Login</div>
        <ul class="list-group list-group-flush small">
            @forelse ($logins as $lh)
                <li class="list-group-item d-flex justify-content-between">
                    <span><i class="bi bi-{{ $lh->successful ? 'check-circle text-success' : 'x-circle text-danger' }}"></i> {{ $lh->ip_address }}</span>
                    <span class="text-muted">{{ $lh->created_at->diffForHumans() }}</span>
                </li>
            @empty <li class="list-group-item text-muted">Belum ada login.</li>@endforelse
        </ul>
    </div></div>
</div>
@endsection
