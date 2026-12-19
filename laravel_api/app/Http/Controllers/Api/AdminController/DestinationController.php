<?php

namespace App\Http\Controllers\Api\AdminController;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DestinationController extends Controller
{
    public function index()
    {
        $destinations = Destination::orderBy('sort_order')->orderBy('id')->get();
        return response()->json($destinations);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'slug' => 'required|string|unique:destinations,slug',
            'name_en' => 'required|string|max:255',
            'name_fa' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $destination = Destination::create($request->all());
        return response()->json($destination, 201);
    }

    public function show($id)
    {
        $destination = Destination::findOrFail($id);
        return response()->json($destination);
    }

    public function update(Request $request, $id)
    {
        $destination = Destination::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'slug' => 'sometimes|string|unique:destinations,slug,' . $id,
            'name_en' => 'sometimes|string|max:255',
            'name_fa' => 'sometimes|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $destination->update($request->all());
        return response()->json($destination);
    }

    public function destroy($id)
    {
        $destination = Destination::findOrFail($id);
        $destination->delete();
        return response()->json(['ok' => true]);
    }
}
