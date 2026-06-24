@php $editing = (bool) $role; @endphp
<div class="card"><div class="card-body">
    @if ($errors->any())<div class="alert alert-danger small"><ul class="mb-0 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ $editing ? route('admin.roles.update', $role) : route('admin.roles.store') }}">
        @csrf @if ($editing) @method('PUT') @endif
        <div class="row g-3 mb-3">
            <div class="col-md-4"><label class="form-label small fw-semibold">Nama sistem (slug)</label>
                <input type="text" name="name" value="{{ old('name', $role?->name) }}" class="form-control" {{ ($role?->is_system) ? 'readonly' : '' }} required></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Nama tampilan</label>
                <input type="text" name="display_name" value="{{ old('display_name', $role?->display_name) }}" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Deskripsi</label>
                <input type="text" name="description" value="{{ old('description', $role?->description) }}" class="form-control"></div>
        </div>

        <label class="form-label fw-semibold">Hak Akses (Permission)</label>
        <div class="row g-3">
            @foreach ($permissions as $group => $perms)
                <div class="col-md-6 col-xl-4">
                    <div class="border rounded-3 p-3 h-100">
                        <div class="fw-semibold small mb-2 text-primary">{{ $group }}</div>
                        @foreach ($perms as $p)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $p->id }}" id="p{{ $p->id }}"
                                    @checked(collect(old('permissions', $assigned))->contains($p->id))>
                                <label class="form-check-label small" for="p{{ $p->id }}">{{ $p->display_name }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4 d-flex gap-2 justify-content-end">
            <a href="{{ route('admin.roles.index') }}" class="btn btn-light">Batal</a>
            <button class="btn btn-primary">{{ $editing ? 'Simpan' : 'Buat Role' }}</button>
        </div>
    </form>
</div></div>
