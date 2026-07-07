<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\EmployeeProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */

    public function updateEmployeeProfile(Request $request): RedirectResponse
{
    $request->validate([
        'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'cv' => 'nullable|mimes:pdf|max:5120',
        'bio' => 'nullable|string|max:1000',
    ]);

    $profile = EmployeeProfile::firstOrCreate([
        'user_id' => Auth::id(),
    ]);

    $changed = false;

    // Upload photo
    if ($request->hasFile('photo')) {
        $profile->photo_path = $request->file('photo')->store('photos', 'public');
        $changed = true;
    }

    // Upload CV
    if ($request->hasFile('cv')) {
        $profile->cv_path = $request->file('cv')->store('cvs', 'public');
        $changed = true;
    }

    // Update bio only if changed
    if ($profile->bio !== $request->bio) {
        $profile->bio = $request->bio;
        $changed = true;
    }

    if ($changed) {
        $profile->save();

        return Redirect::route('profile.edit')
            ->with('status', 'employee-profile-updated');
    }

    return Redirect::route('profile.edit')
        ->with('status', 'nothing-changed');
}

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
