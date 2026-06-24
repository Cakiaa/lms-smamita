@php $editing = (bool) $course; @endphp
<div class="card"><div class="card-body">
    @if ($errors->any())<div class="alert alert-danger small"><ul class="mb-0 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ $editing ? route('admin.courses.update', $course) : route('admin.courses.store') }}" enctype="multipart/form-data">
        @csrf @if ($editing) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label small fw-semibold">Judul</label>
                <input type="text" name="title" value="{{ old('title', $course?->title) }}" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Level</label>
                <select name="level" class="form-select">
                    @foreach (['beginner'=>'Pemula','intermediate'=>'Menengah','advanced'=>'Lanjutan'] as $k=>$v)
                        <option value="{{ $k }}" @selected(old('level',$course?->level)===$k)>{{ $v }}</option>@endforeach
                </select></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Kategori</label>
                <select name="category_id" class="form-select"><option value="">-</option>
                    @foreach ($categories as $cat)<option value="{{ $cat->id }}" @selected(old('category_id',$course?->category_id)==$cat->id)>{{ $cat->name }}</option>@endforeach
                </select></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Instruktur</label>
                <select name="instructor_id" class="form-select"><option value="">-</option>
                    @foreach ($instructors as $t)<option value="{{ $t->id }}" @selected(old('instructor_id',$course?->instructor_id)==$t->id)>{{ $t->name }}</option>@endforeach
                </select></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Status</label>
                <select name="status" class="form-select">
                    @foreach (['draft'=>'Draft','published'=>'Publish','archived'=>'Arsip'] as $k=>$v)
                        <option value="{{ $k }}" @selected(old('status',$course?->status)===$k)>{{ $v }}</option>@endforeach
                </select></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Harga (0 = gratis)</label>
                <input type="number" name="price" value="{{ old('price', $course?->price ?? 0) }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Estimasi durasi (menit)</label>
                <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $course?->duration_minutes ?? 0) }}" class="form-control"></div>
            <div class="col-12"><label class="form-label small fw-semibold">Deskripsi singkat</label>
                <input type="text" name="short_description" value="{{ old('short_description', $course?->short_description) }}" class="form-control"></div>
            <div class="col-12"><label class="form-label small fw-semibold">Deskripsi lengkap</label>
                <textarea name="description" rows="4" class="form-control">{{ old('description', $course?->description) }}</textarea></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Thumbnail</label>
                <input type="file" name="thumbnail" class="form-control" accept="image/*"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Banner</label>
                <input type="file" name="banner" class="form-control" accept="image/*"></div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Tag</label>
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($tags as $t)
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="tags[]" value="{{ $t->id }}" id="t{{ $t->id }}"
                            @checked($editing && $course->tags->contains($t->id))><label class="form-check-label small" for="t{{ $t->id }}">{{ $t->name }}</label></div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2 justify-content-end">
            <a href="{{ route('admin.courses.index') }}" class="btn btn-light">Batal</a>
            <button class="btn btn-primary">{{ $editing ? 'Simpan' : 'Buat Kursus' }}</button>
        </div>
    </form>
</div></div>
