<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\ProfileSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProfileController extends Controller
{
    public function index()
    {
        $profile = ProfileSetting::first();
        $unreadMessagesCount = ContactMessage::where('is_read', false)->count();

        return view('admin.profile', compact('profile', 'unreadMessagesCount'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'hero_bio' => 'nullable|string',
            'about_description' => 'nullable|string',
            'about_highlight' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'github_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'youtube_url' => 'nullable|url|max:255',
            'footer_quote' => 'nullable|string',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'resume' => 'nullable|file|mimes:pdf|max:10240',
            'reset_avatar' => 'nullable|boolean',
        ]);

        $profile = ProfileSetting::first();

        // Handle Avatar Upload / Reset
        if ($request->hasFile('avatar')) {
            if ($profile && $profile->avatar_path && str_starts_with($profile->avatar_path, 'avatars/')) {
                Storage::disk('public')->delete($profile->avatar_path);
            }
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar_path'] = $avatarPath;
        } elseif ($request->boolean('reset_avatar')) {
            if ($profile && $profile->avatar_path && str_starts_with($profile->avatar_path, 'avatars/')) {
                Storage::disk('public')->delete($profile->avatar_path);
            }
            $validated['avatar_path'] = 'assets/images/hero-person-clean.png';
        }

        // Handle Resume Upload
        if ($request->hasFile('resume')) {
            if ($profile && $profile->resume_path && str_starts_with($profile->resume_path, 'resumes/')) {
                Storage::disk('public')->delete($profile->resume_path);
            }
            $resumePath = $request->file('resume')->store('resumes', 'public');
            $validated['resume_path'] = $resumePath;
        }

        // Remove non-column inputs from validated data
        unset($validated['avatar'], $validated['resume'], $validated['reset_avatar']);

        if ($profile) {
            $profile->update($validated);
        } else {
            $profile = ProfileSetting::create($validated);
        }

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Profil & Hero berhasil diperbarui!',
                'avatar_url' => $profile->avatar_url,
                'full_name' => $profile->full_name,
                'title' => $profile->title,
            ]);
        }

        return back()->with('success', 'Profil & Hero berhasil diperbarui!');
    }
}
