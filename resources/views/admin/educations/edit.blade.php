@extends('admin.layout')

@section('content')
<div style="max-width:640px;">
    <div style="margin-bottom:28px; display:flex; align-items:center; gap:16px;">
        <a href="{{ route('admin.educations.index') }}" style="color:#94a3b8; text-decoration:none; font-size:13px;">← Volver</a>
        <h1 style="font-size:22px; font-weight:600; color:#0f172a; margin:0;">Editar Educación</h1>
    </div>

    <form method="POST" action="{{ route('admin.educations.update', $education) }}"
          class="admin-card" style="display:flex; flex-direction:column; gap:20px;">
        @csrf
        @method('PUT')

        <div>
            <label>Institución</label>
            <input type="text" name="institution" value="{{ old('institution', $education->institution) }}">
        </div>

        <div>
            <label>Título / Grado</label>
            <input type="text" name="degree" value="{{ old('degree', $education->degree) }}">
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div>
                <label>Fecha inicio</label>
                <input type="text" name="start_date" value="{{ old('start_date', $education->start_date) }}">
            </div>
            <div>
                <label>Fecha fin</label>
                <input type="text" name="end_date" value="{{ old('end_date', $education->end_date) }}">
            </div>
        </div>

        <div>
            <label>Descripción</label>
            <textarea name="description" rows="3">{{ old('description', $education->description) }}</textarea>
        </div>

        <div>
            <label>Orden</label>
            <input type="number" name="order" value="{{ old('order', $education->order) }}" style="width:100px;">
        </div>

        <div style="display:flex; gap:10px; padding-top:8px; border-top:1px solid #f1f5f9;">
            <button type="submit" class="btn-primary">Actualizar</button>
            <a href="{{ route('admin.educations.index') }}" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection