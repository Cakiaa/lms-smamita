<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Material;
use App\Models\MaterialProgress;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /** Katalog kursus */
    public function index(Request $request)
    {
        $courses = Course::where('status', 'published')
            ->with('category', 'instructor')->withCount('enrollments')
            ->when($request->search, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->paginate(12);
        return view('courses.index', compact('courses'));
    }

    public function show(Course $course)
    {
        $course->load('modules.chapters.materials', 'instructor', 'category', 'tags');
        $enrolled = Enrollment::where('user_id', auth()->id())->where('course_id', $course->id)->exists();
        return view('courses.show', compact('course', 'enrolled'));
    }

    public function enroll(Course $course)
    {
        Enrollment::firstOrCreate(
            ['user_id' => auth()->id(), 'course_id' => $course->id],
            ['status' => 'active', 'enrolled_at' => now()]
        );
        return back()->with('status', 'Berhasil mendaftar kursus.');
    }

    /** Halaman belajar (player materi) */
    public function learn(Course $course, Material $material)
    {
        $course->load('modules.chapters.materials');
        $progress = MaterialProgress::firstOrNew([
            'user_id' => auth()->id(),
            'material_id' => $material->id,
        ]);
        return view('courses.learn', compact('course', 'material', 'progress'));
    }

    /** Simpan posisi video (resume last watch) — AJAX */
    public function trackProgress(Request $request, Material $material)
    {
        $data = $request->validate([
            'position' => ['nullable', 'integer'],
            'watched' => ['nullable', 'integer'],
            'completed' => ['nullable', 'boolean'],
        ]);

        $progress = MaterialProgress::updateOrCreate(
            ['user_id' => auth()->id(), 'material_id' => $material->id],
            [
                'last_position_seconds' => $data['position'] ?? 0,
                'watched_seconds' => $data['watched'] ?? 0,
                'completed' => $data['completed'] ?? false,
                'completed_at' => ($data['completed'] ?? false) ? now() : null,
            ]
        );

        $this->recalcCourseProgress($material, auth()->id());
        return response()->json(['ok' => true]);
    }

    private function recalcCourseProgress(Material $material, int $userId): void
    {
        $courseId = $material->chapter->module->course_id;
        $materialIds = Material::whereHas('chapter.module', fn ($q) => $q->where('course_id', $courseId))->pluck('id');
        $done = MaterialProgress::where('user_id', $userId)->whereIn('material_id', $materialIds)->where('completed', true)->count();
        $pct = $materialIds->count() ? (int) round($done / $materialIds->count() * 100) : 0;

        Enrollment::where('user_id', $userId)->where('course_id', $courseId)
            ->update(['progress' => $pct, 'status' => $pct >= 100 ? 'completed' : 'active', 'completed_at' => $pct >= 100 ? now() : null]);
    }
}
