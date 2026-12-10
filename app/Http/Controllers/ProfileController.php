<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        $profile = $user->profile()->firstOrCreate([]);
        return view('profile.edit', compact('user', 'profile'));
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'bio'      => 'nullable|string|max:1000',
            'phone'    => 'nullable|string|max:30',
            'location' => 'nullable|string|max:150',
            'birthday' => 'nullable|date|before:today',
        ]);

        $user->update(['name' => $data['name']]);
        $user->profile()->updateOrCreate([], collect($data)->except('name')->all());

        return redirect()->route('profile.edit')->with('status', 'Profile updated.');
    }

    public function show(User $user)
    {
        $profile = $user->profile;
        return view('profile.show', compact('user', 'profile'));
    }
}
