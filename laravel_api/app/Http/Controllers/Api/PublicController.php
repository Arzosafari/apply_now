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
use Illuminate\Support\Str;

class PublicController extends Controller
{
    public function site()
    {
        return response()->json([
            'contentVerified' => true,
            'features' => [
                'services' => true,
                'destinations' => true,
                'studyPrograms' => true,
                'consultations' => true,
                'contact' => true,
            ],
            'settings' => [
                'general' => [
                    'defaultLanguage' => 'fa',
                ],
                'brand' => [
                    'name' => 'ApplyNow',
                    'logoUrl' => '/logo.png',
                    'description_en' => 'Your trusted partner for study abroad and immigration',
                    'description_fa' => 'شریک قابل اعتماد شما برای تحصیل و مهاجرت',
                    'email' => 'info@applynow.com',
                    'tagline' => 'Your pathway to global education',
                    'tagline_fa' => 'مسیر شما به تحصیل جهانی',
                    'social' => [],
                ],
                'hero' => [
                    'title_en' => 'Start Your Journey Today',
                    'title_fa' => 'سفر خود را امروز آغاز کنید',
                    'subtitle_en' => 'Expert guidance for study abroad and immigration',
                    'subtitle_fa' => 'راهنمایی متخصص برای تحصیل و مهاجرت',
                    'cta_en' => 'Get Started',
                    'cta_fa' => 'شروع کنید',
                ],
                'seo' => [
                    'title_en' => 'ApplyNow - Study Abroad & Immigration Services',
                    'title_fa' => 'اپلای‌نو - خدمات تحصیل و مهاجرت',
                    'description_en' => 'Expert guidance for international students and immigrants',
                    'description_fa' => 'راهنمایی متخصص برای دانشجویان و مهاجران بین‌المللی',
                    'ogImage' => '/og-image.png',
                ],
                'footer' => [
                    'statement_en' => 'Empowering students to achieve their dreams of international education.',
                    'statement_fa' => 'مخصوص دانشجویان برای دستیابی به رویاهای تحصیل در خارج از کشور.',
                ],
            ],
            'services' => Service::where('published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'destinations' => Destination::where('published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'packages' => [],
            'experts' => Expert::where('published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'faqs' => [],
            'testimonials' => Testimonial::where('published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'categories' => [],
            'articles' => [],
            'payment' => [
                'enabled' => false,
                'provider' => 'stripe',
                'currency' => 'USD',
            ],
        ]);
    }

    public function services()
    {
        $services = Service::where('published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json(['items' => $services]);
    }

    public function serviceDetail($slug)
    {
        $service = Service::where('slug', $slug)->firstOrFail();
        return response()->json(['service' => $service, 'related' => []]);
    }

    public function destinations()
    {
        $destinations = Destination::where('published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json(['items' => $destinations]);
    }

    public function destinationDetail($slug)
    {
        $destination = Destination::where('slug', $slug)->firstOrFail();
        return response()->json(['destination' => $destination, 'relatedServices' => [], 'relatedArticles' => []]);
    }

    public function experts()
    {
        $experts = Expert::where('published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json(['items' => $experts]);
    }

    public function expertDetail($slug)
    {
        $expert = Expert::where('slug', $slug)->firstOrFail();
        return response()->json(['expert' => $expert]);
    }

    public function testimonials()
    {
        $testimonials = Testimonial::where('published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json(['items' => $testimonials]);
    }

    public function videoTestimonials()
    {
        $testimonials = VideoTestimonial::where('published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json(['items' => $testimonials]);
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

        if ($request->has('limit')) {
            $query->limit($request->limit);
        }

        $programs = $query->orderBy('created_at', 'desc')->get();

        return response()->json(['items' => $programs]);
    }

    public function studyProgramDetail($slug)
    {
        $program = StudyProgram::where('slug', $slug)->firstOrFail();
        return response()->json(['item' => $program]);
    }

    public function createConsultation(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:50',
            'contact_method' => 'required|in:email,phone,whatsapp',
            'service_id' => 'nullable|exists:services,id',
            'destination_id' => 'nullable|exists:destinations,id',
            'education_level' => 'nullable|string',
            'message' => 'nullable|string',
            'preferred_date' => 'nullable|date',
            'privacy_consent' => 'required|boolean',
        ]);

        $reference = 'FT-' . date('Y') . '-' . strtoupper(Str::random(6));

        $consultation = Consultation::create([
            'reference' => $reference,
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'contact_method' => $validated['contact_method'],
            'service_id' => $validated['service_id'] ?? null,
            'destination_id' => $validated['destination_id'] ?? null,
            'education_level' => $validated['education_level'] ?? null,
            'message' => $validated['message'] ?? null,
            'preferred_date' => $validated['preferred_date'] ?? null,
            'privacy_consent' => $validated['privacy_consent'],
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
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:50',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $message = ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        return response()->json([
            'id' => $message->id,
            'message' => 'Your message has been received.',
        ], 201);
    }
}
