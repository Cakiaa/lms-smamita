<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with('category', 'instructor')->withCount('enrollments');
        if ($s = $request->string('search')->value()) {
            $query->where('title', 'like', "%{$s}%");
        }
        $courses = $query->latest()->paginate(12)->withQueryString();
        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.courses.create', $this->formData() + ['course' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['slug'] = Str::slug($data['title']).'-'.Str::random(5);
        $data['is_free'] = ($data['price'] ?? 0) == 0;

        foreach (['thumbnail', 'banner'] as $img) {
            if ($request->hasFile($img)) {
                $data[$img] = $request->file($img)->store('courses', 'public');
            }
        }

        $course = Course::create($data);
        $course->tags()->sync($request->input('tags', []));

        return redirect()->route('admin.courses.index')->with('status', 'Kursus dibuat.');
    }

    public function show(Course $course)
    {
        $course->load('modules.chapters.materials', 'instructor', 'category', 'tags');
        return view('admin.courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('admin.courses.edit', $this->formData() + ['course' => $course->load('tags')]);
    }

    public function update(Request $request, Course $course)
    {
        $data = $this->validateData($request, $course);
        $data['is_free'] = ($data['price'] ?? 0) == 0;

        foreach (['thumbnail', 'banner'] as $img) {
            if ($request->hasFile($img)) {
                if ($course->$img) Storage::disk('public')->delete($course->$img);
                $data[$img] = $request->file($img)->store('courses', 'public');
            }
        }

        $course->update($data);
        $course->tags()->sync($request->input('tags', []));

        return redirect()->route('admin.courses.index')->with('status', 'Kursus diperbarui.');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return back()->with('status', 'Kursus dihapus.');
    }

    private function formData(): array
    {
        return [
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
            'instructors' => User::whereHas('roles', fn ($q) => $q->where('name', User::TEACHER))->get(),
        ];
    }

    private function validateData(Request $request, ?Course $course = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'instructor_id' => ['nullable', 'exists:users,id'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'level' => ['required', 'in:beginner,intermediate,advanced'],
            'duration_minutes' => ['nullable', 'integer', 'min:0'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,published,archived'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
            'banner' => ['nullable', 'image', 'max:4096'],
            'tags' => ['array'],
            'objectives' => ['array'],
            'prerequisites' => ['array'],
        ]);
    }
}
