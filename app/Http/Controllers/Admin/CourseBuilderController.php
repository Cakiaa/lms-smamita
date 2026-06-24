<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Course;
use App\Models\Material;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseBuilderController extends Controller
{
    // ─── Modules ────────────────────────────────────────────────────────────

    public function storeModule(Request $request, Course $course)
    {
        $data = $request->validate(['title' => 'required|string|max:255', 'description' => 'nullable|string|max:1000']);
        $module = $course->modules()->create([
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'order'       => $course->modules()->max('order') + 1,
        ]);
        return response()->json(['success' => true, 'module' => $module]);
    }

    public function updateModule(Request $request, Module $module)
    {
        $data = $request->validate(['title' => 'required|string|max:255', 'description' => 'nullable|string|max:1000']);
        $module->update($data);
        return response()->json(['success' => true]);
    }

    public function destroyModule(Module $module)
    {
        $module->delete();
        return response()->json(['success' => true]);
    }

    public function reorderModules(Request $request)
    {
        $request->validate(['ids' => 'required|array', 'ids.*' => 'integer']);
        $rows = collect($request->ids)->map(fn ($id, $i) => ['id' => $id, 'order' => $i])->values()->all();
        Module::upsert($rows, ['id'], ['order']);
        return response()->json(['success' => true]);
    }

    // ─── Chapters ───────────────────────────────────────────────────────────

    public function storeChapter(Request $request, Module $module)
    {
        $data = $request->validate(['title' => 'required|string|max:255']);
        $chapter = $module->chapters()->create([
            'title' => $data['title'],
            'order' => $module->chapters()->max('order') + 1,
        ]);
        return response()->json(['success' => true, 'chapter' => $chapter]);
    }

    public function updateChapter(Request $request, Chapter $chapter)
    {
        $data = $request->validate(['title' => 'required|string|max:255']);
        $chapter->update($data);
        return response()->json(['success' => true]);
    }

    public function destroyChapter(Chapter $chapter)
    {
        $chapter->delete();
        return response()->json(['success' => true]);
    }

    public function reorderChapters(Request $request)
    {
        $request->validate(['ids' => 'required|array', 'ids.*' => 'integer']);
        $rows = collect($request->ids)->map(fn ($id, $i) => ['id' => $id, 'order' => $i])->values()->all();
        Chapter::upsert($rows, ['id'], ['order']);
        return response()->json(['success' => true]);
    }

    // ─── Materials ──────────────────────────────────────────────────────────

    public function showMaterial(Material $material)
    {
        return response()->json($material);
    }

    public function storeMaterial(Request $request, Chapter $chapter)
    {
        $validated = $this->validateMaterial($request);
        $filePath  = $this->handleMaterialFile($request, null);

        $material = $chapter->materials()->create([
            'title'            => $validated['title'],
            'type'             => $validated['type'],
            'video_source'     => $validated['video_source']    ?? null,
            'file_path'        => $filePath,
            'external_url'     => $validated['external_url']    ?? null,
            'html_content'     => $validated['html_content']    ?? null,
            'duration_seconds' => $validated['duration_seconds'] ?? 0,
            'is_preview'       => $request->boolean('is_preview'),
            'order'            => $chapter->materials()->max('order') + 1,
        ]);

        return response()->json(['success' => true, 'material' => $material]);
    }

    public function updateMaterial(Request $request, Material $material)
    {
        $validated = $this->validateMaterial($request, $material);
        $filePath  = $this->handleMaterialFile($request, $material);

        $material->update([
            'title'            => $validated['title'],
            'type'             => $validated['type'],
            'video_source'     => $validated['video_source']    ?? null,
            'file_path'        => $filePath,
            'external_url'     => $validated['external_url']    ?? null,
            'html_content'     => $validated['html_content']    ?? null,
            'duration_seconds' => $validated['duration_seconds'] ?? 0,
            'is_preview'       => $request->boolean('is_preview'),
        ]);

        return response()->json(['success' => true, 'material' => $material->fresh()]);
    }

    public function destroyMaterial(Material $material)
    {
        if ($material->file_path) {
            Storage::disk('public')->delete($material->file_path);
        }
        $material->delete();
        return response()->json(['success' => true]);
    }

    public function reorderMaterials(Request $request)
    {
        $request->validate(['ids' => 'required|array', 'ids.*' => 'integer']);
        $rows = collect($request->ids)->map(fn ($id, $i) => ['id' => $id, 'order' => $i])->values()->all();
        Material::upsert($rows, ['id'], ['order']);
        return response()->json(['success' => true]);
    }

    // ─── Helpers ────────────────────────────────────────────────────────────

    private function validateMaterial(Request $request, ?Material $existing = null): array
    {
        return $request->validate([
            'title'            => 'required|string|max:255',
            'type'             => 'required|in:video,pdf,ppt,audio,link,html',
            'video_source'     => 'nullable|in:upload,youtube,vimeo,stream',
            'external_url'     => 'nullable|string|max:1000',
            'html_content'     => 'nullable|string',
            'duration_seconds' => 'nullable|integer|min:0',
            'is_preview'       => 'nullable|boolean',
            'file'             => 'nullable|file|max:102400',
        ]);
    }

    private function handleMaterialFile(Request $request, ?Material $existing): ?string
    {
        if ($request->hasFile('file')) {
            if ($existing?->file_path) {
                Storage::disk('public')->delete($existing->file_path);
            }
            return $request->file('file')->store('materials', 'public');
        }
        return $existing?->file_path;
    }
}
