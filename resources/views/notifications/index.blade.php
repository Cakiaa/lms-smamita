@extends('layouts.app')
@section('title','Notifikasi')@section('heading','Notifikasi')
@section('content')
<div class="card"><ul class="list-group list-group-flush">
@forelse ($notifications as $n)
    <li class="list-group-item d-flex justify-content-between">
        <div>
            <div class="fw-semibold small">{{ $n->data['title'] ?? 'Notifikasi' }}</div>
            <div class="text-muted small">{{ $n->data['message'] ?? '' }}</div>
        </div>
        <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
    </li>
@empty
    <li class="list-group-item text-center text-muted py-5">Tidak ada notifikasi.</li>
@endforelse
</ul></div>
<div class="mt-3">{{ $notifications->links() }}</div>
@endsection
