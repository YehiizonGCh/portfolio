@extends('admin.layout')

@section('content')
<div style="max-width:640px;">
    <div style="margin-bottom:28px; display:flex; align-items:center; gap:16px;">
        <a href="{{ route('admin.projects.index') }}" style="color:#94a3b8; text-decoration:none; font-size:13px;">← Volver</a>
        <h1 style="font-size:22px; font-weight:600; color:#0f172a; margin:0;">Nuevo Proyecto</h1>
    </div>

    <form method="POST" action="{{ route('admin.projects.store') }}"
          enctype="multipart/form-data"
          class="admin-card" style="display:flex; flex-direction:column; gap:20px;">
        @csrf

        <div>
            <label>Nombre</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Mi Proyecto">
            @error('name') <p style="color:#ef4444; font-size:12px; margin-top:4px;">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Descripción</label>
            <textarea name="description" rows="4" placeholder="Describe el proyecto...">{{ old('description') }}</textarea>
            @error('description') <p style="color:#ef4444; font-size:12px; margin-top:4px;">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Imagen</label>
            <input type="file" name="image" accept="image/*">
        </div>

        <div>
            <label>Tags <span style="color:#94a3b8; font-weight:400;">(separados por coma)</span></label>
            <input type="text" name="tags" value="{{ old('tags') }}" placeholder="React, TypeScript, Node.js">
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div>
                <label>URL Demo</label>
                <input type="url" name="url_demo" value="{{ old('url_demo') }}" placeholder="https://...">
            </div>
            <div>
                <label>URL Código</label>
                <input type="url" name="url_code" value="{{ old('url_code') }}" placeholder="https://github.com/...">
            </div>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:16px;">
            <div>
                <label>Stars</label>
                <input type="number" name="stars" value="{{ old('stars', 0) }}" min="0">
            </div>
            <div>
                <label>Forks</label>
                <input type="number" name="forks" value="{{ old('forks', 0) }}" min="0">
            </div>
            <div>
                <label>Orden</label>
                <input type="number" name="order" value="{{ old('order', 0) }}">
            </div>
        </div>

        <div style="display:flex; gap:10px; padding-top:8px; border-top:1px solid #f1f5f9;">
            <button type="submit" class="btn-primary">Guardar</button>
            <a href="{{ route('admin.projects.index') }}" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection