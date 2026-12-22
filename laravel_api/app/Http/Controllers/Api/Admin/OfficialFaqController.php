<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfficialFaq;
use Illuminate\Http\Request;

class OfficialFaqController extends Controller
{
    public function index()
    {
        return response()->json(['items' => OfficialFaq::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question_en' => 'required|string|max:255',
            'question_fa' => 'required|string|max:255',
            'answer_en' => 'required|string',
            'answer_fa' => 'required|string',
            'category' => 'required|string|in:general,study,student-visa,work-visa,immigration,pricing,payments',
            'published' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $faq = OfficialFaq::create($validated);
        return response()->json(['item' => $faq], 201);
    }

    public function show($id)
    {
        return response()->json(['item' => OfficialFaq::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $faq = OfficialFaq::findOrFail($id);
        $faq->update($request->all());
        return response()->json(['item' => $faq]);
    }

    public function destroy($id)
    {
        OfficialFaq::findOrFail($id)->delete();
        return response()->json(['ok' => true]);
    }
}
