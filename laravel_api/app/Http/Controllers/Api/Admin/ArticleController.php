<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        return response()->json(['items' => Article::orderBy('published_at', 'desc')->orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'slug' => 'required|string|unique:articles,slug',
                'title_en' => 'required|string|max:255',
                'title_fa' => 'required|string|max:255',
                'excerpt_en' => 'required|string',
                'excerpt_fa' => 'required|string',
                'content_en' => 'required|string',
                'content_fa' => 'required|string',
                'image' => 'nullable|string',
                'published' => 'boolean',
                'status' => 'string',
                'featured' => 'boolean',
                'category_id' => 'nullable|integer',
                'category_name_en' => 'nullable|string',
                'category_name_fa' => 'nullable|string',
                'category_slug' => 'nullable|string',
                'author' => 'nullable|string',
                'reading_minutes' => 'integer',
                'published_at' => 'nullable|date',
                'seo_title_en' => 'nullable|string',
                'seo_title_fa' => 'nullable|string',
                'seo_description_en' => 'nullable|string',
                'seo_description_fa' => 'nullable|string',
            ]);

            $article = Article::create($validated);
            return response()->json(['item' => $article], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    public function show($id)
    {
        return response()->json(['item' => Article::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'slug' => 'required|string|unique:articles,slug,' . $id,
            'title_en' => 'required|string|max:255',
            'title_fa' => 'required|string|max:255',
            'excerpt_en' => 'required|string',
            'excerpt_fa' => 'required|string',
            'content_en' => 'required|string',
            'content_fa' => 'required|string',
            'image' => 'nullable|string',
            'published' => 'boolean',
            'status' => 'string',
            'featured' => 'boolean',
            'category_id' => 'nullable|integer',
            'category_name_en' => 'nullable|string',
            'category_name_fa' => 'nullable|string',
            'category_slug' => 'nullable|string',
            'author' => 'nullable|string',
            'reading_minutes' => 'integer',
            'published_at' => 'nullable|date',
            'seo_title_en' => 'nullable|string',
            'seo_title_fa' => 'nullable|string',
            'seo_description_en' => 'nullable|string',
            'seo_description_fa' => 'nullable|string',
        ]);

        $article = Article::findOrFail($id);
        $article->update($validated);
        return response()->json(['item' => $article]);
    }

    public function destroy($id)
    {
        Article::findOrFail($id)->delete();
        return response()->json(['ok' => true]);
    }
}
