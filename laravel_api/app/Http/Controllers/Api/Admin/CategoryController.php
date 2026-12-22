<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return response()->json(['items' => Category::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'slug' => 'required|string|unique:categories,slug',
            'name_en' => 'required|string|max:255',
            'name_fa' => 'required|string|max:255',
            'description_en' => 'nullable|string',
            'description_fa' => 'nullable|string',
            'published' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $category = Category::create($validated);
        return response()->json(['item' => $category], 201);
    }

    public function show($id)
    {
        return response()->json(['item' => Category::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'slug' => 'required|string|unique:categories,slug,' . $id,
            'name_en' => 'required|string|max:255',
            'name_fa' => 'required|string|max:255',
            'description_en' => 'nullable|string',
            'description_fa' => 'nullable|string',
            'published' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $category = Category::findOrFail($id);
        $category->update($validated);
        return response()->json(['item' => $category]);
    }

    public function destroy($id)
    {
        Category::findOrFail($id)->delete();
        return response()->json(['ok' => true]);
    }
}
