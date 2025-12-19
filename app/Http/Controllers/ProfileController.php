<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ProfileController extends Controller
{
    public function profile()
    {
        $profile = Auth::user()->profile()->first();
        return view('profile', compact('profile'));
    }

    public function getProfileApi()
    {
        $profile = Auth::user()->profile()->first();
        if (!$profile) {
            return response()->json(['success' => false, 'message' => 'Profile not found'], 404);
        }
        return response()->json(['success' => true, 'data' => $profile]);
    }

    public function update(Request $request)
    {
        try {
            $request->validate([
                'nama' => 'required|string|max:255',
                'tanggal_lahir' => 'required|date_format:d/m/Y',
                'no_ktp' => 'required|string|max:20|unique:user_profiles,no_ktp,' . Auth::id() . ',user_id',
                'no_telepon' => 'required|string|max:20',
                'npwp' => 'required|string|max:255|unique:user_profiles,npwp,' . Auth::id() . ',user_id',
                'alamat' => 'required|string',
                'nama_ibu' => 'required|string|max:255',
                'jenis_kelamin' => 'required|string|in:laki-laki,perempuan',
            ]);

            $profile = Profile::where('user_id', Auth::id())->first();

            $isNewProfile = false;
            if (!$profile) {
                $profile = new Profile();
                $profile->user_id = Auth::id();
                $isNewProfile = true;
            }

            $profile->fill($request->except('tanggal_lahir'));

            if ($request->has('tanggal_lahir') && !empty($request->tanggal_lahir)) {
                $profile->tanggal_lahir = Carbon::createFromFormat('d/m/Y', $request->tanggal_lahir)->format('Y-m-d');
            } else {
                $profile->tanggal_lahir = null;
            }

            $profile->save();

            if ($isNewProfile) {
                return redirect()->back()->with('status', 'profile_created')->with('message', 'Profil berhasil disimpan!');
            } else {
                return redirect()->back()->with('status', 'profile_updated')->with('message', 'Profil berhasil diperbarui!');
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            $existingProfile = Profile::where('user_id', Auth::id())->first();
            $errorType = $existingProfile ? 'update' : 'submit';
            return redirect()->back()->withErrors($e->errors())->withInput()->with('status', 'profile_error')->with('error_type', $errorType);
        }
    }
} 