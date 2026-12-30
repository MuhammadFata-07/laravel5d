<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        $profile = $user->profile ?? $user->profile()->create();

        return view('profile.edit', compact('user', 'profile'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name' => 'required|max:100',
            'bio' => 'nullable|max:500',
            'avatar' => 'nullable|image|max:2048',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'avatar.image' => 'Foto harus berupa gambar.',
            'avatar.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user->update(['name' => $data['name']]);

        $profile = $user->profile ?? $user->profile()->create();
        $profile->bio = $data['bio'] ?? null;

        if ($request->boolean('remove_avatar') && $profile->avatar) {
            Storage::disk('local')->delete($profile->avatar);
            $profile->avatar = null;
        }

        if ($request->hasFile('avatar')) {
            if ($profile->avatar) {
                Storage::disk('local')->delete($profile->avatar);
            }
            $profile->avatar = $request->file('avatar')->store('avatars', 'local');
        }

        $profile->save();

        return redirect()->route('profile.edit')->with('success', 'Profil diperbarui.');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|min:6|confirmed',
        ], [
            'current_password.current_password' => 'Kata sandi saat ini salah.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);

        auth()->user()->update(['password' => $data['password']]);

        return redirect()->route('profile.edit')->with('success', 'Kata sandi diganti.');
    }

    public function avatar(User $user)
    {
        $path = $user->profile->avatar ?? null;
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }
}
