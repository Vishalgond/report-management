<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): Response
    {
        $user = User::bootMeta(true)->find($request->user()->id);
        return Inertia::render('Profile/Edit', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
            'user' => $user,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->validated();
        // $request->user()->fill($request->validated());

        // if ($request->user()->isDirty('email')) {
        //     $request->user()->email_verified_at = null;
        // }

        if ($request->hasFile('profile')) {
            $avatar_url  = $request->file('profile')->store('profiles', 'public');
            $request->user()->avatar_url = $avatar_url;
        }


        $request->user()->name = $request->name;

        $request->user()->setBulkMeta([
            'country_id' => $request->country,
            'state_id' => $request->state,
            'city_id' => $request->city,
            'country_name' => $request->country ? getCountryName($request->country) : null,
            'state_name' => $request->state ? getStateName($request->state) : null,
            'city_name' => $request->city ? getCityName($request->city) : null,
            'phone' => $request->phone,
            'details' => $request->details,
            'address' => $request->address,
        ]);

        $request->user()->save();

        return returnRedirect('success', 'Profile updated successfully');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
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
