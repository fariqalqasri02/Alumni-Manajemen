<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $request->user()->loadMissing('profile');

        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $request->user()->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nim' => $validated['nim'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'user_type' => 'alumni',
        ]);

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();
        $request->user()->profile()->updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                'address' => $validated['address'] ?? null,
                'graduation_year' => $validated['graduation_year'] ?? null,
                'study_program' => $validated['study_program'] ?? null,
                'education_history' => $validated['education_history'] ?? null,
                'skills' => $validated['skills'] ?? null,
                'work_experience' => $validated['work_experience'] ?? null,
                'current_company' => $validated['current_company'] ?? null,
                'current_position' => $validated['current_position'] ?? null,
                'linkedin_url' => $validated['linkedin_url'] ?? null,
            ]
        );

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Update user avatar (file upload or camera snapshot).
     */
    public function updateAvatar(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'avatar_camera' => ['nullable', 'string'],
        ]);

        $user = $request->user();

        // 1. If file uploaded from gallery
        if ($request->hasFile('avatar_file')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar_file')->store('avatars', 'public');
            $user->avatar = $path;
            $user->save();
        }
        // 2. If camera snapshot sent as base64
        elseif ($cameraData = $request->input('avatar_camera')) {
            if (preg_match('/^data:image\/(\w+);base64,/', $cameraData, $type)) {
                $data = substr($cameraData, strpos($cameraData, ',') + 1);
                $type = strtolower($type[1]);
                $data = base64_decode($data);

                if ($data !== false) {
                    if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                        Storage::disk('public')->delete($user->avatar);
                    }
                    $filename = 'avatars/' . uniqid('camera_', true) . '.' . ($type === 'jpeg' ? 'jpg' : $type);
                    Storage::disk('public')->put($filename, $data);
                    $user->avatar = $filename;
                    $user->save();
                }
            }
        }

        return Redirect::route('profile.edit')->with('status', 'avatar-updated');
    }

    /**
     * Remove user avatar.
     */
    public function destroyAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }
        $user->avatar = null;
        $user->save();

        return Redirect::route('profile.edit')->with('status', 'avatar-deleted');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
