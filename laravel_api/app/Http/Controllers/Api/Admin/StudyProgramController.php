<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StudyProgramController extends Controller
{
    public function index()
    {
        return response()->json(['items' => StudyProgram::orderBy('created_at', 'desc')->get()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'slug' => 'nullable|string|unique:study_programs,slug',
            'country' => 'required|string',
            'data_source' => 'required|string',
            'course_name' => 'required|string',
            'academy' => 'nullable|string',
            'city' => 'nullable|string',
            'published' => 'boolean',
            'featured' => 'boolean',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['course_name'] . '-' . ($validated['academy'] ?? 'university'));
        }

        $program = StudyProgram::create($validated);
        return response()->json(['item' => $program], 201);
    }

    public function show($id)
    {
        return response()->json(['item' => StudyProgram::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $program = StudyProgram::findOrFail($id);
        $program->update($request->all());
        return response()->json(['item' => $program]);
    }

    public function destroy($id)
    {
        StudyProgram::findOrFail($id)->delete();
        return response()->json(['ok' => true]);
    }
}
