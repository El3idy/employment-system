<?php

namespace App\Http\Controllers;

use App\Models\EmployerProfile;
use Illuminate\Http\Request;

class EmployerProfileController extends Controller
{
    // Show the Company Profile form
    public function edit()
    {
        $profile = EmployerProfile::firstOrNew(['user_id' => auth()->id()]);

        return view('employer.profile', compact('profile'));
    }

    // Save the Company Profile
    public function update(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'about'        => 'nullable|string',
            'logo'         => 'nullable|image|max:2048', // 2MB max
        ]);

        $profile = EmployerProfile::firstOrNew(['user_id' => auth()->id()]);
        $profile->company_name = $validated['company_name'];
        $profile->about = $validated['about'] ?? null;

        if ($request->hasFile('logo')) {
            $profile->logo_path = $request->file('logo')->store('logos', 'public');
        }

        $profile->user_id = auth()->id();
        $profile->save();

        return back()->with('success', 'Company profile updated successfully.');
    }
}
