<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LegalPage;

class LegalController extends Controller
{
    public function index()
    {
        $legalPages = LegalPage::all();
        return response()->json([
            'settings' => [],
            'legal' => $legalPages,
        ]);
    }

    public function update(Request $request, $slug)
    {
        $validated = $request->validate([
            'title_en' => 'required|string',
            'title_fa' => 'required|string',
            'body_en' => 'required|string',
            'body_fa' => 'required|string',
        ]);

        $legalPage = LegalPage::where('slug', $slug)->firstOrFail();
        $legalPage->update($validated);

        return response()->json(['ok' => true]);
    }
}
