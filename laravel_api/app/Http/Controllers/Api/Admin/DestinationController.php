<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index()
    {
        return response()->json(['items' => Destination::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'slug' => 'required|string|unique:destinations,slug',
            'country_code' => 'required|string',
            'name_en' => 'required|string',
            'name_fa' => 'required|string',
            'featured' => 'boolean',
            'published' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $destination = Destination::create($validated);
        return response()->json(['item' => $destination], 201);
    }

    public function show($id)
    {
        return response()->json(['item' => Destination::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $destination = Destination::findOrFail($id);
        $destination->update($request->all());
        return response()->json(['item' => $destination]);
    }

    public function destroy($id)
    {
        Destination::findOrFail($id)->delete();
        return response()->json(['ok' => true]);
    }
}
