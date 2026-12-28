<?php

namespace App\Http\Controllers;

use App\Enums\Language;
use App\Enums\Theme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Show the logged-in user's profile page.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        $bookingCounts = $user->bookings()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('profile.edit', [
            'user' => $user,
            'bookingCounts' => $bookingCounts,
            'active' => 'profile',
        ]);
    }

    /**
     * Update the user's name. The email is the UPSI identity and is not editable.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $request->user()->update(['name' => $validated['name']]);

        return redirect()->route('profile.edit')
            ->with('profile_status', __('Your profile has been updated.'));
    }

    /**
     * Change the user's password after checking the current one.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('password', [
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', 'different:current_password', Password::min(8)],
        ], [
            'current_password.current_password' => __('Your current password is incorrect.'),
            'password.different' => __('Your new password must be different from your current password.'),
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('profile.edit')
            ->with('password_status', __('Your password has been changed.'));
    }

    /**
     * Upload a new profile photo, replacing the old one.
     */
    public function updatePhoto(Request $request): RedirectResponse
    {
        $request->validateWithBag('photo', [
            'avatar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'avatar.required' => __('Please choose a photo to upload.'),
            'avatar.image' => __('The profile photo must be an image.'),
            'avatar.max' => __('The profile photo may not be larger than 2 MB.'),
        ]);

        $user = $request->user();
        $this->deleteAvatar($user->avatar);

        $user->update(['avatar' => $request->file('avatar')->store('avatars', 'public')]);

        return redirect()->route('profile.edit')
            ->with('photo_status', __('Your profile photo has been updated.'));
    }

    /**
     * Remove the profile photo and go back to showing the first letter of the name.
     */
    public function destroyPhoto(Request $request): RedirectResponse
    {
        $user = $request->user();
        $this->deleteAvatar($user->avatar);

        $user->update(['avatar' => null]);

        return redirect()->route('profile.edit')
            ->with('photo_status', __('Your profile photo has been removed.'));
    }

    /**
     * Save the light or dark display setting.
     */
    public function updateTheme(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'theme' => ['required', Rule::enum(Theme::class)],
        ]);

        $request->user()->update(['theme' => $validated['theme']]);

        return redirect()->route('profile.edit')
            ->with('theme_status', __(':mode is now on.', ['mode' => __(Theme::from($validated['theme'])->label())]));
    }

    /**
     * Save the language the pages are shown in (English or Malay).
     */
    public function updateLanguage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'language' => ['required', Rule::enum(Language::class)],
        ]);

        $language = Language::from($validated['language']);

        $request->user()->update(['language' => $language]);

        // Say it in the language just chosen
        app()->setLocale($language->value);

        return redirect()->route('profile.edit')
            ->with('language_status', __('The pages are now in :language.', ['language' => $language->label()]));
    }

    private function deleteAvatar(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
