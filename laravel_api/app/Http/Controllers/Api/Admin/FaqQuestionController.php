<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\FaqQuestion;
use Illuminate\Http\Request;

class FaqQuestionController extends Controller
{
    public function index()
    {
        // Return only main questions (not replies) with their replies
        return response()->json(['items' => FaqQuestion::where('is_answer', false)->with('replies')->orderBy('created_at', 'desc')->get()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'question' => 'required|string',
            'answer' => 'nullable|string',
            'published' => 'boolean',
            'parent_id' => 'nullable|exists:faq_questions,id',
            'is_answer' => 'boolean',
            'category' => 'nullable|string|in:general,study,student-visa,work-visa,immigration,pricing,payments',
        ]);

        $question = FaqQuestion::create($validated);
        return response()->json(['item' => $question], 201);
    }

    public function show($id)
    {
        return response()->json(['item' => FaqQuestion::with('replies')->findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $question = FaqQuestion::findOrFail($id);
        $question->update($request->all());
        return response()->json(['item' => $question]);
    }

    public function destroy($id)
    {
        FaqQuestion::findOrFail($id)->delete();
        return response()->json(['ok' => true]);
    }
}
