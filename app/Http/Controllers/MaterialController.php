<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Material;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    public function create($courseId, $moduleId)
    {
        $course = Course::forTrainer()
            ->findOrFail($courseId);

        $module = Module::where('course_id', $course->id)
            ->findOrFail($moduleId);

        return view(
            'trainer.materials.create',
            compact('course', 'module')
        );
    }

    public function store(Request $request, $courseId, $moduleId)
    {
        $course = Course::forTrainer()
            ->findOrFail($courseId);

        $module = Module::where('course_id', $course->id)
            ->findOrFail($moduleId);

        $fileRules = $request->input('type') === 'pdf'
            ? ['nullable', 'file', 'mimes:pdf', 'max:51200']
            : ['nullable', 'file', 'max:51200'];

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => [
                'required',
                'in:pdf,presentation,video,image,external_resource',
            ],
            'description' => ['nullable', 'string'],
            'external_url' => ['nullable', 'url'],
            'file' => $fileRules,
        ]);

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('materials', 'public');
            $validated['file_path'] = $path;
        }

        unset($validated['file']);
        $validated['module_id'] = $module->id;

        Material::create($validated);

        return redirect()
            ->route(
                'trainer.courses.show',
                $course->id
            )
            ->with('success', 'Material created successfully.');
    }

    public function edit($courseId, $moduleId, $materialId)
    {
        $course = Course::forTrainer()
            ->findOrFail($courseId);

        $module = Module::where('course_id', $course->id)
            ->findOrFail($moduleId);

        $material = Material::where('module_id', $module->id)
            ->findOrFail($materialId);

        return view(
            'trainer.materials.edit',
            compact('course', 'module', 'material')
        );
    }

    public function update(
        Request $request,
        $courseId,
        $moduleId,
        $materialId
    ) {
        $course = Course::forTrainer()
            ->findOrFail($courseId);

        $module = Module::where('course_id', $course->id)
            ->findOrFail($moduleId);

        $material = Material::where('module_id', $module->id)
            ->findOrFail($materialId);

        $fileRules = $request->input('type') === 'pdf'
            ? ['nullable', 'file', 'mimes:pdf', 'max:51200']
            : ['nullable', 'file', 'max:51200'];

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => [
                'required',
                'in:pdf,presentation,video,image,external_resource',
            ],
            'description' => ['nullable', 'string'],
            'external_url' => ['nullable', 'url'],
            'file' => $fileRules,
        ]);

        $oldFilePath = $material->file_path;
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('materials', 'public');
            $validated['file_path'] = $path;
        }

        unset($validated['file']);

        $material->update($validated);
        if ($oldFilePath && isset($validated['file_path'])) {
            Storage::disk('public')->delete($oldFilePath);
        }

        return redirect()
            ->route(
                'trainer.courses.show',
                $course->id
            )
            ->with('success', 'Material updated successfully.');
    }

    public function destroy($courseId, $moduleId, $materialId)
    {
        $course = Course::forTrainer()
            ->findOrFail($courseId);

        $module = Module::where('course_id', $course->id)
            ->findOrFail($moduleId);

        $material = Material::where('module_id', $module->id)
            ->findOrFail($materialId);

        $material->delete();
        if ($material->file_path) {
            Storage::disk('public')->delete($material->file_path);
        }

        return redirect()
            ->route(
                'trainer.courses.show',
                $course->id
            )
            ->with('success', 'Material deleted successfully.');
    }

    public function viewFile($courseId, $moduleId, $materialId)
    {
        $material = $this->findTrainerMaterial($courseId, $moduleId, $materialId);
        abort_unless($material->file_path && Storage::disk('public')->exists($material->file_path), 404);

        return response()->file(Storage::disk('public')->path($material->file_path));
    }

    public function download($courseId, $moduleId, $materialId)
    {
        $material = $this->findTrainerMaterial($courseId, $moduleId, $materialId);
        abort_unless($material->file_path && Storage::disk('public')->exists($material->file_path), 404);

        return Storage::disk('public')->download($material->file_path);
    }

    private function findTrainerMaterial($courseId, $moduleId, $materialId): Material
    {
        $course = Course::forTrainer()->findOrFail($courseId);
        $module = $course->modules()->findOrFail($moduleId);

        return $module->materials()->findOrFail($materialId);
    }
}
