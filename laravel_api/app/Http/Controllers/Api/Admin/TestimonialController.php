<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        return response()->json(['items' => Testimonial::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'country' => 'required|string',
            'quote_en' => 'required|string',
            'quote_fa' => 'required|string',
            'published' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $testimonial = Testimonial::create($validated);
        return response()->json(['item' => $testimonial], 201);
    }

    public function show($id)
    {
        return response()->json(['item' => Testimonial::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->update($request->all());
        return response()->json(['item' => $testimonial]);
    }

    public function destroy($id)
    {
        Testimonial::findOrFail($id)->delete();
        return response()->json(['ok' => true]);
    }
}
