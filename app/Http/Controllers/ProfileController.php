<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfilePhotoRequest;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user()->load(['profile', 'skills', 'portfolios', 'majors']);
        $primaryMajor = $user->primaryMajor();

        return view('profile.edit', compact('user', 'primaryMajor'));
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $profileData = collect($data)->only(['minat', 'keahlian', 'gaya_belajar', 'tujuan_karier', 'bio'])->all();

        if ($request->hasFile('foto')) {
            $old = $user->profile?->foto;
            if ($old) {
                Storage::disk('public')->delete($old);
            }
            $profileData['foto'] = $request->file('foto')->store('profiles', 'public');
        }

        $user->update(collect($data)->only([
            'name', 'email', 'nisn', 'no_telepon', 'sekolah', 'kelas', 'tahun_masuk',
        ])->all());

        $user->profile()->updateOrCreate(['user_id' => $user->id], $profileData);

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePhoto(UpdateProfilePhotoRequest $request): RedirectResponse
    {
        $user = $request->user();
        $profile = $user->profile()->firstOrCreate(['user_id' => $user->id]);

        if ($profile->foto) {
            Storage::disk('public')->delete($profile->foto);
        }

        $profile->update([
            'foto' => $request->file('foto')->store('profiles', 'public'),
        ]);

        return redirect()->route('profile.edit')->with('success', 'Foto profil berhasil diperbarui.');
    }
}
