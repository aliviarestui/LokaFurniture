<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{

    /**
     * Show profile page
     */
    public function show(Request $request): View
    {
        return view('profile.show', [
            'user' => $request->user(),
        ]);
    }


    /**
     * Show edit profile page
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(), 
        ]);
    }


    /**
     * Update profile
     */

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        // 1. Simpan data dasar ke tabel USERS (Name, Email, Phone)
        $user->fill($request->validated());
        $user->phone = $request->phone;

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save(); // Simpan user dulu

        // 2. Simpan ALAMAT ke tabel ADDRESSES (Bukan tabel users!)
        // Ini biar nyangkut ke alamat utama
        $user->addresses()->updateOrCreate(
            ['is_default' => true], // Cari yang alamat utama, kalo gak ada otomatis bikin baru
            [
                'recipient_name' => $user->name,
                'phone'          => $request->phone,
                'address'        => $request->address,
                'province'       => $request->province,
                'city'           => $request->city,
                'district'       => $request->district,
                'village'        => $request->village,
                'is_default'     => true
            ]
        );

        return Redirect::route('profile.show')->with('success', 'Profile & Alamat berhasil diperbarui');
    }


    /**
     * Delete account
     */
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