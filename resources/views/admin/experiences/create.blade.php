@extends('admin.layout')

@section('content')
<div style="max-width:640px;">
    <div style="margin-bottom:28px; display:flex; align-items:center; gap:16px;">
        <a href="{{ route('admin.experiences.index') }}" style="color:#94a3b8; text-decoration:none; font-size:13px;">← Volver</a>
        <h1 style="font-size:22px; font-weight:600; color:#0f172a; margin:0;">Nueva Experiencia</h1>
    </div>

    <form method="POST" action="{{ route('admin.experiences.store') }}"
          class="admin-card" style="display:flex; flex-direction:column; gap:20px;">
        @csrf

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div>
                <label>Empresa</label>
                <input type="text" name="company" value="{{ old('company') }}" placeholder="TechCorp">
                @error('company') <p style="color:#ef4444; font-size:12px; margin-top:4px;">{{ $message }}</p> @enderror
            </div>
            <div>
                <label>Cargo</label>
                <input type="text" name="position" value="{{ old('position') }}" placeholder="Senior Developer">
                @error('position') <p style="color:#ef4444; font-size:12px; margin-top:4px;">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label>Ubicación</label>
            <input type="text" name="location" value="{{ old('location') }}" placeholder="Lima, Perú · Remoto">
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div>
                <label>Fecha inicio</label>
                <input type="text" name="start_date" value="{{ old('start_date') }}" placeholder="2021">
            </div>
            <div>
                <label>Fecha fin <span style="color:#94a3b8; font-weight:400;">(vacío = Presente)</span></label>
                <input type="text" name="end_date" value="{{ old('end_date') }}" placeholder="2023">
            </div>
        </div>

        <div>
            <label>Descripción</label>
            <textarea name="description" rows="4" placeholder="Describe tus responsabilidades y logros...">{{ old('description') }}</textarea>
            @error('description') <p style="color:#ef4444; font-size:12px; margin-top:4px;">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Tecnologías <span style="color:#94a3b8; font-weight:400;">(separadas por coma)</span></label>
            <input type="text" name="technologies" value="{{ old('technologies') }}" placeholder="React, Node.js, PostgreSQL">
        </div>

        <div>
            <label>Orden</label>
            <input type="number" name="order" value="{{ old('order', 0) }}" style="width:100px;">
        </div>

        <div style="display:flex; gap:10px; padding-top:8px; border-top:1px solid #f1f5f9;">
            <button type="submit" class="btn-primary">Guardar</button>
            <a href="{{ route('admin.experiences.index') }}" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection