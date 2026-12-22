<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index()
    {
        return response()->json(['items' => Consultation::with(['service', 'destination'])->orderBy('created_at', 'desc')->get()]);
    }

    public function show($id)
    {
        $consultation = Consultation::with(['service', 'destination'])->findOrFail($id);
        return response()->json([
            'consultation' => $consultation,
            'notes' => [],
            'payments' => [],
        ]);
    }

    public function update(Request $request, $id)
    {
        $consultation = Consultation::findOrFail($id);
        $validated = $request->validate([
            'status' => 'required|in:pending,under_review,contacted,in_progress,approved,rejected,completed',
        ]);
        $consultation->update($validated);
        return response()->json(['ok' => true, 'status' => $consultation->status]);
    }

    public function destroy($id)
    {
        Consultation::findOrFail($id)->delete();
        return response()->json(['ok' => true]);
    }
}
