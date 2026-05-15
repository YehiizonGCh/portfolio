<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('order')->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|max:2048',
            'tags'        => 'nullable|string',
            'url_demo'    => 'nullable|url',
            'url_code'    => 'nullable|url',
            'stars'       => 'integer|min:0',
            'forks'       => 'integer|min:0',
            'order'       => 'integer',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('projects', 'public');
        }

        if (!empty($validated['tags'])) {
            $validated['tags'] = array_map('trim', explode(',', $validated['tags']));
        }

        Project::create($validated);

        return redirect()->route('admin.projects.index')
                         ->with('success', 'Proyecto creado correctamente.');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|max:2048',
            'tags'        => 'nullable|string',
            'url_demo'    => 'nullable|url',
            'url_code'    => 'nullable|url',
            'stars'       => 'integer|min:0',
            'forks'       => 'integer|min:0',
            'order'       => 'integer',
        ]);

        if ($request->hasFile('image')) {
            if ($project->image) Storage::delete($project->image);
            $validated['image'] = $request->file('image')->store('projects', 'public');
        }

        if (!empty($validated['tags'])) {
            $validated['tags'] = array_map('trim', explode(',', $validated['tags']));
        }

        $project->update($validated);

        return redirect()->route('admin.projects.index')
                         ->with('success', 'Proyecto actualizado correctamente.');
    }

    public function destroy(Project $project)
    {
        if ($project->image) Storage::delete($project->image);
        $project->delete();
        return redirect()->route('admin.projects.index')
                         ->with('success', 'Proyecto eliminado.');
    }
}