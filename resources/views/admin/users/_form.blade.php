@php $editing = (bool) $user; @endphp
<div class="card"><div class="card-body">
    @if ($errors->any())<div class="alert alert-danger small"><ul class="mb-0 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}" enctype="multipart/form-data">
        @csrf @if ($editing) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label small fw-semibold">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user?->name) }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email', $user?->email) }}" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">No. HP</label>
                <input type="text" name="phone" value="{{ old('phone', $user?->phone) }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Gender</label>
                <select name="gender" class="form-select"><option value="">-</option>
                    <option value="L" @selected(old('gender',$user?->gender)==='L')>Laki-laki</option>
                    <option value="P" @selected(old('gender',$user?->gender)==='P')>Perempuan</option></select></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">NIS / NIP</label>
                <input type="text" name="nis_nip" value="{{ old('nis_nip', $user?->nis_nip) }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Password {{ $editing ? '(kosongkan jika tetap)' : '' }}</label>
                <input type="password" name="password" class="form-control" {{ $editing ? '' : 'required' }}></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Konfirmasi password</label>
                <input type="password" name="password_confirmation" class="form-control" {{ $editing ? '' : 'required' }}></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Foto profil</label>
                <input type="file" name="avatar" class="form-control" accept="image/*"></div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Role</label>
                <div class="d-flex flex-wrap gap-3">
                    @foreach ($roles as $r)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $r->id }}" id="r{{ $r->id }}"
                                @checked(collect(old('roles', $editing ? $user->roles->pluck('id')->all() : []))->contains($r->id))>
                            <label class="form-check-label small" for="r{{ $r->id }}">{{ $r->display_name }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-12 form-check ms-2">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="active" @checked(old('is_active', $user?->is_active ?? true))>
                <label class="form-check-label small" for="active">Akun aktif</label>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2 justify-content-end">
            <a href="{{ route('admin.users.index') }}" class="btn btn-light">Batal</a>
            <button class="btn btn-primary">{{ $editing ? 'Simpan' : 'Tambah' }}</button>
        </div>
    </form>
</div></div>
