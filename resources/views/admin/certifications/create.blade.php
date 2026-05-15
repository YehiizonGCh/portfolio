@extends('admin.layout')

@section('content')
<div style="max-width:640px;">
    <div style="margin-bottom:28px; display:flex; align-items:center; gap:16px;">
        <a href="{{ route('admin.certifications.index') }}" style="color:#94a3b8; text-decoration:none; font-size:13px;">← Volver</a>
        <h1 style="font-size:22px; font-weight:600; color:#0f172a; margin:0;">Nueva Certificación</h1>
    </div>

    <form method="POST" action="{{ route('admin.certifications.store') }}"
          enctype="multipart/form-data"
          class="admin-card" style="display:flex; flex-direction:column; gap:20px;">
        @csrf

        <div>
            <label>Nombre</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="AWS Solutions Architect">
            @error('name') <p style="color:#ef4444; font-size:12px; margin-top:4px;">{{ $message }}</p> @enderror
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div>
                <label>Emisor</label>
                <input type="text" name="issuer" value="{{ old('issuer') }}" placeholder="Amazon Web Services">
                @error('issuer') <p style="color:#ef4444; font-size:12px; margin-top:4px;">{{ $message }}</p> @enderror
            </div>
            <div>
                <label>Año</label>
                <input type="text" name="year" value="{{ old('year') }}" placeholder="2024">
                @error('year') <p style="color:#ef4444; font-size:12px; margin-top:4px;">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label>Imagen</label>
            <input type="file" name="image" accept="image/*">
        </div>

        <div>
            <label>URL de verificación</label>
            <input type="url" name="verify_url" value="{{ old('verify_url') }}" placeholder="https://...">
        </div>

        <div>
            <label>Orden</label>
            <input type="number" name="order" value="{{ old('order', 0) }}" style="width:100px;">
        </div>

        <div style="display:flex; gap:10px; padding-top:8px; border-top:1px solid #f1f5f9;">
            <button type="submit" class="btn-primary">Guardar</button>
            <a href="{{ route('admin.certifications.index') }}" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection