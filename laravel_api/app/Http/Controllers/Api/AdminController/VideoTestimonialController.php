<?php

namespace App\Http\Controllers\Api\AdminController;

use App\Http\Controllers\Controller;
use App\Models\VideoTestimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VideoTestimonialController extends Controller
{
    public function index()
    {
        $testimonials = VideoTestimonial::orderBy('sort_order')->orderBy('id')->get();
        return response()->json($testimonials);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $testimonial = VideoTestimonial::create($request->all());
        return response()->json($testimonial, 201);
    }

    public function show($id)
    {
        $testimonial = VideoTestimonial::findOrFail($id);
        return response()->json($testimonial);
    }

    public function update(Request $request, $id)
    {
        $testimonial = VideoTestimonial::findOrFail($id);
        $testimonial->update($request->all());
        return response()->json($testimonial);
    }

    public function destroy($id)
    {
        $testimonial = VideoTestimonial::findOrFail($id);
        $testimonial->delete();
        return response()->json(['ok' => true]);
    }
}
