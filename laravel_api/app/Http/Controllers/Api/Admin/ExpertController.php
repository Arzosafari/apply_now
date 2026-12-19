<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expert;
use Illuminate\Http\Request;

class ExpertController extends Controller
{
    public function index()
    {
        return response()->json(Expert::orderBy('sort_order')->orderBy('id')->get());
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
        return response()->json($expert, 201);
    }

    public function show($id)
    {
        return response()->json(Expert::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $expert = Expert::findOrFail($id);
        $expert->update($request->all());
        return response()->json($expert);
    }

    public function destroy($id)
    {
        Expert::findOrFail($id)->delete();
        return response()->json(['ok' => true]);
    }
}
