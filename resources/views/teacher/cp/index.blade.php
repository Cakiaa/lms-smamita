@extends('layouts.app')
@section('title','Capaian Pembelajaran')
@section('heading','Capaian Pembelajaran — ' . $course->title)
@section('content')

@if(session('status'))
    <div class="alert alert-success py-2 small alert-dismissible fade show mb-3">
        {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small">{{ $cpList->count() }} capaian pembelajaran terdaftar</span>
    <button class="btn btn-sm" style="background:#1B3D8C;color:#fff;" data-bs-toggle="modal" data-bs-target="#modalCP">
        <i class="bi bi-plus-lg me-1"></i>Tambah CP
    </button>
</div>

{{-- Daftar CP ----------------------------------------------------------------}}
@forelse($cpList as $cp)
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <div>
                @if($cp->kode)
                <span class="badge text-bg-primary me-1" style="font-size:.7rem;">{{ $cp->kode }}</span>
                @endif
                @if($cp->elemen)
                <span class="badge text-bg-secondary me-1" style="font-size:.7rem;">{{ $cp->elemen }}</span>
                @endif
                <span class="fw-semibold small">{{ $cp->deskripsi }}</span>
            </div>
            <div class="d-flex gap-1 flex-shrink-0">
                <button class="btn btn-xs btn-outline-primary" style="font-size:.7rem;padding:.15rem .45rem;"
                        onclick="editCP({{ $cp->id }}, '{{ addslashes($cp->kode) }}', '{{ addslashes($cp->elemen) }}', '{{ addslashes($cp->deskripsi) }}', '{{ addslashes($cp->alur_tujuan_pembelajaran) }}')">
                    <i class="bi bi-pencil"></i>
                </button>
                <form method="POST" action="{{ route('cp.destroy', $cp) }}" class="d-inline" onsubmit="return confirm('Hapus CP ini beserta semua TP-nya?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-xs btn-outline-danger" style="font-size:.7rem;padding:.15rem .45rem;"><i class="bi bi-trash"></i></button>
                </form>
            </div>
        </div>

        @if($cp->alur_tujuan_pembelajaran)
        <div class="text-muted small mb-2" style="font-size:.75rem;"><i class="bi bi-arrow-right me-1"></i>{{ $cp->alur_tujuan_pembelajaran }}</div>
        @endif

        {{-- Tujuan Pembelajaran per CP ----------------------------------------}}
        @if($cp->tujuan->count())
        <div class="ps-2 border-start border-2 mt-2" style="border-color:#1B3D8C!important;">
            <div class="text-muted mb-1" style="font-size:.7rem;font-weight:600;">TUJUAN PEMBELAJARAN</div>
            @foreach($cp->tujuan as $tp)
            <div class="d-flex align-items-start justify-content-between small mb-1 gap-2">
                <div>
                    @if($tp->kode)<span class="fw-semibold" style="color:#1B3D8C;">{{ $tp->kode }}</span> @endif
                    {{ $tp->deskripsi }}
                </div>
                <form method="POST" action="{{ route('cp.tp.destroy', $tp) }}" class="d-inline flex-shrink-0" onsubmit="return confirm('Hapus TP ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-xs btn-outline-danger" style="font-size:.65rem;padding:.1rem .3rem;"><i class="bi bi-x"></i></button>
                </form>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Tambah TP inline --------------------------------------------------}}
        <form method="POST" action="{{ route('cp.tp.store', $cp) }}" class="mt-2 d-flex gap-2 align-items-center flex-wrap">
            @csrf
            <input type="text" name="kode" placeholder="Kode TP" class="form-control form-control-sm" style="width:90px;">
            <input type="text" name="deskripsi" placeholder="Deskripsi Tujuan Pembelajaran..." class="form-control form-control-sm flex-grow-1" required>
            <button class="btn btn-sm btn-outline-primary" style="font-size:.75rem;">+ TP</button>
        </form>
    </div>
</div>
@empty
<div class="text-center text-muted py-5">
    <i class="bi bi-bullseye fs-2 d-block mb-2"></i>
    Belum ada Capaian Pembelajaran. Klik "Tambah CP" untuk mulai.
</div>
@endforelse

{{-- Modal Tambah / Edit CP ---------------------------------------------------}}
<div class="modal fade" id="modalCP" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background:#1B3D8C;color:#fff;">
                <h6 class="modal-title" id="cpModalTitle">Tambah Capaian Pembelajaran</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="cpForm" method="POST" action="{{ route('cp.store', $course) }}">
                @csrf
                <input type="hidden" id="cpFormMethod" name="_method" value="">
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Kode</label>
                            <input type="text" name="kode" id="cpKode" class="form-control" placeholder="CP.1">
                        </div>
                        <div class="col-8">
                            <label class="form-label small fw-semibold">Elemen</label>
                            <input type="text" name="elemen" id="cpElemen" class="form-control" placeholder="Pengetahuan / Keterampilan / Sikap">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Deskripsi Capaian <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" id="cpDeskripsi" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Alur Tujuan Pembelajaran (ATP)</label>
                        <textarea name="alur_tujuan_pembelajaran" id="cpAtp" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm" style="background:#1B3D8C;color:#fff;" id="cpSubmitBtn">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editCP(id, kode, elemen, deskripsi, atp) {
    document.getElementById('cpModalTitle').textContent = 'Edit Capaian Pembelajaran';
    document.getElementById('cpForm').action        = `/cp/item/${id}`;
    document.getElementById('cpFormMethod').value   = 'PATCH';
    document.getElementById('cpKode').value         = kode;
    document.getElementById('cpElemen').value       = elemen;
    document.getElementById('cpDeskripsi').value    = deskripsi;
    document.getElementById('cpAtp').value          = atp;
    new bootstrap.Modal(document.getElementById('modalCP')).show();
}

document.getElementById('modalCP').addEventListener('hidden.bs.modal', () => {
    document.getElementById('cpModalTitle').textContent = 'Tambah Capaian Pembelajaran';
    document.getElementById('cpForm').action            = '{{ route("cp.store", $course) }}';
    document.getElementById('cpFormMethod').value       = '';
    document.getElementById('cpForm').reset();
});
</script>
@endsection
