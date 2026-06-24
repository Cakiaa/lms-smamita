<div class="mb-2">
    <label class="form-label small fw-semibold mb-1">Nama Badge</label>
    <input type="text" name="name" class="form-control form-control-sm"
           value="{{ old('name', $badge->name ?? '') }}" required maxlength="100"
           placeholder="mis. Bintang Emas, Juara Ujian...">
</div>
<div class="mb-2">
    <label class="form-label small fw-semibold mb-1">Deskripsi</label>
    <input type="text" name="description" class="form-control form-control-sm"
           value="{{ old('description', $badge->description ?? '') }}" maxlength="200"
           placeholder="Opsional">
</div>
<div class="mb-2">
    <label class="form-label small fw-semibold mb-1">Poin Syarat</label>
    <input type="number" name="points_required" class="form-control form-control-sm"
           value="{{ old('points_required', $badge->points_required ?? 100) }}" min="0" required>
</div>
<div class="mb-2">
    <label class="form-label small fw-semibold mb-1">Ikon (Bootstrap Icons)</label>
    <input type="text" name="icon" class="form-control form-control-sm"
           value="{{ old('icon', $badge->icon ?? 'bi-shield-fill') }}"
           placeholder="bi-shield-fill, bi-star-fill, bi-trophy-fill ...">
    <div class="form-text" style="font-size:.68rem;">Lihat daftar: <a href="https://icons.getbootstrap.com" target="_blank">icons.getbootstrap.com</a></div>
</div>
