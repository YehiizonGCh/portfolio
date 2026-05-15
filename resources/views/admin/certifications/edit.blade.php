@extends('admin.layout')

@section('content')
<div style="max-width:640px;">
    <div style="margin-bottom:28px; display:flex; align-items:center; gap:16px;">
        <a href="{{ route('admin.certifications.index') }}" style="color:#94a3b8; text-decoration:none; font-size:13px;">← Volver</a>
        <h1 style="font-size:22px; font-weight:600; color:#0f172a; margin:0;">Editar Certificación</h1>
    </div>

    <form method="POST" action="{{ route('admin.certifications.update', $certification) }}"
          enctype="multipart/form-data"
          class="admin-card" style="display:flex; flex-direction:column; gap:20px;">
        @csrf
        @method('PUT')

        <div>
            <label>Nombre</label>
            <input type="text" name="name" value="{{ old('name', $certification->name) }}">
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div>
                <label>Emisor</label>
                <input type="text" name="issuer" value="{{ old('issuer', $certification->issuer) }}">
            </div>
            <div>
                <label>Año</label>
                <input type="text" name="year" value="{{ old('year', $certification->year) }}">
            </div>
        </div>

        <div>
            <label>Imagen</label>
            @if($certification->image)
                <img src="{{ Storage::url($certification->image) }}"
                     style="width:64px; height:64px; object-fit:cover; border-radius:8px; margin-bottom:8px; display:block;">
            @endif
            <input type="file" name="image" accept="image/*">
        </div>

        <div>
            <label>URL de verificación</label>
            <input type="url" name="verify_url" value="{{ old('verify_url', $certification->verify_url) }}">
        </div>

        <div>
            <label>Orden</label>
            <input type="number" name="order" value="{{ old('order', $certification->order) }}" style="width:100px;">
        </div>

        <div style="display:flex; gap:10px; padding-top:8px; border-top:1px solid #f1f5f9;">
            <button type="submit" class="btn-primary">Actualizar</button>
            <a href="{{ route('admin.certifications.index') }}" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection