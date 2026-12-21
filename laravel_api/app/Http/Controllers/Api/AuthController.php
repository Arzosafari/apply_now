<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AdminSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $admin = Admin::where('email', $validated['email'])->first();

        if (!$admin || !Hash::check($validated['password'], $admin->password)) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        if (!$admin->is_active) {
            return response()->json(['error' => 'Account is inactive'], 403);
        }

        // Create session
        $token = Str::random(64);
        $csrfToken = Str::random(64);

        AdminSession::create([
            'token_hash' => hash('sha256', $token),
            'admin_id' => $admin->id,
            'csrf_token' => $csrfToken,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'expires_at' => now()->addHours(24),
        ]);

        $admin->update(['last_login_at' => now()]);

        return response()->json([
            'admin' => [
                'id' => $admin->id,
                'email' => $admin->email,
                'name' => trim($admin->first_name . ' ' . $admin->last_name),
                'first_name' => $admin->first_name,
                'last_name' => $admin->last_name,
                'role' => $admin->role,
            ],
            'token' => $token,
            'csrfToken' => $csrfToken,
            'expiresAt' => now()->addHours(24)->toISOString(),
        ]);
    }

    public function logout(Request $request)
    {
        $token = $request->bearerToken();
        if ($token) {
            AdminSession::where('token_hash', hash('sha256', $token))->delete();
        }

        return response()->json(['ok' => true]);
    }

    public function me(Request $request)
    {
        $token = $request->bearerToken();
        if (!$token) {
            return response()->json(['admin' => null]);
        }

        $session = AdminSession::where('token_hash', hash('sha256', $token))
            ->where('expires_at', '>', now())
            ->first();

        if (!$session) {
            return response()->json(['admin' => null]);
        }

        $admin = \App\Models\Admin::find($session->admin_id);
        if (!$admin) {
            return response()->json(['admin' => null]);
        }

        return response()->json([
            'admin' => [
                'id' => $admin->id,
                'email' => $admin->email,
                'name' => trim($admin->first_name . ' ' . $admin->last_name),
                'first_name' => $admin->first_name,
                'last_name' => $admin->last_name,
                'role' => $admin->role,
            ],
            'csrfToken' => $session->csrf_token,
            'expiresAt' => $session->expires_at->toISOString(),
        ]);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpeg,png,jpg,gif,mp4,webm,ogg|max:51200', // 50MB max for videos
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '_' . uniqid() . '.' . $extension;
            
            // Store in appropriate folder
            if (in_array($extension, ['mp4', 'webm', 'ogg'])) {
                $directory = public_path('storage/videos');
                if (!file_exists($directory)) {
                    mkdir($directory, 0755, true);
                }
                $file->move($directory, $filename);
                $url = '/storage/videos/' . $filename;
            } else {
                $directory = public_path('storage/uploads');
                if (!file_exists($directory)) {
                    mkdir($directory, 0755, true);
                }
                $file->move($directory, $filename);
                $url = '/storage/uploads/' . $filename;
            }

            return response()->json([
                'url' => $url,
            ]);
        }

        return response()->json(['error' => 'No file uploaded'], 400);
    }

    public function stats()
    {
        $consultations = \App\Models\Consultation::orderBy('created_at', 'desc')->take(5)->get();
        $pending = $consultations->where('status', 'pending')->count();
        $approved = $consultations->where('status', 'approved')->count();
        $rejected = $consultations->where('status', 'rejected')->count();
        $inProgress = $consultations->where('status', 'in_progress')->count();

        $recentConsultations = $consultations->map(function ($c) {
            return [
                'id' => $c->id,
                'reference' => $c->reference,
                'full_name' => $c->full_name,
                'email' => $c->email,
                'status' => $c->status,
                'created_at' => $c->created_at->toISOString(),
                'service' => $c->service_id ? \App\Models\Service::find($c->service_id) : null,
            ];
        });

        // Sample recent activity for demo
        $recentActivity = [
            [
                'id' => 1,
                'action' => 'created',
                'entity_type' => 'consultation',
                'admin_name' => 'Admin User',
                'created_at' => now()->subMinutes(30)->toISOString(),
            ],
            [
                'id' => 2,
                'action' => 'updated',
                'entity_type' => 'service',
                'admin_name' => 'Admin User',
                'created_at' => now()->subHours(2)->toISOString(),
            ],
        ];

        return response()->json([
            'consultations' => [
                'total' => \App\Models\Consultation::count(),
                'pending' => \App\Models\Consultation::where('status', 'pending')->count(),
                'approved' => \App\Models\Consultation::where('status', 'approved')->count(),
                'rejected' => \App\Models\Consultation::where('status', 'rejected')->count(),
                'inProgress' => \App\Models\Consultation::where('status', 'in_progress')->count(),
            ],
            'recentConsultations' => $recentConsultations,
            'recentActivity' => $recentActivity,
            'content' => [
                'articlesPublished' => 0, // Not implemented yet
                'services' => \App\Models\Service::count(),
                'destinations' => \App\Models\Destination::count(),
                'experts' => \App\Models\Expert::count(),
                'testimonials' => \App\Models\Testimonial::count(),
                'studyPrograms' => \App\Models\StudyProgram::count(),
            ],
            'payments' => [
                'successfulAmountMinor' => 0,
                'currency' => 'USD',
            ],
        ]);
    }

    public function payments()
    {
        return response()->json(['items' => [], 'total' => 0]);
    }

    public function settings()
    {
        return response()->json([
            'settings' => [],
            'legal' => [],
        ]);
    }

    public function updateSettings(Request $request)
    {
        return response()->json(['ok' => true]);
    }
}
