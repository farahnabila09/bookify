<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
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
            ->with('profile_status', 'Your profile has been updated.');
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
            'current_password.current_password' => 'Your current password is incorrect.',
            'password.different' => 'Your new password must be different from your current password.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('profile.edit')
            ->with('password_status', 'Your password has been changed.');
    }
}
