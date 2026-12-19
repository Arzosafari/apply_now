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
        $resource = 'items';
        if (strpos($uri, '/categories') !== false) {
            $resource = 'categories';
        } elseif (strpos($uri, '/faqs') !== false) {
            $resource = 'faqs';
        } elseif (strpos($uri, '/articles') !== false) {
            $resource = 'articles';
        } elseif (strpos($uri, '/packages') !== false) {
            $resource = 'packages';
        } elseif (strpos($uri, '/legal') !== false) {
            $resource = 'legal';
        }

        // Sample data for demo purposes
        $sampleItems = [];
        if ($resource === 'categories') {
            $sampleItems = [
                ['id' => 1, 'name_en' => 'Education', 'name_fa' => 'آموزش', 'slug' => 'education', 'sort_order' => 1],
                ['id' => 2, 'name_en' => 'Visa', 'name_fa' => 'ویزا', 'slug' => 'visa', 'sort_order' => 2],
                ['id' => 3, 'name_en' => 'Immigration', 'name_fa' => 'مهاجرت', 'slug' => 'immigration', 'sort_order' => 3],
            ];
        } elseif ($resource === 'faqs') {
            $sampleItems = [
                ['id' => 1, 'question_en' => 'How do I apply?', 'question_fa' => 'چگونه درخواست دهم؟', 'answer_en' => 'Fill out the form.', 'answer_fa' => 'فرم را پر کنید.', 'sort_order' => 1],
                ['id' => 2, 'question_en' => 'What documents do I need?', 'question_fa' => 'چه مدارکی نیاز دارم؟', 'answer_en' => 'Passport and visa.', 'answer_fa' => 'پاسپورت و ویزا.', 'sort_order' => 2],
            ];
        } elseif ($resource === 'articles') {
            $sampleItems = [
                ['id' => 1, 'title_en' => 'Study in Germany', 'title_fa' => 'تحصیل در آلمان', 'slug' => 'study-germany', 'published' => true, 'sort_order' => 1],
                ['id' => 2, 'title_en' => 'Canada Visa Guide', 'title_fa' => 'راهنمای ویزای کانادا', 'slug' => 'canada-visa-guide', 'published' => true, 'sort_order' => 2],
            ];
        } elseif ($resource === 'packages') {
            $sampleItems = [
                ['id' => 1, 'name_en' => 'Basic Package', 'name_fa' => 'پکیج پایه', 'price' => 500, 'currency' => 'USD', 'published' => true, 'sort_order' => 1],
                ['id' => 2, 'name_en' => 'Premium Package', 'name_fa' => 'پکیج پریمیوم', 'price' => 1000, 'currency' => 'USD', 'published' => true, 'sort_order' => 2],
            ];
        } elseif ($resource === 'legal') {
            $sampleItems = [
                ['id' => 1, 'slug' => 'privacy-policy', 'title_en' => 'Privacy Policy', 'title_fa' => 'سیاست حفظ حریم خصوصی', 'published' => true],
                ['id' => 2, 'slug' => 'terms-of-service', 'title_en' => 'Terms of Service', 'title_fa' => 'قوانین استفاده', 'published' => true],
            ];
        }

        return response()->json([
            'items' => $sampleItems,
            'total' => count($sampleItems),
            'page' => (int) $page,
            'pageSize' => (int) $pageSize,
        ]);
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
