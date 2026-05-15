<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    public function index()
    {
        $experiences = Experience::orderBy('order')->get();
        return view('admin.experiences.index', compact('experiences'));
    }

    public function create()
    {
        return view('admin.experiences.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company'      => 'required|string|max:255',
            'position'     => 'required|string|max:255',
            'location'     => 'nullable|string|max:255',
            'start_date'   => 'required|string',
            'end_date'     => 'nullable|string',
            'description'  => 'required|string',
            'technologies' => 'nullable|string',
            'order'        => 'integer',
        ]);

        // Convertir technologies de string separado por comas a array
        if (!empty($validated['technologies'])) {
            $validated['technologies'] = array_map('trim', explode(',', $validated['technologies']));
        }

        Experience::create($validated);

        return redirect()->route('admin.experiences.index')
                         ->with('success', 'Experiencia creada correctamente.');
    }

    public function edit(Experience $experience)
    {
        return view('admin.experiences.edit', compact('experience'));
    }

    public function update(Request $request, Experience $experience)
    {
        $validated = $request->validate([
            'company'      => 'required|string|max:255',
            'position'     => 'required|string|max:255',
            'location'     => 'nullable|string|max:255',
            'start_date'   => 'required|string',
            'end_date'     => 'nullable|string',
            'description'  => 'required|string',
            'technologies' => 'nullable|string',
            'order'        => 'integer',
        ]);

        if (!empty($validated['technologies'])) {
            $validated['technologies'] = array_map('trim', explode(',', $validated['technologies']));
        }

        $experience->update($validated);

        return redirect()->route('admin.experiences.index')
                         ->with('success', 'Experiencia actualizada correctamente.');
    }

    public function destroy(Experience $experience)
    {
        $experience->delete();
        return redirect()->route('admin.experiences.index')
                         ->with('success', 'Experiencia eliminada.');
    }
}