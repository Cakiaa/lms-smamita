<?php

namespace App\Http\Controllers\Admin;

use App\Exports\UsersExport;
use App\Http\Controllers\Controller;
use App\Imports\UsersImport;
use App\Models\Role;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('roles')->withTrashed();

        if ($s = $request->string('search')->trim()->value()) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"));
        }
        if ($role = $request->string('role')->value()) {
            $query->whereHas('roles', fn ($q) => $q->where('name', $role));
        }

        $users = $query->latest()->paginate(12)->withQueryString();
        $roles = Role::orderBy('display_name')->get();

        return view('admin.users.index', compact('users', 'roles') + ['filters' => $request->only('search', 'role')]);
    }

    public function create()
    {
        return view('admin.users.create', ['roles' => Role::all(), 'user' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['password'] = Hash::make($data['password']);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user = User::create($data);
        $user->roles()->sync($request->input('roles', []));

        return redirect()->route('admin.users.index')->with('status', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', ['roles' => Role::all(), 'user' => $user->load('roles')]);
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validateData($request, $user);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        if ($request->hasFile('avatar')) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);
        $user->roles()->sync($request->input('roles', []));

        return redirect()->route('admin.users.index')->with('status', 'Data pengguna diperbarui.');
    }

    public function destroy(User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'Tidak dapat menghapus akun sendiri.');
        $user->delete(); // soft delete
        return back()->with('status', 'Pengguna diarsipkan (soft delete).');
    }

    public function restore(int $id)
    {
        User::withTrashed()->findOrFail($id)->restore();
        return back()->with('status', 'Pengguna dipulihkan.');
    }

    public function resetPassword(User $user)
    {
        $new = Str::password(10);
        $user->update(['password' => Hash::make($new)]);
        // TODO: kirim email ke user. Untuk demo password ditampilkan.
        return back()->with('status', "Password direset menjadi: {$new}");
    }

    public function toggleActive(User $user)
    {
        abort_if($user->id === auth()->id(), 403);
        $user->update(['is_active' => ! $user->is_active]);
        return back()->with('status', 'Status pengguna diubah.');
    }

    /* ===== Import / Export ===== */

    public function exportExcel()
    {
        return Excel::download(new UsersExport, 'users-'.date('Ymd').'.xlsx');
    }

    public function exportPdf()
    {
        $users = User::with('roles')->latest()->limit(1000)->get();
        $pdf = Pdf::loadView('admin.users.pdf', compact('users'));
        return $pdf->download('users-'.date('Ymd').'.pdf');
    }

    public function import(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,xls,csv']]);
        Excel::import(new UsersImport, $request->file('file'));
        return back()->with('status', 'Data pengguna berhasil diimpor.');
    }

    public function activity(User $user)
    {
        $logs = $user->activityLogs()->latest()->paginate(20);
        $logins = $user->loginHistories()->latest()->take(20)->get();
        return view('admin.users.activity', compact('user', 'logs', 'logins'));
    }

    private function validateData(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'gender' => ['nullable', 'in:L,P'],
            'nis_nip' => ['nullable', 'string', 'max:50'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
            'roles' => ['array'],
            'roles.*' => ['integer', 'exists:roles,id'],
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::defaults()],
        ]);
    }
}
