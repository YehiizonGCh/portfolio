@extends('admin.layout')

@section('content')
<div style="max-width:640px;">
    <div style="margin-bottom:28px; display:flex; align-items:center; gap:16px;">
        <a href="{{ route('admin.educations.index') }}" style="color:#94a3b8; text-decoration:none; font-size:13px;">← Volver</a>
        <h1 style="font-size:22px; font-weight:600; color:#0f172a; margin:0;">Nueva Educación</h1>
    </div>

    <form method="POST" action="{{ route('admin.educations.store') }}"
          class="admin-card" style="display:flex; flex-direction:column; gap:20px;">
        @csrf

        <div>
            <label>Institución</label>
            <input type="text" name="institution" value="{{ old('institution') }}" placeholder="Universidad Nacional...">
            @error('institution') <p style="color:#ef4444; font-size:12px; margin-top:4px;">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Título / Grado</label>
            <input type="text" name="degree" value="{{ old('degree') }}" placeholder="Ingeniería de Sistemas...">
            @error('degree') <p style="color:#ef4444; font-size:12px; margin-top:4px;">{{ $message }}</p> @enderror
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div>
                <label>Fecha inicio</label>
                <input type="text" name="start_date" value="{{ old('start_date') }}" placeholder="2018">
            </div>
            <div>
                <label>Fecha fin <span style="color:#94a3b8; font-weight:400;">(vacío = Presente)</span></label>
                <input type="text" name="end_date" value="{{ old('end_date') }}" placeholder="2022">
            </div>
        </div>

        <div>
            <label>Descripción <span style="color:#94a3b8; font-weight:400;">(opcional)</span></label>
            <textarea name="description" rows="3" placeholder="Especialización, logros...">{{ old('description') }}</textarea>
        </div>

        <div>
            <label>Orden</label>
            <input type="number" name="order" value="{{ old('order', 0) }}" style="width:100px;">
        </div>

        <div style="display:flex; gap:10px; padding-top:8px; border-top:1px solid #f1f5f9;">
            <button type="submit" class="btn-primary">Guardar</button>
            <a href="{{ route('admin.educations.index') }}" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection