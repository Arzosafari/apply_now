<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        return response()->json(['items' => Service::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'slug' => 'required|string|unique:services,slug',
            'category_en' => 'required|string',
            'category_fa' => 'required|string',
            'icon' => 'required|string',
            'title_en' => 'required|string',
            'title_fa' => 'required|string',
            'short_en' => 'required|string',
            'short_fa' => 'required|string',
            'description_en' => 'nullable|string',
            'description_fa' => 'nullable|string',
            'featured' => 'boolean',
            'published' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $service = Service::create($validated);
        return response()->json(['item' => $service], 201);
    }

    public function show($id)
    {
        $service = Service::findOrFail($id);
        return response()->json(['item' => $service]);
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $validated = $request->validate([
            'slug' => 'sometimes|string|unique:services,slug,' . $id,
            'category_en' => 'sometimes|string',
            'category_fa' => 'sometimes|string',
            'icon' => 'sometimes|string',
            'title_en' => 'sometimes|string',
            'title_fa' => 'sometimes|string',
            'short_en' => 'sometimes|string',
            'short_fa' => 'sometimes|string',
            'description_en' => 'nullable|string',
            'description_fa' => 'nullable|string',
            'featured' => 'boolean',
            'published' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $service->update($validated);
        return response()->json(['item' => $service]);
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();
        return response()->json(['ok' => true]);
    }
}
