@extends('layouts.app')
@section('title', 'Student Class')
@section('heading', 'Kelas')
@section('content')

@if(session('status'))
<div class="alert alert-success alert-dismissible fade show small py-2">
    {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2 py-3">
        <h5 class="mb-0 fw-bold">Student Class</h5>
        <a href="{{ route('admin.kelas.create') }}" class="btn btn-sm fw-semibold"
           style="background:#1B3D8C;color:#fff;">
            <i class="bi bi-plus-lg me-1"></i>Tambah Kelas
        </a>
    </div>

    <div class="card-body border-bottom py-2 d-flex align-items-center justify-content-between flex-wrap gap-2">
        {{-- Show entries --}}
        <div class="d-flex align-items-center gap-2 small text-muted">
            Show
            <select id="perPageSelect" class="form-select form-select-sm" style="width:auto;">
                <option value="10"  {{ request('per_page', 25) == 10  ? 'selected' : '' }}>10 rows</option>
                <option value="25"  {{ request('per_page', 25) == 25  ? 'selected' : '' }}>25 rows</option>
                <option value="50"  {{ request('per_page', 25) == 50  ? 'selected' : '' }}>50 rows</option>
                <option value="100" {{ request('per_page', 25) == 100 ? 'selected' : '' }}>100 rows</option>
            </select>
            entries
        </div>

        {{-- Search --}}
        <div class="d-flex align-items-center gap-2 small text-muted">
            Search:
            <input type="text" id="kelasSearch" class="form-control form-control-sm"
                   style="width:200px;" placeholder="Cari nama kelas…"
                   value="{{ request('search') }}" autocomplete="off">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-vcenter table-hover mb-0" id="kelasTable">
            <thead>
                <tr style="background:#f8f9fa;">
                    <th style="width:60px;">NO</th>
                    <th>NAMA</th>
                    <th style="width:100px;" class="text-center">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
            @forelse($kelas as $k)
            <tr>
                <td class="text-muted">{{ $kelas->firstItem() + $loop->index }}</td>
                <td class="fw-semibold">{{ $k->name }}</td>
                <td class="text-center">
                    <a href="{{ route('admin.kelas.edit', $k) }}"
                       class="btn btn-sm"
                       style="background:#1B3D8C;color:#fff;padding:.3rem .55rem;"
                       title="Kelola Siswa">
                        <i class="bi bi-people-fill" style="font-size:.95rem;"></i>
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center text-muted py-5">
                    <i class="bi bi-building fs-2 d-block mb-2" style="opacity:.2;color:#1B3D8C;"></i>
                    Belum ada kelas.
                    <div class="mt-2">
                        <a href="{{ route('admin.kelas.create') }}" class="btn btn-sm"
                           style="background:#1B3D8C;color:#fff;">
                            <i class="bi bi-plus-lg me-1"></i>Buat Kelas Pertama
                        </a>
                    </div>
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($kelas->hasPages() || $kelas->total() > 0)
    <div class="card-footer d-flex align-items-center justify-content-between flex-wrap gap-2 py-2">
        <div class="small text-muted">
            @if($kelas->total() > 0)
                Showing {{ $kelas->firstItem() }} to {{ $kelas->lastItem() }} of {{ $kelas->total() }} entries
            @endif
        </div>
        {{ $kelas->appends(request()->query())->links() }}
    </div>
    @endif
</div>

<script>
(function () {
    const searchInput = document.getElementById('kelasSearch');
    const perPageSelect = document.getElementById('perPageSelect');

    function applyFilters() {
        const params = new URLSearchParams(window.location.search);
        const search = searchInput.value.trim();
        const perPage = perPageSelect.value;

        if (search) params.set('search', search); else params.delete('search');
        params.set('per_page', perPage);
        params.delete('page');

        window.location.href = window.location.pathname + '?' + params.toString();
    }

    perPageSelect.addEventListener('change', applyFilters);

    let debounceTimer;
    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(applyFilters, 400);
    });

    searchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') { clearTimeout(debounceTimer); applyFilters(); }
    });
})();
</script>

@endsection
