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
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'country' => 'nullable|string|max:100',
                'video_url' => 'nullable|string',
                'video_file' => 'nullable|string', // Accept string path from upload
                'thumbnail' => 'nullable|string', // Accept string path from upload
                'published' => 'boolean',
                'sort_order' => 'integer',
            ]);

            $data = [
                'name' => $validated['name'],
                'country' => $validated['country'] ?? '',
                'video_url' => $validated['video_url'] ?? null,
                'video_file' => $validated['video_file'] ?? null,
                'thumbnail' => $validated['thumbnail'] ?? null,
                'published' => $validated['published'] ?? false,
                'sort_order' => $validated['sort_order'] ?? 0,
            ];

            $testimonial = VideoTestimonial::create($data);

            // Force JSON response with correct status
            return response()
                ->json(['item' => $testimonial])
                ->setStatusCode(201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        return response()->json(['item' => VideoTestimonial::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'country' => 'nullable|string|max:100',
                'video_url' => 'nullable|string',
                'video_file' => 'nullable|string', // Accept string path from upload
                'thumbnail' => 'nullable|string', // Accept string path from upload
                'published' => 'boolean',
                'sort_order' => 'integer',
            ]);

            $testimonial = VideoTestimonial::findOrFail($id);

            $data = [
                'name' => $validated['name'] ?? $testimonial->name,
                'country' => $validated['country'] ?? $testimonial->country,
                'video_url' => $validated['video_url'] ?? $testimonial->video_url,
                'video_file' => $validated['video_file'] ?? $testimonial->video_file,
                'thumbnail' => $validated['thumbnail'] ?? $testimonial->thumbnail,
                'published' => $validated['published'] ?? $testimonial->published,
                'sort_order' => $validated['sort_order'] ?? $testimonial->sort_order,
            ];

            $testimonial->update($data);

            return response()->json(['item' => $testimonial]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        VideoTestimonial::findOrFail($id)->delete();
        return response()->json(['ok' => true]);
    }
}
