<?php

namespace App\Http\Controllers\Admin;

use App\Exports\SiswaTemplateExport;
use App\Http\Controllers\Controller;
use App\Imports\SiswaImport;
use App\Models\Classroom;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('roles', 'classrooms')
            ->whereHas('roles', fn ($q) => $q->where('name', User::STUDENT));

        if ($s = $request->string('search')->trim()->value()) {
            $query->where(fn ($q) =>
                $q->where('name',    'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('nis_nip','like', "%{$s}%")
            );
        }
        if ($request->filled('kelas')) {
            $query->whereHas('classrooms', fn ($q) => $q->where('classrooms.id', $request->kelas));
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'aktif');
        }

        $siswa    = $query->orderBy('name')->paginate(25)->withQueryString();
        $kelasList = Classroom::orderBy('name')->get(['id', 'name']);

        return view('admin.siswa.index', compact('siswa', 'kelasList'));
    }

    public function create()
    {
        $kelasList = Classroom::orderBy('name')->get(['id', 'name']);
        return view('admin.siswa.form', compact('kelasList'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = true;

        $user = User::create($data);

        $siswaRole = Role::where('name', User::STUDENT)->first();
        if ($siswaRole) $user->roles()->sync([$siswaRole->id]);

        if ($request->filled('classroom_id')) {
            Classroom::find($request->classroom_id)
                ?->students()->syncWithoutDetaching([$user->id]);
        }

        if ($request->input('_continue')) {
            return redirect()->route('admin.siswa.create')
                ->with('status', "Siswa {$user->name} berhasil ditambahkan. Tambah lagi.");
        }
        return redirect()->route('admin.siswa.index')
            ->with('status', "Siswa {$user->name} berhasil ditambahkan.");
    }

    public function edit(User $siswa)
    {
        $siswa->load('classrooms');
        $kelasList = Classroom::orderBy('name')->get(['id', 'name']);
        return view('admin.siswa.form', compact('siswa', 'kelasList'));
    }

    public function update(Request $request, User $siswa)
    {
        $data = $this->validated($request, $siswa);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $siswa->update($data);

        // Update kelas
        if ($request->filled('classroom_id')) {
            // Lepas dari semua kelas lama, masuk ke kelas baru
            $siswa->classrooms()->sync([$request->classroom_id]);
        } elseif ($request->has('classroom_id')) {
            $siswa->classrooms()->detach();
        }

        return redirect()->route('admin.siswa.index')
            ->with('status', "Data {$siswa->name} berhasil diperbarui.");
    }

    public function destroy(User $siswa)
    {
        $siswa->delete();
        return back()->with('status', 'Siswa diarsipkan.');
    }

    /** Download template Excel untuk import massal */
    public function template()
    {
        return Excel::download(
            new SiswaTemplateExport,
            'template-import-siswa-smamita.xlsx'
        );
    }

    /** Proses upload Excel */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:5120',
        ]);

        $import = new SiswaImport;
        Excel::import($import, $request->file('file'));

        return back()->with('status',
            "Import selesai: {$import->imported} siswa berhasil diimpor" .
            ($import->skipped ? ", {$import->skipped} baris dilewati." : '.')
        );
    }

    private function validated(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name'     => 'required|string|max:200',
            'email'    => ['required', 'email', 'max:200', Rule::unique('users', 'email')->ignore($user?->id)],
            'nis_nip'  => ['nullable', 'string', 'max:50', Rule::unique('users', 'nis_nip')->ignore($user?->id)],
            'phone'    => 'nullable|string|max:30',
            'gender'   => 'nullable|in:L,P',
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::min(6)],
        ]);
    }
}
