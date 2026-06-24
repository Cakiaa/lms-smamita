@extends('layouts.app')
@section('title', $assignment->title)
@section('content')

@php
    $user        = auth()->user();
    $isGuru      = !$user->isStudent();
    $notYetOpen  = $assignment->open_at && now()->lt($assignment->open_at);
    $late        = $assignment->deadline && now()->gt($assignment->deadline);
    $typeLabels  = ['tugas'=>'Tugas','lkpd'=>'LKPD','ujian_harian'=>'Ujian Harian'];
@endphp

@if(session('status'))
    <div class="alert alert-success alert-dismissible fade show py-2 small">
        {{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show py-2 small">
        {{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="d-flex align-items-center justify-content-between mb-3 gap-2 flex-wrap">
    <a href="{{ route('assignments.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
    @if($isGuru)
    <div class="d-flex gap-2">
        <a href="{{ route('assignments.edit', $assignment) }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <form method="POST" action="{{ route('assignments.destroy', $assignment) }}"
              onsubmit="return confirm('Hapus tugas ini?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i>Hapus</button>
        </form>
    </div>
    @endif
</div>

<div class="row g-4">

    {{-- ===== KOLOM KIRI: detail tugas ===== --}}
    <div class="{{ $isGuru ? 'col-lg-4' : 'col-lg-5' }}">
        <div class="card border-0 shadow-sm">
            <div class="card-body">

                {{-- Badges --}}
                <div class="d-flex flex-wrap gap-1 mb-2">
                    @if(isset($assignment->type))
                    <span class="badge rounded-pill" style="background:rgba(27,61,140,.12);color:#1B3D8C;font-size:.7rem;">
                        {{ $typeLabels[$assignment->type] ?? $assignment->type }}
                    </span>
                    @endif
                    @if($assignment->course)
                    <span class="badge rounded-pill text-bg-light border" style="font-size:.7rem;">
                        <i class="bi bi-journal-bookmark me-1"></i>{{ $assignment->course->title }}
                    </span>
                    @endif
                    @if($assignment->classroom)
                    <span class="badge rounded-pill text-bg-light border" style="font-size:.7rem;">
                        <i class="bi bi-people me-1"></i>{{ $assignment->classroom->name }}
                    </span>
                    @endif
                </div>

                <h5 class="fw-bold mb-3">{{ $assignment->title }}</h5>

                <ul class="list-unstyled small text-muted mb-3">
                    <li class="mb-1">
                        <i class="bi bi-star me-2" style="color:#F5A623;"></i>
                        Nilai maks: <strong>{{ number_format($assignment->max_score, 0) }}</strong>
                    </li>
                    @if($assignment->open_at)
                    <li class="mb-1">
                        <i class="bi bi-unlock me-2" style="color:#1B3D8C;"></i>
                        Waktu buka:
                        <strong class="{{ $notYetOpen ? 'text-secondary' : 'text-success' }}">
                            {{ $assignment->open_at->translatedFormat('d M Y, H:i') }}
                        </strong>
                        @if($notYetOpen) <span class="badge bg-secondary-lt text-secondary ms-1">Belum Dibuka</span> @endif
                    </li>
                    @endif
                    @if($assignment->deadline)
                    <li class="mb-1">
                        <i class="bi bi-calendar3 me-2" style="color:#1B3D8C;"></i>
                        Deadline:
                        <strong class="{{ $late ? 'text-danger' : '' }}">
                            {{ $assignment->deadline->translatedFormat('d M Y, H:i') }}
                        </strong>
                        @if($late) <span class="badge text-bg-danger ms-1">Lewat</span> @endif
                    </li>
                    @endif
                    @if(isset($assignment->durasi_menit) && $assignment->durasi_menit)
                    <li class="mb-1">
                        <i class="bi bi-stopwatch me-2" style="color:#1B3D8C;"></i>
                        Durasi: <strong>{{ $assignment->durasi_menit }} menit</strong>
                    </li>
                    @endif
                    <li>
                        <i class="bi bi-arrow-repeat me-2" style="color:#1B3D8C;"></i>
                        Revisi: <strong>{{ $assignment->allow_revision ? 'Diizinkan' : 'Tidak' }}</strong>
                    </li>
                </ul>

                {{-- Countdown timer (hanya siswa) --}}
                @if(!$isGuru)
                    @if($notYetOpen)
                    <div class="alert alert-secondary py-2 small mb-0" id="countdown-box">
                        <i class="bi bi-lock me-1"></i>
                        Dibuka dalam: <strong id="countdown-timer">—</strong>
                    </div>
                    @elseif(!$late && $assignment->deadline)
                    <div class="alert py-2 small mb-0 {{ $assignment->deadline->diffInHours(now()) < 1 ? 'alert-danger' : ($assignment->deadline->diffInHours(now()) < 24 ? 'alert-warning' : 'alert-info') }}" id="countdown-box">
                        <i class="bi bi-hourglass-split me-1"></i>
                        Sisa waktu: <strong id="countdown-timer">—</strong>
                    </div>
                    @endif
                @endif

                @if($assignment->description)
                    <hr>
                    <div class="small" style="white-space:pre-line;">{!! e($assignment->description) !!}</div>
                @endif

                @if($assignment->attachment)
                    <hr>
                    <a href="{{ Storage::url($assignment->attachment) }}" target="_blank"
                       class="btn btn-sm btn-outline-primary w-100">
                        <i class="bi bi-paperclip me-1"></i>Unduh Lampiran
                    </a>
                @endif

                @if($assignment->rubric && count($assignment->rubric))
                    <hr>
                    <p class="small fw-semibold mb-2" style="color:#1B3D8C;">
                        <i class="bi bi-list-check me-1"></i>Rubrik Penilaian
                    </p>
                    @foreach($assignment->rubric as $item)
                    <div class="d-flex justify-content-between align-items-start small mb-2 p-2 rounded"
                         style="background:rgba(27,61,140,.05);">
                        <span>{{ $item['criteria'] ?? $item }}</span>
                        @if(isset($item['weight']))
                            <span class="badge ms-2 flex-shrink-0" style="background:#F5A623;color:#fff;">
                                {{ $item['weight'] }}%
                            </span>
                        @endif
                    </div>
                    @endforeach
                @endif

            </div>
        </div>
    </div>

    {{-- ===== KOLOM KANAN ===== --}}
    <div class="{{ $isGuru ? 'col-lg-8' : 'col-lg-7' }}">

        @if($isGuru)
        {{-- ============ GURU: roster siswa + status pengumpulan ============ --}}

        @php
            $totalSiswa   = $targetStudents->count();
            $submitted    = collect($submissionsMap->values())->where('status', 'submitted')->count();
            $graded       = collect($submissionsMap->values())->where('status', 'graded')->count();
            $revision     = collect($submissionsMap->values())->where('status', 'revision')->count();
            $belum        = $totalSiswa - $submissionsMap->count();
        @endphp

        {{-- Ringkasan statistik --}}
        <div class="row g-2 mb-3">
            <div class="col-6 col-sm-3">
                <div class="card border-0 text-center py-2" style="background:#f0f4ff;">
                    <div class="fw-bold" style="color:#1B3D8C;font-size:1.4rem;">{{ $totalSiswa }}</div>
                    <div style="font-size:.7rem;color:#555;">Total Siswa</div>
                </div>
            </div>
            <div class="col-6 col-sm-3">
                <div class="card border-0 text-center py-2" style="background:#fff8e1;">
                    <div class="fw-bold text-warning" style="font-size:1.4rem;">{{ $submitted }}</div>
                    <div style="font-size:.7rem;color:#555;">Menunggu Nilai</div>
                </div>
            </div>
            <div class="col-6 col-sm-3">
                <div class="card border-0 text-center py-2" style="background:#e8f5e9;">
                    <div class="fw-bold text-success" style="font-size:1.4rem;">{{ $graded }}</div>
                    <div style="font-size:.7rem;color:#555;">Sudah Dinilai</div>
                </div>
            </div>
            <div class="col-6 col-sm-3">
                <div class="card border-0 text-center py-2" style="background:#fafafa;border:1px solid #e0e0e0!important;">
                    <div class="fw-bold text-secondary" style="font-size:1.4rem;">{{ $belum }}</div>
                    <div style="font-size:.7rem;color:#555;">Belum Kumpul</div>
                </div>
            </div>
        </div>

        {{-- Filter tab --}}
        <ul class="nav nav-pills nav-fill mb-3" id="rosterTab" style="background:#f8f9fa;border-radius:.5rem;padding:.25rem;">
            <li class="nav-item">
                <button class="nav-link active btn-sm py-1" data-filter="all">Semua ({{ $totalSiswa }})</button>
            </li>
            <li class="nav-item">
                <button class="nav-link btn-sm py-1" data-filter="belum">Belum ({{ $belum }})</button>
            </li>
            <li class="nav-item">
                <button class="nav-link btn-sm py-1" data-filter="submitted">Menunggu ({{ $submitted }})</button>
            </li>
            <li class="nav-item">
                <button class="nav-link btn-sm py-1" data-filter="graded">Dinilai ({{ $graded }})</button>
            </li>
        </ul>

        {{-- Roster tabel --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 small" id="rosterTable">
                        <thead style="background:#f0f4ff;">
                            <tr>
                                <th class="ps-3 py-2" style="width:2rem;">#</th>
                                <th class="py-2">Nama Siswa</th>
                                <th class="py-2 text-center">Status</th>
                                <th class="py-2 text-center">Nilai</th>
                                <th class="py-2 text-center">Dikumpulkan</th>
                                <th class="py-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($targetStudents as $i => $siswa)
                            @php
                                $sub    = $submissionsMap->get($siswa->id);
                                $status = $sub?->status ?? 'belum';
                            @endphp
                            <tr data-status="{{ $status }}">
                                <td class="ps-3 text-muted">{{ $i + 1 }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $siswa->name }}</div>
                                    <div class="text-muted" style="font-size:.7rem;">{{ $siswa->email }}</div>
                                </td>
                                <td class="text-center">
                                    @if($status === 'belum')
                                        <span class="badge text-bg-secondary">Belum Kumpul</span>
                                    @elseif($status === 'submitted')
                                        <span class="badge text-bg-warning">Menunggu Nilai</span>
                                    @elseif($status === 'graded')
                                        <span class="badge text-bg-success">Dinilai</span>
                                    @elseif($status === 'revision')
                                        <span class="badge" style="background:#E05500;color:#fff;">Revisi</span>
                                    @endif
                                </td>
                                <td class="text-center fw-semibold" style="color:#1B3D8C;">
                                    {{ $sub?->score !== null ? number_format($sub->score, 0) . ' / ' . number_format($assignment->max_score, 0) : '—' }}
                                </td>
                                <td class="text-center text-muted" style="font-size:.75rem;">
                                    {{ $sub?->submitted_at?->diffForHumans() ?? '—' }}
                                </td>
                                <td class="text-center">
                                    @if($sub)
                                        <div class="d-flex gap-1 justify-content-center">
                                            @if($sub->file_path)
                                            <a href="{{ Storage::url($sub->file_path) }}" target="_blank"
                                               class="btn btn-xs btn-outline-secondary" style="font-size:.7rem;padding:.15rem .4rem;"
                                               title="Unduh file">
                                                <i class="bi bi-download"></i>
                                            </a>
                                            @endif
                                            <button class="btn btn-xs" style="background:#1B3D8C;color:#fff;font-size:.7rem;padding:.15rem .5rem;"
                                                    data-bs-toggle="modal" data-bs-target="#gradeModal{{ $sub->id }}"
                                                    title="{{ $sub->status === 'submitted' ? 'Beri Nilai' : 'Edit Nilai' }}">
                                                <i class="bi bi-pencil-square me-1"></i>{{ $sub->status === 'submitted' ? 'Nilai' : 'Edit' }}
                                            </button>
                                        </div>
                                    @else
                                        <span class="text-muted" style="font-size:.75rem;">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-people fs-2 d-block mb-2" style="opacity:.3;"></i>
                                    Belum ada siswa terdaftar di kelas/kursus ini.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Panel detail pengumpulan siswa (catatan + feedback lama) --}}
        @foreach($targetStudents as $siswa)
            @php $sub = $submissionsMap->get($siswa->id); @endphp
            @if($sub && ($sub->notes || $sub->feedback))
            <div class="card border-0 shadow-sm mt-2 small">
                <div class="card-body py-2">
                    <span class="fw-semibold">{{ $siswa->name }}</span>
                    @if($sub->notes)
                        <div class="text-muted fst-italic mt-1">"{{ $sub->notes }}"</div>
                    @endif
                    @if($sub->feedback)
                        <div class="mt-1 p-2 rounded" style="background:rgba(245,166,35,.1);border-left:3px solid #F5A623;">
                            <strong>Feedback:</strong> {{ $sub->feedback }}
                        </div>
                    @endif
                </div>
            </div>
            @endif
        @endforeach

        {{-- Modal penilaian per submission --}}
        @foreach($submissionsMap as $sub)
        <div class="modal fade" id="gradeModal{{ $sub->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <form method="POST" action="{{ route('submissions.grade', $sub) }}">
                        @csrf
                        <div class="modal-header" style="background:#1B3D8C;">
                            <h6 class="modal-title text-white fw-bold">
                                Nilai — {{ $sub->user->name }}
                            </h6>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            @if($sub->file_path)
                            <div class="alert alert-light border py-2 mb-3 d-flex align-items-center gap-2">
                                <i class="bi bi-file-earmark-text text-primary"></i>
                                <a href="{{ Storage::url($sub->file_path) }}" target="_blank" class="small text-decoration-none">
                                    Lihat / Unduh file yang dikumpulkan
                                </a>
                            </div>
                            @endif
                            @if($sub->notes)
                            <div class="mb-3 small fst-italic text-muted p-2 rounded" style="background:#f8f9fa;">
                                "{{ $sub->notes }}"
                            </div>
                            @endif
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">
                                    Nilai <span class="text-muted">(maks {{ number_format($assignment->max_score, 0) }})</span>
                                </label>
                                <input type="number" name="score" class="form-control" step="0.01"
                                       min="0" max="{{ $assignment->max_score }}"
                                       value="{{ old('score', $sub->score) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Feedback untuk Siswa</label>
                                <textarea name="feedback" class="form-control" rows="3"
                                          placeholder="Catatan / komentar untuk siswa…">{{ old('feedback', $sub->feedback) }}</textarea>
                            </div>
                            <div class="mb-1">
                                <label class="form-label small fw-semibold">Status</label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status"
                                               id="graded{{ $sub->id }}" value="graded"
                                               {{ ($sub->status !== 'revision') ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="graded{{ $sub->id }}">Selesai dinilai</label>
                                    </div>
                                    @if($assignment->allow_revision)
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status"
                                               id="revision{{ $sub->id }}" value="revision"
                                               {{ $sub->status === 'revision' ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="revision{{ $sub->id }}">Minta revisi</label>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
                                <i class="bi bi-check-lg me-1"></i>Simpan Nilai
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endforeach

        @else
        {{-- ============ SISWA: submit + status pengumpulan ============ --}}

        @php
            $canResubmit = $submission && $assignment->allow_revision &&
                           in_array($submission->status, ['graded', 'revision']);
        @endphp

        {{-- Status pengumpulan sebelumnya --}}
        @if($submission)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="fw-semibold small">Status Pengumpulan</span>
                    @if($submission->status === 'submitted')
                        <span class="badge text-bg-warning">Menunggu Penilaian</span>
                    @elseif($submission->status === 'graded')
                        <span class="badge text-bg-success">Sudah Dinilai</span>
                    @elseif($submission->status === 'revision')
                        <span class="badge" style="background:#E05500;color:#fff;">Perlu Revisi</span>
                    @endif
                </div>

                @if($submission->status === 'graded')
                    <div class="text-center py-3">
                        <div class="fw-bold mb-1" style="font-size:2.5rem;color:#1B3D8C;line-height:1;">
                            {{ number_format($submission->score, 0) }}
                        </div>
                        <div class="text-muted small">dari {{ number_format($assignment->max_score, 0) }} poin</div>
                        <div class="progress mt-2" style="height:6px;">
                            <div class="progress-bar" role="progressbar"
                                 style="width:{{ ($submission->score / $assignment->max_score) * 100 }}%;background:#1B3D8C;"></div>
                        </div>
                    </div>
                @endif

                @if($submission->feedback)
                    <div class="mt-3 p-3 rounded" style="background:rgba(245,166,35,.1);border-left:3px solid #F5A623;">
                        <div class="small fw-semibold mb-1" style="color:#D4891A;">
                            <i class="bi bi-chat-quote me-1"></i>Feedback Guru
                        </div>
                        <div class="small">{{ $submission->feedback }}</div>
                    </div>
                @endif

                @if($submission->file_path)
                    <div class="mt-3 d-flex align-items-center justify-content-between p-2 rounded border">
                        <div class="small text-muted"><i class="bi bi-file-earmark me-2"></i>File terkumpul</div>
                        <a href="{{ Storage::url($submission->file_path) }}" target="_blank"
                           class="btn btn-xs btn-outline-primary" style="font-size:.75rem;padding:.15rem .5rem;">
                            <i class="bi bi-download me-1"></i>Unduh
                        </a>
                    </div>
                @endif

                @if($submission->notes)
                    <div class="mt-2 small text-muted fst-italic px-1">"{{ $submission->notes }}"</div>
                @endif

                @if($submission->revision_count > 0)
                    <div class="mt-2 small text-muted">
                        <i class="bi bi-arrow-repeat me-1"></i>Revisi ke-{{ $submission->revision_count }}
                    </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Belum dibuka --}}
        @if($notYetOpen)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body text-center py-4">
                <i class="bi bi-lock-fill fs-2 d-block mb-2" style="color:#6c757d;opacity:.5;"></i>
                <div class="fw-semibold text-muted mb-1">Tugas Belum Dibuka</div>
                <div class="small text-muted mb-3">
                    Akan dibuka pada <strong>{{ $assignment->open_at->translatedFormat('d M Y, H:i') }}</strong>
                </div>
                <div class="badge bg-secondary-lt text-secondary fs-6 px-3 py-2" id="countdown-box-locked">
                    <i class="bi bi-hourglass me-1"></i><span id="countdown-locked">—</span>
                </div>
            </div>
        </div>
        @endif

        {{-- Form submit / resubmit --}}
        @if(!$notYetOpen && (!$submission || $canResubmit || $submission->status === 'revision'))
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3">
                <span class="fw-semibold">
                    @if(!$submission)
                        <i class="bi bi-upload me-2" style="color:#1B3D8C;"></i>Kumpulkan Tugas
                    @elseif($submission->status === 'revision')
                        <i class="bi bi-arrow-repeat me-2" style="color:#E05500;"></i>Kumpulkan Ulang (Revisi)
                    @else
                        <i class="bi bi-arrow-repeat me-2" style="color:#F5A623;"></i>Kumpulkan Ulang
                    @endif
                </span>
            </div>
            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
                @endif

                @if($late && $submission?->status !== 'revision')
                    <div class="alert alert-warning py-2 small mb-3">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Deadline sudah lewat. Pengumpulan ini akan ditandai terlambat.
                    </div>
                @endif

                <form method="POST" action="{{ route('assignments.submit', $assignment) }}"
                      enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Upload File</label>
                        <input type="file" name="file" class="form-control"
                               accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar,.jpg,.jpeg,.png">
                        <div class="form-text">PDF, Word, Excel, PPT, ZIP, gambar — maks 20 MB</div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Catatan (opsional)</label>
                        <textarea name="notes" class="form-control" rows="3"
                                  placeholder="Tambahkan catatan atau deskripsi singkat…">{{ old('notes', $submission?->notes) }}</textarea>
                    </div>
                    <button type="submit" class="btn w-100" style="background:#1B3D8C;color:#fff;">
                        <i class="bi bi-send me-2"></i>Kumpulkan
                    </button>
                </form>
            </div>
        </div>
        @elseif(!$notYetOpen && $submission && $submission->status !== 'revision' && !$assignment->allow_revision)
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-4 text-muted small">
                    <i class="bi bi-lock-fill fs-2 d-block mb-2" style="opacity:.3;"></i>
                    Pengumpulan ulang tidak diizinkan untuk tugas ini.
                </div>
            </div>
        @elseif(!$notYetOpen && $late && !$submission)
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-4 text-muted small">
                    <i class="bi bi-clock-history fs-2 d-block mb-2" style="color:#E05500;opacity:.5;"></i>
                    Deadline sudah lewat dan belum ada pengumpulan.
                </div>
            </div>
        @endif

        @endif {{-- end !isGuru --}}
    </div>
</div>

<script>
document.querySelectorAll('#rosterTab .nav-link').forEach(btn => {
    btn.addEventListener('click', function () {
        document.querySelectorAll('#rosterTab .nav-link').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const filter = this.dataset.filter;
        document.querySelectorAll('#rosterTable tbody tr[data-status]').forEach(row => {
            row.style.display = (filter === 'all' || row.dataset.status === filter) ? '' : 'none';
        });
    });
});

// Countdown timer
(function () {
    function fmt(sec) {
        if (sec <= 0) return '0d 00:00:00';
        const d = Math.floor(sec / 86400);
        const h = Math.floor((sec % 86400) / 3600);
        const m = Math.floor((sec % 3600) / 60);
        const s = sec % 60;
        const hms = [h, m, s].map(n => String(n).padStart(2,'0')).join(':');
        return d > 0 ? `${d}h ${hms}` : hms;
    }

    @if(!$isGuru && !$notYetOpen && !$late && $assignment->deadline)
    const deadlineTs = {{ $assignment->deadline->timestamp }};
    const timerEl = document.getElementById('countdown-timer');
    if (timerEl) {
        const tick = () => {
            const diff = deadlineTs - Math.floor(Date.now() / 1000);
            if (diff <= 0) {
                timerEl.textContent = 'Waktu habis';
                timerEl.closest('#countdown-box')?.classList.replace('alert-warning','alert-danger');
                timerEl.closest('#countdown-box')?.classList.replace('alert-info','alert-danger');
                return;
            }
            timerEl.textContent = fmt(diff);
        };
        tick();
        setInterval(tick, 1000);
    }
    @endif

    @if(!$isGuru && $notYetOpen && $assignment->open_at)
    const openTs = {{ $assignment->open_at->timestamp }};
    const lockedEl = document.getElementById('countdown-locked');
    const timerEl2 = document.getElementById('countdown-timer');
    const tickOpen = () => {
        const diff = openTs - Math.floor(Date.now() / 1000);
        const label = diff > 0 ? fmt(diff) : 'Sebentar lagi...';
        if (lockedEl) lockedEl.textContent = label;
        if (timerEl2) timerEl2.textContent = label;
        if (diff <= 0) location.reload();
    };
    tickOpen();
    setInterval(tickOpen, 1000);
    @endif
})();
</script>

@endsection
