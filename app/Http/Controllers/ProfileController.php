<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
            'avatar'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user->update(['name' => $data['name']]);
        $profile = $user->profile()->firstOrCreate([]);
        $fields = collect($data)->except(['name', 'avatar'])->all();

        if ($request->hasFile('avatar')) {
            if ($profile->avatar) Storage::disk('public')->delete($profile->avatar);
            $fields['avatar'] = $request->file('avatar')->store('avatars', 'public');
        } elseif ($request->boolean('remove_avatar') && $profile->avatar) {
            Storage::disk('public')->delete($profile->avatar);
            $fields['avatar'] = null;
        }

        $profile->update($fields);

        return redirect()->route('profile.edit')->with('status', 'Profile updated.');
    }

    public function show(User $user)
    {
        $profile = $user->profile;
        return view('profile.show', compact('user', 'profile'));
    }
}
