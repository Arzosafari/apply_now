<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function index()
    {
        return response()->json(['items' => ContactMessage::orderBy('created_at', 'desc')->get()]);
    }

    public function show($id)
    {
        return response()->json(['item' => ContactMessage::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $message = ContactMessage::findOrFail($id);
        $validated = $request->validate([
            'status' => 'required|in:new,read,replied,archived',
        ]);
        $message->update($validated);
        return response()->json(['ok' => true]);
    }

    public function destroy($id)
    {
        ContactMessage::findOrFail($id)->delete();
        return response()->json(['ok' => true]);
    }
}
