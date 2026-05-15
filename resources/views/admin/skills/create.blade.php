@extends('admin.layout')

@section('content')
<div style="max-width:640px;">
    <div style="margin-bottom:28px; display:flex; align-items:center; gap:16px;">
        <a href="{{ route('admin.skills.index') }}" style="color:#94a3b8; text-decoration:none; font-size:13px;">← Volver</a>
        <h1 style="font-size:22px; font-weight:600; color:#0f172a; margin:0;">Nueva Habilidad</h1>
    </div>

    <form method="POST" action="{{ route('admin.skills.store') }}"
          class="admin-card" style="display:flex; flex-direction:column; gap:20px;">
        @csrf

        <div>
            <label>Nombre</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="React, Node.js, Docker...">
            @error('name') <p style="color:#ef4444; font-size:12px; margin-top:4px;">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Categoría</label>
            <select name="category">
                <option value="Frontend"  {{ old('category') == 'Frontend'  ? 'selected' : '' }}>Frontend</option>
                <option value="Backend"   {{ old('category') == 'Backend'   ? 'selected' : '' }}>Backend</option>
                <option value="DevOps"    {{ old('category') == 'DevOps'    ? 'selected' : '' }}>DevOps</option>
                <option value="Otros"     {{ old('category') == 'Otros'     ? 'selected' : '' }}>Otros</option>
            </select>
            @error('category') <p style="color:#ef4444; font-size:12px; margin-top:4px;">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Porcentaje: <span id="pct-value" style="color:#6366f1; font-weight:600;">{{ old('percentage', 80) }}%</span></label>
            <input type="range" name="percentage" min="0" max="100"
                   value="{{ old('percentage', 80) }}"
                   oninput="document.getElementById('pct-value').textContent = this.value + '%'"
                   style="width:100%; accent-color:#6366f1; padding:0; border:none; box-shadow:none;">
            @error('percentage') <p style="color:#ef4444; font-size:12px; margin-top:4px;">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Orden <span style="color:#94a3b8; font-weight:400;">(menor número = aparece primero)</span></label>
            <input type="number" name="order" value="{{ old('order', 0) }}" style="width:100px;">
        </div>

        <div style="display:flex; gap:10px; padding-top:8px; border-top:1px solid #f1f5f9;">
            <button type="submit" class="btn-primary">Guardar</button>
            <a href="{{ route('admin.skills.index') }}" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection