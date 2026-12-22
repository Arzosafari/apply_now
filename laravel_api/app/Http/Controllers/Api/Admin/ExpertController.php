<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expert;
use Illuminate\Http\Request;

class ExpertController extends Controller
{
    public function index()
    {
        return response()->json(['items' => Expert::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'slug' => 'required|string|unique:experts,slug',
            'name' => 'required|string',
            'role_en' => 'required|string',
            'role_fa' => 'required|string',
            'published' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $expert = Expert::create($validated);
        return response()->json(['item' => $expert], 201);
    }

    public function show($id)
    {
        return response()->json(['item' => Expert::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'slug' => 'required|string|unique:experts,slug,' . $id,
            'name' => 'required|string',
            'role_en' => 'required|string',
            'role_fa' => 'required|string',
            'expertise_en' => 'nullable|string',
            'expertise_fa' => 'nullable|string',
            'bio_en' => 'nullable|string',
            'bio_fa' => 'nullable|string',
            'photo' => 'nullable|string',
            'years_experience' => 'nullable|integer',
            'published' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $expert = Expert::findOrFail($id);
        $expert->update($validated);
        return response()->json(['item' => $expert]);
    }

    public function destroy($id)
    {
        Expert::findOrFail($id)->delete();
        return response()->json(['ok' => true]);
    }
}
