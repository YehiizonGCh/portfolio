<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CertificationController extends Controller
{
    public function index()
    {
        $certifications = Certification::orderBy('order')->get();
        return view('admin.certifications.index', compact('certifications'));
    }

    public function create()
    {
        return view('admin.certifications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'issuer'     => 'required|string|max:255',
            'year'       => 'required|string|max:4',
            'image'      => 'nullable|image|max:2048',
            'verify_url' => 'nullable|url',
            'order'      => 'integer',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('certifications', 'public');
        }

        Certification::create($validated);

        return redirect()->route('admin.certifications.index')
                         ->with('success', 'Certificación creada correctamente.');
    }

    public function edit(Certification $certification)
    {
        return view('admin.certifications.edit', compact('certification'));
    }

    public function update(Request $request, Certification $certification)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'issuer'     => 'required|string|max:255',
            'year'       => 'required|string|max:4',
            'image'      => 'nullable|image|max:2048',
            'verify_url' => 'nullable|url',
            'order'      => 'integer',
        ]);

        if ($request->hasFile('image')) {
            if ($certification->image) Storage::delete($certification->image);
            $validated['image'] = $request->file('image')->store('certifications', 'public');
        }

        $certification->update($validated);

        return redirect()->route('admin.certifications.index')
                         ->with('success', 'Certificación actualizada correctamente.');
    }

    public function destroy(Certification $certification)
    {
        if ($certification->image) Storage::delete($certification->image);
        $certification->delete();
        return redirect()->route('admin.certifications.index')
                         ->with('success', 'Certificación eliminada.');
    }
}