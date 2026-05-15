@extends('admin.layout')

@section('content')
<div style="max-width:640px;">
    <div style="margin-bottom:28px; display:flex; align-items:center; gap:16px;">
        <a href="{{ route('admin.projects.index') }}" style="color:#94a3b8; text-decoration:none; font-size:13px;">← Volver</a>
        <h1 style="font-size:22px; font-weight:600; color:#0f172a; margin:0;">Editar Proyecto</h1>
    </div>

    <form method="POST" action="{{ route('admin.projects.update', $project) }}"
          enctype="multipart/form-data"
          class="admin-card" style="display:flex; flex-direction:column; gap:20px;">
        @csrf
        @method('PUT')

        <div>
            <label>Nombre</label>
            <input type="text" name="name" value="{{ old('name', $project->name) }}">
        </div>

        <div>
            <label>Descripción</label>
            <textarea name="description" rows="4">{{ old('description', $project->description) }}</textarea>
        </div>

        <div>
            <label>Imagen</label>
            @if($project->image)
                <img src="{{ Storage::url($project->image) }}"
                     style="width:120px; height:72px; object-fit:cover; border-radius:8px; margin-bottom:8px; display:block;">
            @endif
            <input type="file" name="image" accept="image/*">
        </div>

        <div>
            <label>Tags <span style="color:#94a3b8; font-weight:400;">(separados por coma)</span></label>
            <input type="text" name="tags"
                   value="{{ old('tags', is_array($project->tags) ? implode(', ', $project->tags) : $project->tags) }}">
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div>
                <label>URL Demo</label>
                <input type="url" name="url_demo" value="{{ old('url_demo', $project->url_demo) }}">
            </div>
            <div>
                <label>URL Código</label>
                <input type="url" name="url_code" value="{{ old('url_code', $project->url_code) }}">
            </div>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:16px;">
            <div>
                <label>Stars</label>
                <input type="number" name="stars" value="{{ old('stars', $project->stars) }}" min="0">
            </div>
            <div>
                <label>Forks</label>
                <input type="number" name="forks" value="{{ old('forks', $project->forks) }}" min="0">
            </div>
            <div>
                <label>Orden</label>
                <input type="number" name="order" value="{{ old('order', $project->order) }}">
            </div>
        </div>

        <div style="display:flex; gap:10px; padding-top:8px; border-top:1px solid #f1f5f9;">
            <button type="submit" class="btn-primary">Actualizar</button>
            <a href="{{ route('admin.projects.index') }}" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection