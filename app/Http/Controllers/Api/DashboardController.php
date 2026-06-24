<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function stats(Request $request)
    {
        return response()->json([
            'users' => User::count(),
            'courses' => Course::count(),
            'certificates' => Certificate::count(),
            'online' => User::where('is_online', true)->count(),
        ]);
    }
}
