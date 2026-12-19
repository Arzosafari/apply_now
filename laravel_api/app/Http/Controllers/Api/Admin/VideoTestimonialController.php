<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\VideoTestimonial;
use Illuminate\Http\Request;

class VideoTestimonialController extends Controller
{
    public function index()
    {
        return response()->json(['items' => VideoTestimonial::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'country' => 'required|string',
            'video_url' => 'nullable|string',
            'video_file' => 'nullable|string',
            'thumbnail' => 'nullable|string',
            'published' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $testimonial = VideoTestimonial::create($validated);
        return response()->json(['item' => $testimonial], 201);
    }

    public function show($id)
    {
        return response()->json(['item' => VideoTestimonial::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $testimonial = VideoTestimonial::findOrFail($id);
        $testimonial->update($request->all());
        return response()->json(['item' => $testimonial]);
    }

    public function destroy($id)
    {
        VideoTestimonial::findOrFail($id)->delete();
        return response()->json(['ok' => true]);
    }
}
