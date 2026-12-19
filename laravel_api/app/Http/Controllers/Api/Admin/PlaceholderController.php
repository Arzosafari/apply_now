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
                ['id' => 1, 'name_en' => 'Education', 'name_fa' => 'آموزش', 'slug' => 'education', 'sort_order' => 1],
                ['id' => 2, 'name_en' => 'Visa', 'name_fa' => 'ویزا', 'slug' => 'visa', 'sort_order' => 2],
                ['id' => 3, 'name_en' => 'Immigration', 'name_fa' => 'مهاجرت', 'slug' => 'immigration', 'sort_order' => 3],
            ];
        } elseif ($resource === 'faqs') {
            return [
                ['id' => 1, 'question_en' => 'How do I apply?', 'question_fa' => 'چگونه درخواست دهم؟', 'answer_en' => 'Fill out the form.', 'answer_fa' => 'فرم را پر کنید.', 'sort_order' => 1],
                ['id' => 2, 'question_en' => 'What documents do I need?', 'question_fa' => 'چه مدارکی نیاز دارم؟', 'answer_en' => 'Passport and visa.', 'answer_fa' => 'پاسپورت و ویزا.', 'sort_order' => 2],
            ];
        } elseif ($resource === 'articles') {
            return [
                ['id' => 1, 'title_en' => 'Study in Germany', 'title_fa' => 'تحصیل در آلمان', 'slug' => 'study-germany', 'published' => true, 'sort_order' => 1],
                ['id' => 2, 'title_en' => 'Canada Visa Guide', 'title_fa' => 'راهنمای ویزای کانادا', 'slug' => 'canada-visa-guide', 'published' => true, 'sort_order' => 2],
            ];
        } elseif ($resource === 'packages') {
            return [
                ['id' => 1, 'name_en' => 'Basic Package', 'name_fa' => 'پکیج پایه', 'price' => 500, 'currency' => 'USD', 'published' => true, 'sort_order' => 1],
                ['id' => 2, 'name_en' => 'Premium Package', 'name_fa' => 'پکیج پریمیوم', 'price' => 1000, 'currency' => 'USD', 'published' => true, 'sort_order' => 2],
            ];
        } elseif ($resource === 'legal') {
            return [
                ['id' => 1, 'slug' => 'privacy-policy', 'title_en' => 'Privacy Policy', 'title_fa' => 'سیاست حفظ حریم خصوصی', 'published' => true],
                ['id' => 2, 'slug' => 'terms-of-service', 'title_en' => 'Terms of Service', 'title_fa' => 'قوانین استفاده', 'published' => true],
            ];
        }
        return [];
    }
}
