@extends('admin.layout')

@section('content')
<div style="max-width:640px;">
    <div style="margin-bottom:28px; display:flex; align-items:center; gap:16px;">
        <a href="{{ route('admin.skills.index') }}" style="color:#94a3b8; text-decoration:none; font-size:13px;">← Volver</a>
        <h1 style="font-size:22px; font-weight:600; color:#0f172a; margin:0;">Editar Habilidad</h1>
    </div>

    <form method="POST" action="{{ route('admin.skills.update', $skill) }}"
          class="admin-card" style="display:flex; flex-direction:column; gap:20px;">
        @csrf
        @method('PUT')

        <div>
            <label>Nombre</label>
            <input type="text" name="name" value="{{ old('name', $skill->name) }}">
        </div>

        <div>
            <label>Categoría</label>
            <select name="category">
                <option value="Frontend"  {{ old('category', $skill->category) == 'Frontend'  ? 'selected' : '' }}>Frontend</option>
                <option value="Backend"   {{ old('category', $skill->category) == 'Backend'   ? 'selected' : '' }}>Backend</option>
                <option value="DevOps"    {{ old('category', $skill->category) == 'DevOps'    ? 'selected' : '' }}>DevOps</option>
                <option value="Otros"     {{ old('category', $skill->category) == 'Otros'     ? 'selected' : '' }}>Otros</option>
            </select>
        </div>

        <div>
            <label>Porcentaje: <span id="pct-value" style="color:#6366f1; font-weight:600;">{{ old('percentage', $skill->percentage) }}%</span></label>
            <input type="range" name="percentage" min="0" max="100"
                   value="{{ old('percentage', $skill->percentage) }}"
                   oninput="document.getElementById('pct-value').textContent = this.value + '%'"
                   style="width:100%; accent-color:#6366f1; padding:0; border:none; box-shadow:none;">
        </div>

        <div>
            <label>Orden</label>
            <input type="number" name="order" value="{{ old('order', $skill->order) }}" style="width:100px;">
        </div>

        <div style="display:flex; gap:10px; padding-top:8px; border-top:1px solid #f1f5f9;">
            <button type="submit" class="btn-primary">Actualizar</button>
            <a href="{{ route('admin.skills.index') }}" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection