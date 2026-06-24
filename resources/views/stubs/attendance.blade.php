@extends('layouts.app')
@section('title', $title)@section('heading', $title)
@section('content')
<div class="card"><div class="card-body text-center py-5">
    <i class="bi bi-cone-striped fs-1 text-warning"></i>
    <h5 class="fw-bold mt-3">Modul {{ $title }}</h5>
    <p class="text-muted mb-1">Skema database, model & controller dasar untuk modul ini sudah tersedia.</p>
    <p class="text-muted small mb-0">UI lengkap menyusul — lihat <code>docs/ROADMAP.md</code> untuk status implementasi.</p>
</div></div>
@endsection
