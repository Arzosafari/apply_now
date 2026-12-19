<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Destination;
use App\Models\Expert;
use App\Models\Testimonial;
use App\Models\VideoTestimonial;
use App\Models\StudyProgram;
use App\Models\Consultation;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PublicController extends Controller
{
    public function site()
    {
        return response()->json([
            'contentVerified' => true,
            'maintenanceMode' => false,
        ]);
    }

    public function services()
    {
        $services = Service::where('published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json($services);
    }

    public function destinations()
    {
        $destinations = Destination::where('published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json($destinations);
    }

    public function experts()
    {
        $experts = Expert::where('published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json($experts);
    }

    public function testimonials()
    {
        $testimonials = Testimonial::where('published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json($testimonials);
    }

    public function videoTestimonials()
    {
        $testimonials = VideoTestimonial::where('published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json($testimonials);
    }

    public function studyPrograms(Request $request)
    {
        $query = StudyProgram::where('published', true);

        if ($request->has('country')) {
            $query->where('country', $request->country);
        }

        if ($request->has('course_type')) {
            $query->where('course_type', $request->course_type);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('course_name', 'like', "%{$search}%")
                  ->orWhere('academy', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        $programs = $query->orderBy('created_at', 'desc')->get();

        return response()->json($programs);
    }

    public function studyProgramDetail($slug)
    {
        $program = StudyProgram::where('slug', $slug)->firstOrFail();
        return response()->json($program);
    }

    public function createConsultation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:50',
            'contact_method' => 'in:email,phone,whatsapp',
            'service_id' => 'nullable|exists:services,id',
            'destination_id' => 'nullable|exists:destinations,id',
            'education_level' => 'nullable|string',
            'message' => 'nullable|string',
            'preferred_date' => 'nullable|date',
            'privacy_consent' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $reference = 'FT-' . date('Y') . '-' . str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);

        $consultation = Consultation::create([
            'reference' => $reference,
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'contact_method' => $request->contact_method ?? 'email',
            'service_id' => $request->service_id,
            'destination_id' => $request->destination_id,
            'education_level' => $request->education_level,
            'message' => $request->message,
            'preferred_date' => $request->preferred_date,
            'privacy_consent' => $request->privacy_consent,
            'status' => 'pending',
            'source' => 'website',
        ]);

        return response()->json([
            'id' => $consultation->id,
            'reference' => $consultation->reference,
            'message' => 'Your consultation request has been received.',
        ], 201);
    }

    public function createContactMessage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:50',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $message = ContactMessage::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'new',
        ]);

        return response()->json([
            'id' => $message->id,
            'message' => 'Your message has been received.',
        ], 201);
    }
}
