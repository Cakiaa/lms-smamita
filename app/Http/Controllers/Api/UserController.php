<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->hasPermission('users.view'), 403);
        return User::with('roles:id,display_name')
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->paginate($request->integer('per_page', 15));
    }

    public function show(Request $request, User $user)
    {
        abort_unless($request->user()->hasPermission('users.view'), 403);
        return $user->load('roles');
    }
}
