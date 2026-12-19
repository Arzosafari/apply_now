<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PlaceholderController extends Controller
{
    public function index()
    {
        return response()->json(['items' => [], 'total' => 0]);
    }

    public function store(Request $request)
    {
        return response()->json(['item' => (object)[]], 201);
    }

    public function show($id)
    {
        return response()->json(['item' => (object)[]]);
    }

    public function update(Request $request, $id)
    {
        return response()->json(['item' => (object)[]]);
    }

    public function destroy($id)
    {
        return response()->json(['ok' => true]);
    }
}
