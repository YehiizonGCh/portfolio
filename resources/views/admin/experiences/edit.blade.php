@extends('admin.layout')

@section('content')
<div style="max-width:640px;">
    <div style="margin-bottom:28px; display:flex; align-items:center; gap:16px;">
        <a href="{{ route('admin.experiences.index') }}" style="color:#94a3b8; text-decoration:none; font-size:13px;">← Volver</a>
        <h1 style="font-size:22px; font-weight:600; color:#0f172a; margin:0;">Editar Experiencia</h1>
    </div>

    <form method="POST" action="{{ route('admin.experiences.update', $experience) }}"
          class="admin-card" style="display:flex; flex-direction:column; gap:20px;">
        @csrf
        @method('PUT')

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div>
                <label>Empresa</label>
                <input type="text" name="company" value="{{ old('company', $experience->company) }}">
            </div>
            <div>
                <label>Cargo</label>
                <input type="text" name="position" value="{{ old('position', $experience->position) }}">
            </div>
        </div>

        <div>
            <label>Ubicación</label>
            <input type="text" name="location" value="{{ old('location', $experience->location) }}">
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div>
                <label>Fecha inicio</label>
                <input type="text" name="start_date" value="{{ old('start_date', $experience->start_date) }}">
            </div>
            <div>
                <label>Fecha fin</label>
                <input type="text" name="end_date" value="{{ old('end_date', $experience->end_date) }}">
            </div>
        </div>

        <div>
            <label>Descripción</label>
            <textarea name="description" rows="4">{{ old('description', $experience->description) }}</textarea>
        </div>

        <div>
            <label>Tecnologías <span style="color:#94a3b8; font-weight:400;">(separadas por coma)</span></label>
            <input type="text" name="technologies"
                   value="{{ old('technologies', is_array($experience->technologies) ? implode(', ', $experience->technologies) : $experience->technologies) }}">
        </div>

        <div>
            <label>Orden</label>
            <input type="number" name="order" value="{{ old('order', $experience->order) }}" style="width:100px;">
        </div>

        <div style="display:flex; gap:10px; padding-top:8px; border-top:1px solid #f1f5f9;">
            <button type="submit" class="btn-primary">Actualizar</button>
            <a href="{{ route('admin.experiences.index') }}" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection