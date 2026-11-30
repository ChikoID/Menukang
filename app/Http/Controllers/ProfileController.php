<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Models\District;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('profile.edit', [
            'user' => $user,
            'districts' => District::query()->orderBy('name')->get(['id', 'name']),
            'photoUrl' => $user->photo ? Storage::disk('public')->url($user->photo) : null,
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $userData = $request->safe()->only(['name', 'email', 'phone', 'address', 'district_id', 'latitude', 'longitude']);
        $oldPhotoPath = $user->photo;
        $newPhotoPath = null;

        if ($request->hasFile('photo')) {
            $newPhotoPath = $request->file('photo')->store('photos', 'public');

            if ($newPhotoPath === false) {
                throw new RuntimeException('Foto profil gagal disimpan.');
            }

            $userData['photo'] = $newPhotoPath;
        }

        $user->update($userData);

        if ($newPhotoPath !== null && $oldPhotoPath !== null) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }
}
