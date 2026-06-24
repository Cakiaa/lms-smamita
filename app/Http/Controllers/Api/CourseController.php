<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        return Course::where('status', 'published')
            ->with('category:id,name', 'instructor:id,name')
            ->withCount('enrollments')
            ->when($request->search, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->paginate($request->integer('per_page', 15));
    }

    public function show(Course $course)
    {
        return $course->load('modules.chapters.materials', 'instructor:id,name', 'tags:id,name');
    }

    public function enroll(Request $request, Course $course)
    {
        $enrollment = Enrollment::firstOrCreate(
            ['user_id' => $request->user()->id, 'course_id' => $course->id],
            ['status' => 'active', 'enrolled_at' => now()]
        );
        return response()->json($enrollment, 201);
    }
}
