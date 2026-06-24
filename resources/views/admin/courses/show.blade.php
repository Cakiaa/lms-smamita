@extends('layouts.app')
@section('title', $course->title . ' — Builder')
@section('content')

@php
    $typeIcons = ['video'=>'play-btn-fill','pdf'=>'file-pdf-fill','ppt'=>'file-ppt-fill','audio'=>'music-note-beamed','link'=>'link-45deg','html'=>'code-slash'];
    $typeColors = ['video'=>'#1B3D8C','pdf'=>'#E05500','ppt'=>'#F5A623','audio'=>'#2563EB','link'=>'#0891B2','html'=>'#059669'];
    $allMaterials = $course->modules->flatMap(fn($m) => $m->chapters->flatMap(fn($c) => $c->materials));
@endphp

{{-- ── Breadcrumb + actions ─────────────────────────────────── --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="{{ route('admin.courses.index') }}">Kursus</a></li>
            <li class="breadcrumb-item active">{{ Str::limit($course->title, 40) }}</li>
        </ol></nav>
        <h5 class="fw-bold mb-0 mt-1">{{ $course->title }}</h5>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-pencil me-1"></i>Edit Info
        </a>
        <span class="badge align-self-center py-2 px-3 text-bg-{{ $course->status === 'published' ? 'success' : ($course->status === 'archived' ? 'secondary' : 'warning') }}">
            {{ ucfirst($course->status) }}
        </span>
    </div>
</div>

<div class="row g-4">

    {{-- ── Left: course summary ────────────────────────────────── --}}
    <div class="col-lg-3">
        <div class="card border-0 shadow-sm mb-3">
            @if($course->thumbnail)
                <img src="{{ Storage::url($course->thumbnail) }}" class="card-img-top rounded-top" style="object-fit:cover;height:140px;" alt="">
            @endif
            <div class="card-body small">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="badge rounded-pill" style="background:rgba(27,61,140,.1);color:#1B3D8C;">{{ ucfirst($course->level) }}</span>
                    @if($course->category)<span class="badge text-bg-light">{{ $course->category->name }}</span>@endif
                </div>
                <div class="text-muted mb-1"><i class="bi bi-person-video3 me-1"></i>{{ $course->instructor?->name ?? '–' }}</div>
                <div class="text-muted mb-1"><i class="bi bi-collection me-1"></i>{{ $course->modules->count() }} modul · {{ $course->modules->sum(fn($m) => $m->chapters->count()) }} bab</div>
                <div class="text-muted"><i class="bi bi-file-earmark me-1"></i>{{ $allMaterials->count() }} materi</div>
            </div>
        </div>

        {{-- Petunjuk --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body small text-muted">
                <div class="fw-semibold mb-2" style="color:#1B3D8C;"><i class="bi bi-info-circle me-1"></i>Panduan Builder</div>
                <div class="d-flex align-items-start gap-2 mb-1"><i class="bi bi-grip-vertical mt-1" style="color:#F5A623;"></i><span>Drag gagang untuk ubah urutan</span></div>
                <div class="d-flex align-items-start gap-2 mb-1"><i class="bi bi-folder2 mt-1" style="color:#1B3D8C;"></i><span>Modul &rarr; Bab &rarr; Materi</span></div>
                <div class="d-flex align-items-start gap-2"><i class="bi bi-check2-circle mt-1" style="color:#059669;"></i><span>Urutan tersimpan otomatis</span></div>
            </div>
        </div>
    </div>

    {{-- ── Right: builder ──────────────────────────────────────── --}}
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between py-3">
                <span class="fw-semibold"><i class="bi bi-diagram-3 me-2" style="color:#1B3D8C;"></i>Struktur Kursus</span>
                <button class="btn btn-sm" style="background:#1B3D8C;color:#fff;" onclick="openAddModule()">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Modul
                </button>
            </div>
            <div class="card-body p-3">

                {{-- Module list --}}
                <div id="modules-sortable">
                @forelse($course->modules as $m)
                    <div class="module-item mb-3" id="module-{{ $m->id }}" data-id="{{ $m->id }}">
                        <div class="card border" style="border-color:rgba(27,61,140,.2)!important;">
                            {{-- Module header --}}
                            <div class="card-header d-flex align-items-center gap-2 py-2 px-3"
                                 style="background:rgba(27,61,140,.05);">
                                <i class="bi bi-grip-vertical drag-handle text-muted" style="cursor:grab;font-size:1.1rem;"></i>
                                <i class="bi bi-folder2-open" style="color:#1B3D8C;"></i>
                                <span class="fw-semibold flex-grow-1 module-title">{{ $m->title }}</span>
                                <span class="badge text-bg-light me-1 small">{{ $m->chapters->count() }} bab</span>
                                <button class="btn btn-link btn-sm p-1 text-muted" title="Edit modul"
                                        onclick="openEditModule({{ $m->id }}, {{ json_encode($m->title) }}, {{ json_encode($m->description) }})">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-link btn-sm p-1 text-danger" title="Hapus modul"
                                        onclick="confirmDelete('module', {{ $m->id }}, this.closest('.module-item'))">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <button class="btn btn-sm ms-1" style="background:#F5A623;color:#fff;font-size:.75rem;"
                                        onclick="openAddChapter({{ $m->id }})">
                                    <i class="bi bi-plus-lg"></i> Bab
                                </button>
                            </div>
                            {{-- Chapter list --}}
                            <div class="card-body p-2">
                                <div class="chapters-list" id="chapters-{{ $m->id }}" data-module-id="{{ $m->id }}">
                                @foreach($m->chapters as $ch)
                                    <div class="chapter-item mb-2" id="chapter-{{ $ch->id }}" data-id="{{ $ch->id }}">
                                        <div class="border rounded p-0" style="border-color:#e2e8f0!important;">
                                            {{-- Chapter header --}}
                                            <div class="d-flex align-items-center gap-2 px-3 py-2"
                                                 style="background:#fafbfc;">
                                                <i class="bi bi-grip-vertical drag-handle text-muted" style="cursor:grab;"></i>
                                                <i class="bi bi-journal-text" style="color:#F5A623;font-size:.9rem;"></i>
                                                <span class="fw-semibold small flex-grow-1 chapter-title">{{ $ch->title }}</span>
                                                <span class="badge text-bg-light small">{{ $ch->materials->count() }} materi</span>
                                                <button class="btn btn-link btn-sm p-1 text-muted"
                                                        onclick="openEditChapter({{ $ch->id }}, {{ json_encode($ch->title) }})">
                                                    <i class="bi bi-pencil" style="font-size:.8rem;"></i>
                                                </button>
                                                <button class="btn btn-link btn-sm p-1 text-danger"
                                                        onclick="confirmDelete('chapter', {{ $ch->id }}, this.closest('.chapter-item'))">
                                                    <i class="bi bi-trash" style="font-size:.8rem;"></i>
                                                </button>
                                                <button class="btn btn-sm" style="background:#1B3D8C;color:#fff;font-size:.7rem;padding:.2rem .5rem;"
                                                        onclick="openAddMaterial({{ $ch->id }})">
                                                    <i class="bi bi-plus-lg"></i> Materi
                                                </button>
                                            </div>
                                            {{-- Material list --}}
                                            <div class="materials-list px-2 pb-1" id="materials-{{ $ch->id }}"
                                                 data-chapter-id="{{ $ch->id }}">
                                            @foreach($ch->materials as $mat)
                                                <div class="material-item d-flex align-items-center gap-2 px-2 py-1 my-1 rounded"
                                                     id="material-{{ $mat->id }}" data-id="{{ $mat->id }}"
                                                     style="background:#fff;border:1px solid #e9ecef;">
                                                    <i class="bi bi-grip-vertical drag-handle text-muted" style="cursor:grab;font-size:.9rem;"></i>
                                                    <i class="bi bi-{{ $typeIcons[$mat->type] ?? 'file' }}" style="color:{{ $typeColors[$mat->type] ?? '#666' }};font-size:.95rem;"></i>
                                                    <span class="small flex-grow-1 material-title">{{ $mat->title }}</span>
                                                    <span class="badge rounded-pill" style="font-size:.65rem;background:{{ $typeColors[$mat->type] ?? '#666' }}22;color:{{ $typeColors[$mat->type] ?? '#666' }};">
                                                        {{ strtoupper($mat->type) }}
                                                    </span>
                                                    @if($mat->is_preview)
                                                        <span class="badge text-bg-success rounded-pill" style="font-size:.65rem;">Preview</span>
                                                    @endif
                                                    <button class="btn btn-link btn-sm p-0 text-muted"
                                                            onclick="openEditMaterial({{ $mat->id }})">
                                                        <i class="bi bi-pencil" style="font-size:.8rem;"></i>
                                                    </button>
                                                    <button class="btn btn-link btn-sm p-0 text-danger"
                                                            onclick="confirmDelete('material', {{ $mat->id }}, this.closest('.material-item'))">
                                                        <i class="bi bi-trash" style="font-size:.8rem;"></i>
                                                    </button>
                                                </div>
                                            @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div id="empty-state" class="text-center py-5 text-muted">
                        <i class="bi bi-collection fs-1 d-block mb-2" style="opacity:.2;"></i>
                        Belum ada modul. Klik <strong>Tambah Modul</strong> untuk mulai.
                    </div>
                @endforelse
                </div>

            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════
     MODALS
══════════════════════════════════════════════════════════════ --}}

{{-- Modal: Add / Edit Module --}}
<div class="modal fade" id="modalModule" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background:#1B3D8C;">
                <h6 class="modal-title text-white fw-bold" id="modalModuleTitle">Tambah Modul</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="moduleId">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Judul Modul</label>
                    <input type="text" id="moduleTitle" class="form-control" placeholder="cth. Pengantar Pemrograman">
                </div>
                <div class="mb-1">
                    <label class="form-label small fw-semibold">Deskripsi <span class="text-muted fw-normal">(opsional)</span></label>
                    <textarea id="moduleDesc" class="form-control" rows="2" placeholder="Deskripsi singkat modul…"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-sm text-white" style="background:#1B3D8C;" onclick="saveModule()">
                    <i class="bi bi-check-lg me-1"></i>Simpan
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal: Add / Edit Chapter --}}
<div class="modal fade" id="modalChapter" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background:#F5A623;">
                <h6 class="modal-title text-white fw-bold" id="modalChapterTitle">Tambah Bab</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="chapterId">
                <input type="hidden" id="chapterModuleId">
                <div class="mb-1">
                    <label class="form-label small fw-semibold">Judul Bab</label>
                    <input type="text" id="chapterTitle" class="form-control" placeholder="cth. Variabel dan Tipe Data">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-sm text-white" style="background:#F5A623;" onclick="saveChapter()">
                    <i class="bi bi-check-lg me-1"></i>Simpan
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal: Add / Edit Material --}}
<div class="modal fade" id="modalMaterial" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background:#1B3D8C;">
                <h6 class="modal-title text-white fw-bold" id="modalMaterialTitle">Tambah Materi</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="materialId">
                <input type="hidden" id="materialChapterId">

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Judul Materi</label>
                        <input type="text" id="matTitle" class="form-control" placeholder="cth. Video Pengantar">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Tipe</label>
                        <select id="matType" class="form-select" onchange="onTypeChange()">
                            <option value="video">Video</option>
                            <option value="pdf">PDF</option>
                            <option value="ppt">PPT</option>
                            <option value="audio">Audio</option>
                            <option value="link">Link</option>
                            <option value="html">HTML / Teks</option>
                        </select>
                    </div>

                    {{-- Video source --}}
                    <div id="fieldVideoSource" class="col-12 d-none">
                        <label class="form-label small fw-semibold">Sumber Video</label>
                        <select id="matVideoSource" class="form-select" onchange="onVideoSourceChange()">
                            <option value="youtube">YouTube</option>
                            <option value="vimeo">Vimeo</option>
                            <option value="stream">URL Stream</option>
                            <option value="upload">Upload File</option>
                        </select>
                    </div>

                    {{-- External URL (youtube/vimeo/stream/link) --}}
                    <div id="fieldExternalUrl" class="col-12 d-none">
                        <label class="form-label small fw-semibold" id="labelExternalUrl">URL</label>
                        <input type="text" id="matExternalUrl" class="form-control" placeholder="https://…">
                    </div>

                    {{-- File upload (pdf/ppt/audio/video-upload) --}}
                    <div id="fieldFile" class="col-12 d-none">
                        <label class="form-label small fw-semibold">Upload File</label>
                        <input type="file" id="matFile" class="form-control">
                        <div class="form-text" id="fileHint">PDF, PPT, Audio — maks 100 MB</div>
                        <div id="currentFileInfo" class="mt-1 small text-muted d-none">
                            File saat ini: <span id="currentFileName"></span>
                        </div>
                    </div>

                    {{-- HTML content --}}
                    <div id="fieldHtml" class="col-12 d-none">
                        <label class="form-label small fw-semibold">Konten HTML / Teks</label>
                        <textarea id="matHtml" class="form-control" rows="6" placeholder="Tulis konten teks atau HTML…"></textarea>
                    </div>

                    {{-- Shared fields --}}
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Durasi <span class="text-muted fw-normal">(detik)</span></label>
                        <input type="number" id="matDuration" class="form-control" min="0" value="0">
                    </div>
                    <div class="col-md-8 d-flex align-items-end">
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" id="matPreview">
                            <label class="form-check-label small" for="matPreview">
                                Tampilkan sebagai <strong>preview gratis</strong> (dapat dilihat tanpa enroll)
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-sm text-white" style="background:#1B3D8C;" onclick="saveMaterial()">
                    <i class="bi bi-check-lg me-1"></i>Simpan Materi
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Toast --}}
<div class="position-fixed bottom-0 end-0 p-3" style="z-index:9999;">
    <div id="lmsToast" class="toast align-items-center border-0 text-white" role="alert">
        <div class="d-flex">
            <div class="toast-body small" id="toastMsg"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════
     SCRIPTS
══════════════════════════════════════════════════════════════ --}}
@push('scripts')
<script type="module">
import Sortable from '/node_modules/sortablejs/modular/sortable.esm.js';
</script>
@endpush

<script>
(function () {
'use strict';

const CSRF        = document.querySelector('meta[name=csrf-token]').content;
const COURSE_ID   = {{ $course->id }};
const TYPE_ICONS  = @json($typeIcons);
const TYPE_COLORS = @json($typeColors);

// ─── Helpers ────────────────────────────────────────────────────────────────

function esc(s) {
    return String(s ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function showToast(msg, ok = true) {
    const el = document.getElementById('lmsToast');
    el.style.background = ok ? '#1B3D8C' : '#E05500';
    document.getElementById('toastMsg').textContent = msg;
    bootstrap.Toast.getOrCreateInstance(el, {delay:2800}).show();
}

async function api(url, method = 'GET', body = null) {
    const opts = {
        method,
        headers: {'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json'},
    };
    if (body instanceof FormData) {
        opts.body = body;
    } else if (body) {
        opts.headers['Content-Type'] = 'application/json';
        opts.body = JSON.stringify(body);
    }
    const res = await fetch(url, opts);
    if (!res.ok) throw new Error(await res.text());
    return res.json();
}

function initSortable(el, onEnd) {
    if (!el) return;
    // eslint-disable-next-line no-undef
    Sortable.create(el, {
        handle: '.drag-handle',
        animation: 150,
        ghostClass: 'sortable-ghost',
        onEnd,
    });
}

// ─── SortableJS bootstrap ───────────────────────────────────────────────────
// Loaded via CDN in <head> supplemental script tag (see bottom of file)
// initSortables() is called after Sortable is available

function initAllSortables() {
    // Modules
    initSortable(document.getElementById('modules-sortable'), async () => {
        const ids = [...document.querySelectorAll('#modules-sortable .module-item')].map(el => +el.dataset.id);
        await api('{{ route('admin.modules.reorder') }}', 'POST', {ids}).catch(() => {});
    });

    // Chapters & Materials
    document.querySelectorAll('.chapters-list').forEach(el => initChapterSortable(el));
    document.querySelectorAll('.materials-list').forEach(el => initMaterialSortable(el));
}

function initChapterSortable(el) {
    if (!el || el._sortable) return;
    el._sortable = true;
    initSortable(el, async () => {
        const ids = [...el.querySelectorAll('.chapter-item')].map(e => +e.dataset.id);
        await api('{{ route('admin.chapters.reorder') }}', 'POST', {ids}).catch(() => {});
    });
}

function initMaterialSortable(el) {
    if (!el || el._sortable) return;
    el._sortable = true;
    initSortable(el, async () => {
        const ids = [...el.querySelectorAll('.material-item')].map(e => +e.dataset.id);
        await api('{{ route('admin.materials.reorder') }}', 'POST', {ids}).catch(() => {});
    });
}

// ─── Delete ─────────────────────────────────────────────────────────────────

window.confirmDelete = async function (type, id, el) {
    const labels = {module: 'modul dan semua isinya', chapter: 'bab dan semua materinya', material: 'materi ini'};
    if (!confirm(`Hapus ${labels[type]}?`)) return;
    const urls = {
        module:   `/admin/modules/${id}`,
        chapter:  `/admin/chapters/${id}`,
        material: `/admin/materials/${id}`,
    };
    try {
        await api(urls[type], 'DELETE');
        el.remove();
        showToast('Berhasil dihapus.');
    } catch { showToast('Gagal menghapus.', false); }
};

// ─── Modules ─────────────────────────────────────────────────────────────────

window.openAddModule = function () {
    document.getElementById('moduleId').value    = '';
    document.getElementById('moduleTitle').value = '';
    document.getElementById('moduleDesc').value  = '';
    document.getElementById('modalModuleTitle').textContent = 'Tambah Modul';
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalModule')).show();
};

window.openEditModule = function (id, title, desc) {
    document.getElementById('moduleId').value    = id;
    document.getElementById('moduleTitle').value = title ?? '';
    document.getElementById('moduleDesc').value  = desc  ?? '';
    document.getElementById('modalModuleTitle').textContent = 'Edit Modul';
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalModule')).show();
};

window.saveModule = async function () {
    const id    = document.getElementById('moduleId').value;
    const title = document.getElementById('moduleTitle').value.trim();
    const desc  = document.getElementById('moduleDesc').value.trim();
    if (!title) { alert('Judul modul wajib diisi.'); return; }

    try {
        if (id) {
            await api(`/admin/modules/${id}`, 'PATCH', {title, description: desc});
            document.getElementById(`module-${id}`).querySelector('.module-title').textContent = title;
            showToast('Modul diperbarui.');
        } else {
            const res = await api(`/admin/courses/${COURSE_ID}/modules`, 'POST', {title, description: desc});
            const m   = res.module;
            document.getElementById('empty-state')?.remove();
            document.getElementById('modules-sortable').insertAdjacentHTML('beforeend', moduleHtml(m));
            initChapterSortable(document.getElementById(`chapters-${m.id}`));
            showToast('Modul ditambahkan.');
        }
        bootstrap.Modal.getInstance(document.getElementById('modalModule')).hide();
    } catch { showToast('Gagal menyimpan modul.', false); }
};

function moduleHtml(m) {
    return `
<div class="module-item mb-3" id="module-${m.id}" data-id="${m.id}">
  <div class="card border" style="border-color:rgba(27,61,140,.2)!important;">
    <div class="card-header d-flex align-items-center gap-2 py-2 px-3" style="background:rgba(27,61,140,.05);">
      <i class="bi bi-grip-vertical drag-handle text-muted" style="cursor:grab;font-size:1.1rem;"></i>
      <i class="bi bi-folder2-open" style="color:#1B3D8C;"></i>
      <span class="fw-semibold flex-grow-1 module-title">${esc(m.title)}</span>
      <span class="badge text-bg-light me-1 small">0 bab</span>
      <button class="btn btn-link btn-sm p-1 text-muted" onclick="openEditModule(${m.id}, ${JSON.stringify(m.title)}, ${JSON.stringify(m.description ?? '')})"><i class="bi bi-pencil"></i></button>
      <button class="btn btn-link btn-sm p-1 text-danger" onclick="confirmDelete('module', ${m.id}, this.closest('.module-item'))"><i class="bi bi-trash"></i></button>
      <button class="btn btn-sm ms-1" style="background:#F5A623;color:#fff;font-size:.75rem;" onclick="openAddChapter(${m.id})"><i class="bi bi-plus-lg"></i> Bab</button>
    </div>
    <div class="card-body p-2">
      <div class="chapters-list" id="chapters-${m.id}" data-module-id="${m.id}"></div>
    </div>
  </div>
</div>`;
}

// ─── Chapters ────────────────────────────────────────────────────────────────

window.openAddChapter = function (moduleId) {
    document.getElementById('chapterId').value      = '';
    document.getElementById('chapterModuleId').value = moduleId;
    document.getElementById('chapterTitle').value   = '';
    document.getElementById('modalChapterTitle').textContent = 'Tambah Bab';
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalChapter')).show();
};

window.openEditChapter = function (id, title) {
    document.getElementById('chapterId').value    = id;
    document.getElementById('chapterTitle').value = title ?? '';
    document.getElementById('modalChapterTitle').textContent = 'Edit Bab';
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalChapter')).show();
};

window.saveChapter = async function () {
    const id       = document.getElementById('chapterId').value;
    const moduleId = document.getElementById('chapterModuleId').value;
    const title    = document.getElementById('chapterTitle').value.trim();
    if (!title) { alert('Judul bab wajib diisi.'); return; }

    try {
        if (id) {
            await api(`/admin/chapters/${id}`, 'PATCH', {title});
            document.getElementById(`chapter-${id}`).querySelector('.chapter-title').textContent = title;
            showToast('Bab diperbarui.');
        } else {
            const res = await api(`/admin/modules/${moduleId}/chapters`, 'POST', {title});
            const ch  = res.chapter;
            const list = document.getElementById(`chapters-${moduleId}`);
            list.insertAdjacentHTML('beforeend', chapterHtml(ch));
            initMaterialSortable(document.getElementById(`materials-${ch.id}`));
            initChapterSortable(list);
            showToast('Bab ditambahkan.');
        }
        bootstrap.Modal.getInstance(document.getElementById('modalChapter')).hide();
    } catch { showToast('Gagal menyimpan bab.', false); }
};

function chapterHtml(ch) {
    return `
<div class="chapter-item mb-2" id="chapter-${ch.id}" data-id="${ch.id}">
  <div class="border rounded p-0" style="border-color:#e2e8f0!important;">
    <div class="d-flex align-items-center gap-2 px-3 py-2" style="background:#fafbfc;">
      <i class="bi bi-grip-vertical drag-handle text-muted" style="cursor:grab;"></i>
      <i class="bi bi-journal-text" style="color:#F5A623;font-size:.9rem;"></i>
      <span class="fw-semibold small flex-grow-1 chapter-title">${esc(ch.title)}</span>
      <span class="badge text-bg-light small">0 materi</span>
      <button class="btn btn-link btn-sm p-1 text-muted" onclick="openEditChapter(${ch.id}, ${JSON.stringify(ch.title)})"><i class="bi bi-pencil" style="font-size:.8rem;"></i></button>
      <button class="btn btn-link btn-sm p-1 text-danger" onclick="confirmDelete('chapter', ${ch.id}, this.closest('.chapter-item'))"><i class="bi bi-trash" style="font-size:.8rem;"></i></button>
      <button class="btn btn-sm" style="background:#1B3D8C;color:#fff;font-size:.7rem;padding:.2rem .5rem;" onclick="openAddMaterial(${ch.id})"><i class="bi bi-plus-lg"></i> Materi</button>
    </div>
    <div class="materials-list px-2 pb-1" id="materials-${ch.id}" data-chapter-id="${ch.id}"></div>
  </div>
</div>`;
}

// ─── Materials ───────────────────────────────────────────────────────────────

window.openAddMaterial = function (chapterId) {
    document.getElementById('materialId').value        = '';
    document.getElementById('materialChapterId').value = chapterId;
    document.getElementById('matTitle').value     = '';
    document.getElementById('matType').value      = 'video';
    document.getElementById('matDuration').value  = '0';
    document.getElementById('matPreview').checked = false;
    document.getElementById('matExternalUrl').value = '';
    document.getElementById('matHtml').value      = '';
    document.getElementById('matFile').value      = '';
    document.getElementById('currentFileInfo').classList.add('d-none');
    document.getElementById('modalMaterialTitle').textContent = 'Tambah Materi';
    onTypeChange();
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalMaterial')).show();
};

window.openEditMaterial = async function (id) {
    document.getElementById('modalMaterialTitle').textContent = 'Edit Materi';
    try {
        const mat = await api(`/admin/materials/${id}`);
        document.getElementById('materialId').value        = mat.id;
        document.getElementById('materialChapterId').value = mat.chapter_id;
        document.getElementById('matTitle').value     = mat.title  ?? '';
        document.getElementById('matType').value      = mat.type   ?? 'video';
        document.getElementById('matDuration').value  = mat.duration_seconds ?? 0;
        document.getElementById('matPreview').checked = !!mat.is_preview;
        document.getElementById('matExternalUrl').value = mat.external_url ?? '';
        document.getElementById('matHtml').value      = mat.html_content ?? '';
        document.getElementById('matFile').value      = '';
        if (mat.file_path) {
            document.getElementById('currentFileName').textContent = mat.file_path.split('/').pop();
            document.getElementById('currentFileInfo').classList.remove('d-none');
        } else {
            document.getElementById('currentFileInfo').classList.add('d-none');
        }
        if (mat.video_source) document.getElementById('matVideoSource').value = mat.video_source;
        onTypeChange();
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalMaterial')).show();
    } catch { showToast('Gagal memuat data materi.', false); }
};

window.onTypeChange = function () {
    const type = document.getElementById('matType').value;
    document.getElementById('fieldVideoSource').classList.toggle('d-none', type !== 'video');
    document.getElementById('fieldHtml').classList.toggle('d-none', type !== 'html');

    if (type === 'video') {
        onVideoSourceChange();
    } else if (['pdf','ppt','audio'].includes(type)) {
        document.getElementById('fieldExternalUrl').classList.add('d-none');
        document.getElementById('fieldFile').classList.remove('d-none');
        document.getElementById('fileHint').textContent = type === 'audio' ? 'MP3, WAV — maks 100 MB' : type.toUpperCase() + ' — maks 100 MB';
    } else if (type === 'link') {
        document.getElementById('fieldExternalUrl').classList.remove('d-none');
        document.getElementById('labelExternalUrl').textContent = 'URL Tautan';
        document.getElementById('fieldFile').classList.add('d-none');
    } else {
        document.getElementById('fieldExternalUrl').classList.add('d-none');
        document.getElementById('fieldFile').classList.add('d-none');
    }
};

window.onVideoSourceChange = function () {
    const src = document.getElementById('matVideoSource').value;
    const needUrl  = ['youtube','vimeo','stream'].includes(src);
    const needFile = src === 'upload';
    document.getElementById('fieldExternalUrl').classList.toggle('d-none', !needUrl);
    document.getElementById('fieldFile').classList.toggle('d-none', !needFile);
    const labels = {youtube: 'URL YouTube', vimeo: 'URL Vimeo', stream: 'URL Stream'};
    document.getElementById('labelExternalUrl').textContent = labels[src] ?? 'URL';
    if (needFile) document.getElementById('fileHint').textContent = 'MP4, MOV, MKV — maks 100 MB';
};

window.saveMaterial = async function () {
    const id        = document.getElementById('materialId').value;
    const chapterId = document.getElementById('materialChapterId').value;
    const title     = document.getElementById('matTitle').value.trim();
    if (!title) { alert('Judul materi wajib diisi.'); return; }

    const fd = new FormData();
    fd.append('title',            title);
    fd.append('type',             document.getElementById('matType').value);
    fd.append('video_source',     document.getElementById('matVideoSource')?.value ?? '');
    fd.append('external_url',     document.getElementById('matExternalUrl').value);
    fd.append('html_content',     document.getElementById('matHtml').value);
    fd.append('duration_seconds', document.getElementById('matDuration').value);
    fd.append('is_preview',       document.getElementById('matPreview').checked ? '1' : '0');
    const file = document.getElementById('matFile').files[0];
    if (file) fd.append('file', file);
    if (id)   fd.append('_method', 'PATCH');

    const url = id ? `/admin/materials/${id}` : `/admin/chapters/${chapterId}/materials`;
    try {
        const res = await api(url, 'POST', fd);
        const mat = res.material;
        if (id) {
            const row = document.getElementById(`material-${mat.id}`);
            if (row) {
                row.querySelector('.material-title').textContent = mat.title;
                const icon  = TYPE_ICONS[mat.type]  ?? 'file';
                const color = TYPE_COLORS[mat.type] ?? '#666';
                row.querySelector('i.bi:nth-child(2)').className = `bi bi-${icon}`;
                row.querySelector('i.bi:nth-child(2)').style.color = color;
            }
            showToast('Materi diperbarui.');
        } else {
            const list = document.getElementById(`materials-${chapterId}`);
            list.insertAdjacentHTML('beforeend', materialHtml(mat));
            initMaterialSortable(list);
            showToast('Materi ditambahkan.');
        }
        bootstrap.Modal.getInstance(document.getElementById('modalMaterial')).hide();
    } catch { showToast('Gagal menyimpan materi.', false); }
};

function materialHtml(mat) {
    const icon  = TYPE_ICONS[mat.type]  ?? 'file';
    const color = TYPE_COLORS[mat.type] ?? '#666';
    const prevBadge = mat.is_preview ? `<span class="badge text-bg-success rounded-pill" style="font-size:.65rem;">Preview</span>` : '';
    return `
<div class="material-item d-flex align-items-center gap-2 px-2 py-1 my-1 rounded"
     id="material-${mat.id}" data-id="${mat.id}" style="background:#fff;border:1px solid #e9ecef;">
  <i class="bi bi-grip-vertical drag-handle text-muted" style="cursor:grab;font-size:.9rem;"></i>
  <i class="bi bi-${icon}" style="color:${color};font-size:.95rem;"></i>
  <span class="small flex-grow-1 material-title">${esc(mat.title)}</span>
  <span class="badge rounded-pill" style="font-size:.65rem;background:${color}22;color:${color};">${mat.type.toUpperCase()}</span>
  ${prevBadge}
  <button class="btn btn-link btn-sm p-0 text-muted" onclick="openEditMaterial(${mat.id})"><i class="bi bi-pencil" style="font-size:.8rem;"></i></button>
  <button class="btn btn-link btn-sm p-0 text-danger" onclick="confirmDelete('material', ${mat.id}, this.closest('.material-item'))"><i class="bi bi-trash" style="font-size:.8rem;"></i></button>
</div>`;
}

// ─── Boot ────────────────────────────────────────────────────────────────────
// Load SortableJS then init
const script = document.createElement('script');
script.src = 'https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js';
script.onload = function () { initAllSortables(); };
document.head.appendChild(script);

})();
</script>

<style>
.sortable-ghost { opacity: .4; background: rgba(27,61,140,.08)!important; }
.drag-handle:hover { color: #1B3D8C!important; }
</style>

@endsection
