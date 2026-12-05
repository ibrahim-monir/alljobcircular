<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:30',
        ]);

        if ($user->role === 'employer') {
            $data += $request->validate([
                'company_name' => 'nullable|string|max:160',
                'company_website' => 'nullable|url|max:255',
                'company_description' => 'nullable|string|max:10000',
                'company_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);
        }

        if ($user->role === 'job_seeker') {
            $data += $request->validate([
                'education' => 'nullable|string|max:10000',
                'work_experience' => 'nullable|string|max:10000',
                'skills' => 'nullable|string|max:5000',
                'headline' => 'nullable|string|max:160',
                'location' => 'nullable|string|max:120',
                'experience_years' => 'nullable|integer|min:0|max:60',
                'availability' => ['nullable', Rule::in(User::AVAILABILITY)],
                'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);
            $data['is_profile_visible_to_employers'] = $request->boolean('is_profile_visible_to_employers');
            $data['is_profile_public'] = $request->boolean('is_profile_public');
        }

        $oldFiles = [];
        if ($request->hasFile('company_logo')) {
            $oldFiles[] = $user->company_logo_path;
            $data['company_logo_path'] = $request->file('company_logo')->store('company-logos', 'local');
            unset($data['company_logo']);
        }

        if ($request->hasFile('profile_photo')) {
            $oldFiles[] = $user->profile_photo_path;
            $data['profile_photo_path'] = $request->file('profile_photo')->store('profile-photos', 'local');
            unset($data['profile_photo']);
        }

        $emailChanged = $user->email !== $data['email'];
        $user->update($data);

        if ($emailChanged) {
            $user->forceFill(['email_verified_at' => null])->save();
            $user->sendEmailVerificationNotification();
        }

        foreach (array_filter($oldFiles) as $oldFile) {
            Storage::disk('local')->delete($oldFile);
        }

        return back()->with('success', __('Profile updated successfully.'));
    }

    public function companyLogo(User $user)
    {
        abort_unless(
            $user->role === 'employer'
                && $user->company_logo_path
                && Storage::disk('local')->exists($user->company_logo_path),
            404
        );

        return Storage::disk('local')->response($user->company_logo_path);
    }

    public function profilePhoto(Request $request, User $user)
    {
        abort_unless(
            $request->user()->id === $user->id || $request->user()->role === 'admin',
            403
        );
        abort_unless(
            $user->profile_photo_path && Storage::disk('local')->exists($user->profile_photo_path),
            404
        );

        return Storage::disk('local')->response($user->profile_photo_path);
    }
}