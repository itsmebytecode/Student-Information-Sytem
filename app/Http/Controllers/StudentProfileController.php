<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user()->load('profile');
        return view('profile.show', compact('user'));
    }

    public function edit(Request $request): View
    {
        $user = $request->user()->load('profile');
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'year_level'       => ['required', 'integer', 'between:1,5'],
            'program'          => ['required', 'string', 'max:100'],
            'section'          => ['required', 'string', 'max:50'],
            'address'          => ['nullable', 'string', 'max:500'],
            'contact_number'   => ['nullable', 'string', 'max:20'],
            'guardian_name'    => ['nullable', 'string', 'max:255'],
            'guardian_contact' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update(['name' => $data['name']]);

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            collect($data)->except('name')->toArray()
        );

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully.');
    }
}
