<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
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
        // 2. If camera snapshot sent as base64 (strict raster image whitelist + binary check)
        elseif ($cameraData = $request->input('avatar_camera')) {
            if (! preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,([A-Za-z0-9+\/=]+)$/', $cameraData, $matches)) {
                throw ValidationException::withMessages([
                    'avatar_camera' => 'Format foto kamera tidak valid. Hanya gambar JPG, PNG, atau WebP yang diizinkan.',
                ]);
            }

            $declaredType = strtolower($matches[1]);
            $data = base64_decode($matches[2], true);

            if ($data === false || strlen($data) > 5 * 1024 * 1024) {
                throw ValidationException::withMessages([
                    'avatar_camera' => 'Data foto kamera tidak valid atau melebihi batas maksimal 5MB.',
                ]);
            }

            $imageInfo = @getimagesizefromstring($data);
            $mimeToExtension = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ];

            if (! is_array($imageInfo) || ! isset($imageInfo['mime']) || ! array_key_exists($imageInfo['mime'], $mimeToExtension)) {
                throw ValidationException::withMessages([
                    'avatar_camera' => 'File foto kamera bukan gambar yang valid.',
                ]);
            }

            $extension = $mimeToExtension[$imageInfo['mime']];
            if ($declaredType === 'png' && $extension !== 'png'
                || $declaredType === 'webp' && $extension !== 'webp'
                || in_array($declaredType, ['jpeg', 'jpg'], true) && $extension !== 'jpg') {
                // Keep canonical extension matching the verified binary MIME type
            }

            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $filename = 'avatars/' . uniqid('camera_', true) . '.' . $extension;
            Storage::disk('public')->put($filename, $data);
            $user->avatar = $filename;
            $user->save();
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
