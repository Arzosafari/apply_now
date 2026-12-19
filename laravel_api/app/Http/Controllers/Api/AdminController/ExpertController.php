<?php

namespace App\Http\Controllers\Api\AdminController;

use App\Http\Controllers\Controller;
use App\Models\Expert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ExpertController extends Controller
{
    public function index()
    {
        $experts = Expert::orderBy('sort_order')->orderBy('id')->get();
        return response()->json($experts);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'slug' => 'required|string|unique:experts,slug',
            'name' => 'required|string|max:255',
            'role_en' => 'required|string|max:255',
            'role_fa' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $expert = Expert::create($request->all());
        return response()->json($expert, 201);
    }

    public function show($id)
    {
        $expert = Expert::findOrFail($id);
        return response()->json($expert);
    }

    public function update(Request $request, $id)
    {
        $expert = Expert::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'slug' => 'sometimes|string|unique:experts,slug,' . $id,
            'name' => 'sometimes|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $expert->update($request->all());
        return response()->json($expert);
    }

    public function destroy($id)
    {
        $expert = Expert::findOrFail($id);
        $expert->delete();
        return response()->json(['ok' => true]);
    }
}
