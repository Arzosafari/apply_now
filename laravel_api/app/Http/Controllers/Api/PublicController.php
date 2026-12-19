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
        // Sample packages for homepage
        $packages = [
            [
                'id' => 1,
                'slug' => 'basic-package',
                'name_en' => 'Basic Package',
                'name_fa' => 'پکیج پایه',
                'description_en' => 'Essential guidance for your application.',
                'description_fa' => 'راهنمایی اساسی برای درخواست شما.',
                'price_minor' => 50000,
                'currency' => 'USD',
                'billing_type' => 'one-time',
                'cta_type' => 'consultation',
                'features' => ['Application review', 'Document checklist', 'Email support'],
                'features_en' => ['Application review', 'Document checklist', 'Email support'],
                'features_fa' => ['بررسی درخواست', 'چک‌لیست مدارک', 'پشتیبانی ایمیل'],
                'exclusions_en' => [],
                'exclusions_fa' => [],
                'popular' => false,
            ],
            [
                'id' => 2,
                'slug' => 'premium-package',
                'name_en' => 'Premium Package',
                'name_fa' => 'پکیج پریمیوم',
                'description_en' => 'Complete support from start to finish.',
                'description_fa' => 'پشتیبانی کامل از شروع تا پایان.',
                'price_minor' => 100000,
                'currency' => 'USD',
                'billing_type' => 'one-time',
                'cta_type' => 'consultation',
                'features' => ['Application review', 'Document checklist', 'Email support', 'Interview preparation', 'Visa assistance'],
                'features_en' => ['Application review', 'Document checklist', 'Email support', 'Interview preparation', 'Visa assistance'],
                'features_fa' => ['بررسی درخواست', 'چک‌لیست مدارک', 'پشتیبانی ایمیل', 'آمادگی مصاحبه', 'کمک ویزا'],
                'exclusions_en' => [],
                'exclusions_fa' => [],
                'popular' => true,
            ],
        ];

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
            'packages' => $packages,
            'experts' => Expert::where('published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'faqs' => [],
            'testimonials' => Testimonial::where('published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'categories' => [],
            'articles' => [
                [
                    'id' => 1,
                    'title_en' => 'Study in Germany',
                    'title_fa' => 'تحصیل در آلمان',
                    'slug' => 'study-germany',
                    'excerpt_en' => 'Learn about studying in Germany',
                    'excerpt_fa' => 'در مورد تحصیل در آلمان بدانید',
                    'content_en' => 'Full article content about studying in Germany...',
                    'content_fa' => 'محتوای کامل مقاله در مورد تحصیل در آلمان...',
                    'image' => '/images/destination-germany.jpg',
                    'published' => true,
                    'status' => 'published',
                    'featured' => true,
                    'category_id' => 1,
                    'category_name_en' => 'Education',
                    'category_name_fa' => 'آموزش',
                    'category_slug' => 'education',
                    'author' => null,
                    'reading_minutes' => 5,
                    'published_at' => null,
                    'seo_title_en' => 'Study in Germany',
                    'seo_title_fa' => 'تحصیل در آلمان',
                    'seo_description_en' => 'Guide to studying in Germany',
                    'seo_description_fa' => 'راهنمای تحصیل در آلمان',
                    'created_at' => now()->toISOString(),
                ],
                [
                    'id' => 2,
                    'title_en' => 'Canada Visa Guide',
                    'title_fa' => 'راهنمای ویزای کانادا',
                    'slug' => 'canada-visa-guide',
                    'excerpt_en' => 'Complete guide to Canadian visa application',
                    'excerpt_fa' => 'راهنمای کامل درخواست ویزای کانادا',
                    'content_en' => 'Full content about Canada visa application...',
                    'content_fa' => 'محتوای کامل در مورد درخواست ویزای کانادا...',
                    'image' => '/images/destination-canada.jpg',
                    'published' => true,
                    'status' => 'published',
                    'featured' => false,
                    'category_id' => 2,
                    'category_name_en' => 'Visa',
                    'category_name_fa' => 'ویزا',
                    'category_slug' => 'visa',
                    'author' => null,
                    'reading_minutes' => 8,
                    'published_at' => null,
                    'seo_title_en' => 'Canada Visa Guide',
                    'seo_title_fa' => 'راهنمای ویزای کانادا',
                    'seo_description_en' => 'How to apply for Canadian visa',
                    'seo_description_fa' => 'چگونه برای ویزای کانادا درخواست دهید',
                    'created_at' => now()->toISOString(),
                ],
            ],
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

    public function articles()
    {
        return response()->json([
            'items' => [
                [
                    'id' => 1,
                    'title_en' => 'Study in Germany',
                    'title_fa' => 'تحصیل در آلمان',
                    'slug' => 'study-germany',
                    'excerpt_en' => 'Learn about studying in Germany',
                    'excerpt_fa' => 'در مورد تحصیل در آلمان بدانید',
                    'content_en' => 'Full article content about studying in Germany...',
                    'content_fa' => 'محتوای کامل مقاله در مورد تحصیل در آلمان...',
                    'image' => '/images/destination-germany.jpg',
                    'published' => true,
                    'status' => 'published',
                    'featured' => true,
                    'category_id' => 1,
                    'category_name_en' => 'Education',
                    'category_name_fa' => 'آموزش',
                    'category_slug' => 'education',
                    'author' => null,
                    'reading_minutes' => 5,
                    'published_at' => null,
                    'seo_title_en' => 'Study in Germany',
                    'seo_title_fa' => 'تحصیل در آلمان',
                    'seo_description_en' => 'Guide to studying in Germany',
                    'seo_description_fa' => 'راهنمای تحصیل در آلمان',
                    'created_at' => now()->toISOString(),
                ],
                [
                    'id' => 2,
                    'title_en' => 'Canada Visa Guide',
                    'title_fa' => 'راهنمای ویزای کانادا',
                    'slug' => 'canada-visa-guide',
                    'excerpt_en' => 'Complete guide to Canadian visa application',
                    'excerpt_fa' => 'راهنمای کامل درخواست ویزای کانادا',
                    'content_en' => 'Full content about Canada visa application...',
                    'content_fa' => 'محتوای کامل در مورد درخواست ویزای کانادا...',
                    'image' => '/images/destination-canada.jpg',
                    'published' => true,
                    'status' => 'published',
                    'featured' => false,
                    'category_id' => 2,
                    'category_name_en' => 'Visa',
                    'category_name_fa' => 'ویزا',
                    'category_slug' => 'visa',
                    'author' => null,
                    'reading_minutes' => 8,
                    'published_at' => null,
                    'seo_title_en' => 'Canada Visa Guide',
                    'seo_title_fa' => 'راهنمای ویزای کانادا',
                    'seo_description_en' => 'How to apply for Canadian visa',
                    'seo_description_fa' => 'چگونه برای ویزای کانادا درخواست دهید',
                    'created_at' => now()->toISOString(),
                ],
            ],
            'total' => 2,
        ]);
    }

    public function articleDetail($slug)
    {
        $articles = [
            [
                'id' => 1,
                'title_en' => 'Study in Germany',
                'title_fa' => 'تحصیل در آلمان',
                'slug' => 'study-germany',
                'excerpt_en' => 'Learn about studying in Germany',
                'excerpt_fa' => 'در مورد تحصیل در آلمان بدانید',
                'content_en' => 'Full article content about studying in Germany...',
                'content_fa' => 'محتوای کامل مقاله در مورد تحصیل در آلمان...',
                'image' => '/images/destination-germany.jpg',
                'published' => true,
                'status' => 'published',
                'featured' => true,
                'category_id' => 1,
                'category_name_en' => 'Education',
                'category_name_fa' => 'آموزش',
                'category_slug' => 'education',
                'author' => null,
                'reading_minutes' => 5,
                'published_at' => null,
                'seo_title_en' => 'Study in Germany',
                'seo_title_fa' => 'تحصیل در آلمان',
                'seo_description_en' => 'Guide to studying in Germany',
                'seo_description_fa' => 'راهنمای تحصیل در آلمان',
                'created_at' => now()->toISOString(),
            ],
            [
                'id' => 2,
                'title_en' => 'Canada Visa Guide',
                'title_fa' => 'راهنمای ویزای کانادا',
                'slug' => 'canada-visa-guide',
                'excerpt_en' => 'Complete guide to Canadian visa application',
                'excerpt_fa' => 'راهنمای کامل درخواست ویزای کانادا',
                'content_en' => 'Full content about Canada visa application...',
                'content_fa' => 'محتوای کامل در مورد درخواست ویزای کانادا...',
                'image' => '/images/destination-canada.jpg',
                'published' => true,
                'status' => 'published',
                'featured' => false,
                'category_id' => 2,
                'category_name_en' => 'Visa',
                'category_name_fa' => 'ویزا',
                'category_slug' => 'visa',
                'author' => null,
                'reading_minutes' => 8,
                'published_at' => null,
                'seo_title_en' => 'Canada Visa Guide',
                'seo_title_fa' => 'راهنمای ویزای کانادا',
                'seo_description_en' => 'How to apply for Canadian visa',
                'seo_description_fa' => 'چگونه برای ویزای کانادا درخواست دهید',
                'created_at' => now()->toISOString(),
            ],
        ];

        $article = collect($articles)->firstWhere('slug', $slug);

        if (!$article) {
            return response()->json(['error' => 'Not found'], 404);
        }

        return response()->json([
            'article' => $article,
            'related' => [],
        ]);
    }

    public function faqs()
    {
        return response()->json([
            'items' => [
                [
                    'id' => 1,
                    'question_en' => 'How do I apply?',
                    'question_fa' => 'چگونه درخواست دهم؟',
                    'answer_en' => 'Fill out the application form and submit required documents.',
                    'answer_fa' => 'فرم درخواست را پر کنید و مدارک مورد نیاز را ارسال کنید.',
                    'sort_order' => 1,
                ],
                [
                    'id' => 2,
                    'question_en' => 'What documents do I need?',
                    'question_fa' => 'چه مدارکی نیاز دارم؟',
                    'answer_en' => 'You will need your passport, academic transcripts, and language test scores.',
                    'answer_fa' => 'شما به پاسپورت، ریز نمرات تحصیلی و نمرات آزمون زبان نیاز دارید.',
                    'sort_order' => 2,
                ],
            ],
            'total' => 2,
        ]);
    }

    public function packages()
    {
        return response()->json([
            'items' => [
                [
                    'id' => 1,
                    'slug' => 'basic-package',
                    'name_en' => 'Basic Package',
                    'name_fa' => 'پکیج پایه',
                    'description_en' => 'Essential guidance for your application.',
                    'description_fa' => 'راهنمایی اساسی برای درخواست شما.',
                    'price_minor' => 50000,
                    'currency' => 'USD',
                    'billing_type' => 'one-time',
                    'cta_type' => 'consultation',
                    'features' => ['Application review', 'Document checklist', 'Email support'],
                    'features_en' => ['Application review', 'Document checklist', 'Email support'],
                    'features_fa' => ['بررسی درخواست', 'چک‌لیست مدارک', 'پشتیبانی ایمیل'],
                    'exclusions_en' => [],
                    'exclusions_fa' => [],
                    'popular' => false,
                ],
                [
                    'id' => 2,
                    'slug' => 'premium-package',
                    'name_en' => 'Premium Package',
                    'name_fa' => 'پکیج پریمیوم',
                    'description_en' => 'Complete support from start to finish.',
                    'description_fa' => 'پشتیبانی کامل از شروع تا پایان.',
                    'price_minor' => 100000,
                    'currency' => 'USD',
                    'billing_type' => 'one-time',
                    'cta_type' => 'consultation',
                    'features' => ['Application review', 'Document checklist', 'Email support', 'Interview preparation', 'Visa assistance'],
                    'features_en' => ['Application review', 'Document checklist', 'Email support', 'Interview preparation', 'Visa assistance'],
                    'features_fa' => ['بررسی درخواست', 'چک‌لیست مدارک', 'پشتیبانی ایمیل', 'آمادگی مصاحبه', 'کمک ویزا'],
                    'exclusions_en' => [],
                    'exclusions_fa' => [],
                    'popular' => true,
                ],
            ],
            'paymentEnabled' => false,
        ]);
    }
}
