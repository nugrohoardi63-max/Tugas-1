<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('profile');
        $profile = $user->profile;

        return view('profile.index', compact('user', 'profile'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'age' => 'required|integer|min:1|max:150',
            'bio' => 'required|string|max:2000',
        ], [
            'age.required' => 'Umur wajib diisi.',
            'age.integer'  => 'Umur harus berupa angka.',
            'age.min'      => 'Umur minimal 1 tahun.',
            'age.max'      => 'Umur maksimal 150 tahun.',
            'bio.required' => 'Biodata wajib diisi.',
        ]);

        Profile::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'age' => $validated['age'],
                'bio' => $validated['bio'],
            ]
        );

        return redirect()
            ->route('profile.index')
            ->with('success', 'Profil berhasil dibuat.');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'age' => 'required|integer|min:1|max:150',
            'bio' => 'required|string|max:2000',
        ], [
            'age.required' => 'Umur wajib diisi.',
            'age.integer'  => 'Umur harus berupa angka.',
            'age.min'      => 'Umur minimal 1 tahun.',
            'age.max'      => 'Umur maksimal 150 tahun.',
            'bio.required' => 'Biodata wajib diisi.',
        ]);

        Profile::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'age' => $validated['age'],
                'bio' => $validated['bio'],
            ]
        );

        return redirect()
            ->route('profile.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
