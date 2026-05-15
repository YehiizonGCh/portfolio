<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit(Profile $profile)
    {
        // Si no existe un perfil, creamos uno vacío
        $profile = Profile::firstOrCreate(['id' => 1]);
        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request, Profile $profile)
    {
        $validated = $request->validate([
        'name'      => 'required|string|max:255',
        'title'     => 'required|string|max:255',
        'bio'       => 'required|string',
        'email'     => 'required|email',
        'github'    => 'nullable|url',
        'linkedin'  => 'nullable|url',
        'photo'     => 'nullable|image|max:2048',
        'cv'        => 'nullable|mimes:pdf|max:5120',
        'facebook'  => 'nullable|url',
        'instagram' => 'nullable|url',
        'whatsapp'  => 'nullable|string|max:20',
    ]);

        // Subir foto si se envió
        if ($request->hasFile('photo')) {
            if ($profile->photo) Storage::delete($profile->photo);
            $validated['photo'] = $request->file('photo')->store('profile', 'public');
        }

        // Subir CV si se envió
        if ($request->hasFile('cv')) {
            if ($profile->cv) Storage::delete($profile->cv);
            $validated['cv'] = $request->file('cv')->store('cv', 'public');
        }

        $profile->update($validated);

        return redirect()->route('admin.profile.edit', $profile)
                         ->with('success', 'Perfil actualizado correctamente.');
    }
    public function downloadCV()
    {
        $profile        = Profile::firstOrFail();
        $experiences    = \App\Models\Experience::orderBy('order')->get();
        $educations     = \App\Models\Education::orderBy('order')->get();
        $skills         = \App\Models\Skill::orderBy('category')->orderBy('order')->get();
        $certifications = \App\Models\Certification::orderBy('order')->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.cv', compact(
           'profile', 'experiences', 'educations', 'skills', 'certifications'
        ));

        $pdf->setPaper('A4', 'portrait');

        return $pdf->download($profile->name . '-CV.pdf');
    }
}