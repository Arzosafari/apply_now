<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PlaceholderController extends Controller
{
    public function index(Request $request)
    {
        $page = $request->get('page', 1);
        $pageSize = $request->get('pageSize', 20);
        $uri = $request->path();

        // Determine resource from URI
        $resource = $this->getResourceFromUri($uri);

        // Get data from file storage
        $storageKey = 'admin_' . $resource;
        $filePath = storage_path('app/admin/' . $storageKey . '.json');

        // Ensure directory exists
        if (!is_dir(dirname($filePath))) {
            mkdir(dirname($filePath), 0755, true);
        }

        // Initialize with sample data if file doesn't exist
        if (!file_exists($filePath)) {
            $items = $this->getSampleData($resource);
            file_put_contents($filePath, json_encode($items, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        } else {
            $items = json_decode(file_get_contents($filePath), true) ?? [];
        }

        return response()->json([
            'items' => $items,
            'total' => count($items),
            'page' => (int) $page,
            'pageSize' => (int) $pageSize,
        ]);
    }

    public function store(Request $request)
    {
        $uri = $request->path();
        $resource = $this->getResourceFromUri($uri);
        $storageKey = 'admin_' . $resource;
        $filePath = storage_path('app/admin/' . $storageKey . '.json');

        if (!is_dir(dirname($filePath))) {
            mkdir(dirname($filePath), 0755, true);
        }

        if (!file_exists($filePath)) {
            $items = $this->getSampleData($resource);
            file_put_contents($filePath, json_encode($items, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        } else {
            $items = json_decode(file_get_contents($filePath), true) ?? [];
        }

        $newItem = $request->all();
        $newItem['id'] = count($items) + 1;
        $newItem['created_at'] = now()->toISOString();
        $newItem['updated_at'] = now()->toISOString();

        $items[] = $newItem;
        file_put_contents($filePath, json_encode($items, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        return response()->json(['item' => $newItem], 201);
    }

    public function show($id)
    {
        $request = request();
        $uri = $request->path();
        $resource = $this->getResourceFromUri($uri);
        $storageKey = 'admin_' . $resource;
        $filePath = storage_path('app/admin/' . $storageKey . '.json');

        if (!is_dir(dirname($filePath))) {
            mkdir(dirname($filePath), 0755, true);
        }

        if (!file_exists($filePath)) {
            $items = $this->getSampleData($resource);
            file_put_contents($filePath, json_encode($items, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        } else {
            $items = json_decode(file_get_contents($filePath), true) ?? [];
        }

        $item = collect($items)->firstWhere('id', $id);

        if (!$item) {
            return response()->json(['error' => 'Not found'], 404);
        }

        return response()->json(['item' => $item]);
    }

    public function update(Request $request, $id)
    {
        $uri = $request->path();
        $resource = $this->getResourceFromUri($uri);
        $storageKey = 'admin_' . $resource;
        $filePath = storage_path('app/admin/' . $storageKey . '.json');

        if (!is_dir(dirname($filePath))) {
            mkdir(dirname($filePath), 0755, true);
        }

        if (!file_exists($filePath)) {
            $items = $this->getSampleData($resource);
            file_put_contents($filePath, json_encode($items, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        } else {
            $items = json_decode(file_get_contents($filePath), true) ?? [];
        }

        $index = collect($items)->search(fn($item) => $item['id'] == $id);

        if ($index === false) {
            return response()->json(['error' => 'Not found'], 404);
        }

        $items[$index] = array_merge($items[$index], $request->all());
        $items[$index]['updated_at'] = now()->toISOString();
        file_put_contents($filePath, json_encode($items, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        return response()->json(['item' => $items[$index]]);
    }

    public function destroy($id)
    {
        $request = request();
        $uri = $request->path();
        $resource = $this->getResourceFromUri($uri);
        $storageKey = 'admin_' . $resource;
        $filePath = storage_path('app/admin/' . $storageKey . '.json');

        if (!is_dir(dirname($filePath))) {
            mkdir(dirname($filePath), 0755, true);
        }

        if (!file_exists($filePath)) {
            $items = $this->getSampleData($resource);
            file_put_contents($filePath, json_encode($items, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        } else {
            $items = json_decode(file_get_contents($filePath), true) ?? [];
        }

        $items = collect($items)->reject(fn($item) => $item['id'] == $id)->values()->all();
        file_put_contents($filePath, json_encode($items, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        return response()->json(['ok' => true]);
    }

    private function getResourceFromUri($uri)
    {
        if (strpos($uri, '/categories') !== false) {
            return 'categories';
        } elseif (strpos($uri, '/faqs') !== false) {
            return 'faqs';
        } elseif (strpos($uri, '/articles') !== false) {
            return 'articles';
        } elseif (strpos($uri, '/packages') !== false) {
            return 'packages';
        } elseif (strpos($uri, '/legal') !== false) {
            return 'legal';
        }
        return 'items';
    }

    private function getSampleData($resource)
    {
        if ($resource === 'categories') {
            return [
                [
                    'id' => 1,
                    'name_en' => 'Education',
                    'name_fa' => 'آموزش',
                    'slug' => 'education',
                    'description_en' => 'Educational opportunities abroad',
                    'description_fa' => 'فرصت‌های تحصیلی در خارج از کشور',
                    'sort_order' => 1,
                    'published' => true,
                ],
                [
                    'id' => 2,
                    'name_en' => 'Visa',
                    'name_fa' => 'ویزا',
                    'slug' => 'visa',
                    'description_en' => 'Visa application guidance',
                    'description_fa' => 'راهنمایی درخواست ویزا',
                    'sort_order' => 2,
                    'published' => true,
                ],
                [
                    'id' => 3,
                    'name_en' => 'Immigration',
                    'name_fa' => 'مهاجرت',
                    'slug' => 'immigration',
                    'description_en' => 'Immigration services',
                    'description_fa' => 'خدمات مهاجرت',
                    'sort_order' => 3,
                    'published' => true,
                ],
            ];
        } elseif ($resource === 'faqs') {
            return [
                [
                    'id' => 1,
                    'question_en' => 'How do I apply?',
                    'question_fa' => 'چگونه درخواست دهم؟',
                    'answer_en' => 'Fill out the application form and submit required documents.',
                    'answer_fa' => 'فرم درخواست را پر کنید و مدارک مورد نیاز را ارسال کنید.',
                    'category' => 'general',
                    'sort_order' => 1,
                    'published' => true,
                ],
                [
                    'id' => 2,
                    'question_en' => 'What documents do I need?',
                    'question_fa' => 'چه مدارکی نیاز دارم؟',
                    'answer_en' => 'You will need your passport, academic transcripts, and proof of language proficiency.',
                    'answer_fa' => 'شما به پاسپورت، ریز نمرات تحصیلی و مدرک زبان نیاز دارید.',
                    'category' => 'documents',
                    'sort_order' => 2,
                    'published' => true,
                ],
            ];
        } elseif ($resource === 'articles') {
            return [
                [
                    'id' => 1,
                    'title_en' => 'Study in Germany',
                    'title_fa' => 'تحصیل در آلمان',
                    'slug' => 'study-germany',
                    'published' => true,
                    'sort_order' => 1,
                    'status' => 'published',
                    'featured' => true,
                    'category_id' => 1,
                    'category_name_en' => 'Education',
                    'category_name_fa' => 'آموزش',
                    'category_slug' => 'education',
                    'author' => null,
                    'reading_minutes' => 5,
                    'published_at' => null,
                    'image' => null,
                    'excerpt_en' => 'Learn about studying in Germany',
                    'excerpt_fa' => 'در مورد تحصیل در آلمان بدانید',
                    'content_en' => 'Full article content about studying in Germany...',
                    'content_fa' => 'محتوای کامل مقاله در مورد تحصیل در آلمان...',
                    'seo_title_en' => 'Study in Germany',
                    'seo_title_fa' => 'تحصیل در آلمان',
                    'seo_description_en' => 'Guide to studying in Germany',
                    'seo_description_fa' => 'راهنمای تحصیل در آلمان',
                ],
                [
                    'id' => 2,
                    'title_en' => 'Canada Visa Guide',
                    'title_fa' => 'راهنمای ویزای کانادا',
                    'slug' => 'canada-visa-guide',
                    'published' => true,
                    'sort_order' => 2,
                    'status' => 'published',
                    'featured' => false,
                    'category_id' => 2,
                    'category_name_en' => 'Visa',
                    'category_name_fa' => 'ویزا',
                    'category_slug' => 'visa',
                    'author' => null,
                    'reading_minutes' => 8,
                    'published_at' => null,
                    'image' => null,
                    'excerpt_en' => 'Complete guide to Canadian visa application',
                    'excerpt_fa' => 'راهنمای کامل درخواست ویزای کانادا',
                    'content_en' => 'Full content about Canada visa application...',
                    'content_fa' => 'محتوای کامل در مورد درخواست ویزای کانادا...',
                    'seo_title_en' => 'Canada Visa Guide',
                    'seo_title_fa' => 'راهنمای ویزای کانادا',
                    'seo_description_en' => 'How to apply for Canadian visa',
                    'seo_description_fa' => 'چگونه برای ویزای کانادا درخواست دهید',
                ],
            ];
        } elseif ($resource === 'packages') {
            return [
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
                    'published' => true,
                    'sort_order' => 1,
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
                    'published' => true,
                    'sort_order' => 2,
                ],
            ];
        } elseif ($resource === 'legal') {
            return [
                [
                    'id' => 1,
                    'slug' => 'privacy-policy',
                    'title_en' => 'Privacy Policy',
                    'title_fa' => 'سیاست حفظ حریم خصوصی',
                    'content_en' => 'We respect your privacy and protect your personal data.',
                    'content_fa' => 'ما حریم خصوصی شما را محترم می‌شماریم و از داده‌های شخصی شما محافظت می‌کنیم.',
                    'published' => true,
                    'sort_order' => 1,
                ],
                [
                    'id' => 2,
                    'slug' => 'terms-of-service',
                    'title_en' => 'Terms of Service',
                    'title_fa' => 'قوانین استفاده',
                    'content_en' => 'By using our services, you agree to our terms and conditions.',
                    'content_fa' => 'با استفاده از خدمات ما، با قوانین و شرایط ما موافقت می‌کنید.',
                    'published' => true,
                    'sort_order' => 2,
                ],
            ];
        }
        return [];
    }
}
