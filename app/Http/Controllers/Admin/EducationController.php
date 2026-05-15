<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index()
    {
        $educations = Education::orderBy('order')->get();
        return view('admin.educations.index', compact('educations'));
    }

    public function create()
    {
        return view('admin.educations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'institution' => 'required|string|max:255',
            'degree'      => 'required|string|max:255',
            'start_date'  => 'required|string',
            'end_date'    => 'nullable|string',
            'description' => 'nullable|string',
            'order'       => 'integer',
        ]);

        Education::create($validated);

        return redirect()->route('admin.educations.index')
                         ->with('success', 'Educación creada correctamente.');
    }

    public function edit(Education $education)
    {
        return view('admin.educations.edit', compact('education'));
    }

    public function update(Request $request, Education $education)
    {
        $validated = $request->validate([
            'institution' => 'required|string|max:255',
            'degree'      => 'required|string|max:255',
            'start_date'  => 'required|string',
            'end_date'    => 'nullable|string',
            'description' => 'nullable|string',
            'order'       => 'integer',
        ]);

        $education->update($validated);

        return redirect()->route('admin.educations.index')
                         ->with('success', 'Educación actualizada correctamente.');
    }

    public function destroy(Education $education)
    {
        $education->delete();
        return redirect()->route('admin.educations.index')
                         ->with('success', 'Educación eliminada.');
    }
}