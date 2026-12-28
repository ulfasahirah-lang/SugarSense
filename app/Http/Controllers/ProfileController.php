<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function setup()
    {
        return view('profile.setup', ['user' => auth()->user()]);
    }

    public function saveSetup(Request $request)
    {
        $data = $request->validate([
            'weight'         => ['required', 'numeric', 'min:20', 'max:300'],
            'height'         => ['required', 'numeric', 'min:100', 'max:250'],
            'age'            => ['required', 'integer', 'min:1', 'max:120'],
            'gender'         => ['required', 'in:male,female'],
            'activity_level' => ['required', 'in:sedentary,light,moderate,active,very_active'],
        ]);

        $user = auth()->user();
        $user->fill($data);
        $user->daily_sugar_limit = $user->calculateDailySugarLimit();
        $user->save();

        return redirect()->route('dashboard')->with('success', 'Profil berhasil disimpan! Batas gula harian kamu: ' . $user->daily_sugar_limit . 'g');
    }

    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'weight'         => ['required', 'numeric', 'min:20', 'max:300'],
            'height'         => ['required', 'numeric', 'min:100', 'max:250'],
            'age'            => ['required', 'integer', 'min:1', 'max:120'],
            'gender'         => ['required', 'in:male,female'],
            'activity_level' => ['required', 'in:sedentary,light,moderate,active,very_active'],
        ]);

        $user = auth()->user();
        $user->fill($data);
        $user->daily_sugar_limit = $user->calculateDailySugarLimit();
        $user->save();

        return back()->with('success', 'Profil diperbarui! Batas gula harian baru: ' . $user->daily_sugar_limit . 'g');
    }
}
